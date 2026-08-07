<?php

namespace App\Console\Commands;

use GuzzleHttp\Client;
use Illuminate\Console\Command;

/**
 * Keep the Apidaze "External Script" URL in sync with the current public URL.
 *
 * Apidaze refuses WebRTC logins ("Permission denied, please activate or check
 * your External Script URL") whenever the External Script URL on the API key is
 * unreachable. With a rotating ngrok free tunnel the URL changes on every
 * restart, so three things drift apart: the live tunnel, APP_URL in .env, and
 * the Apidaze external script. This command realigns all three.
 *
 * Usage:
 *   php artisan apidaze:sync-script                 # auto-detect ngrok tunnel
 *   php artisan apidaze:sync-script --url=https://example.com
 */
class SyncApidazeExternalScript extends Command
{
    protected $signature = 'apidaze:sync-script
                            {--url= : Public base URL to use (skips ngrok auto-detect)}
                            {--ngrok-api=http://127.0.0.1:4040/api/tunnels : ngrok local API endpoint}';

    protected $description = 'Sync the Apidaze External Script URL (and .env APP_URL) with the current public URL.';

    public function handle()
    {
        $baseUrl = 'https://dragonmessages.com';//$this->option('url') ?: $this->detectNgrokUrl($this->option('ngrok-api'));

        if (!$baseUrl) {
            $this->error('Could not determine a public URL. Start ngrok, or pass --url=https://your-domain.');
            return 1;
        }

        $baseUrl = rtrim($baseUrl, '/');
        $scriptUrl = $baseUrl . '/api/call/voice';

        $apiUrl = rtrim((string) config('services.apidaze.api_url'), '/');
        $apiSecret = config('services.apidaze.api_secret');

        if (!$apiUrl || !$apiSecret) {
            $this->error('APIDAZE_API_URL / APIDAZE_API_SECRET are not configured in .env.');
            return 1;
        }

        $client = new Client(['connect_timeout' => 10, 'timeout' => 20]);

        // 1. Look up the existing external script(s) on this API key.
        try {
            $list = json_decode((string) $client->get($apiUrl . '/externalscripts', [
                'query' => ['api_secret' => $apiSecret],
            ])->getBody(), true);
        } catch (\Exception $e) {
            $this->error('Failed to list Apidaze external scripts: ' . $e->getMessage());
            return 1;
        }

        if (empty($list) || !is_array($list)) {
            $this->error('No external scripts found on this Apidaze key. Create one named "calling" in the dashboard first.');
            return 1;
        }

        $script = $list[0];
        $scriptId = $script['id'];

        // 2. Update its URL to the current public endpoint.
        try {
            $updated = json_decode((string) $client->put($apiUrl . '/externalscripts/' . $scriptId, [
                'query' => ['api_secret' => $apiSecret],
                'form_params' => ['url' => $scriptUrl],
            ])->getBody(), true);
        } catch (\Exception $e) {
            $this->error('Failed to update Apidaze external script: ' . $e->getMessage());
            return 1;
        }

        // 3. Keep .env APP_URL aligned so generated URLs match the live tunnel.
        $this->updateEnvAppUrl($baseUrl);

        $this->info('Apidaze external script synced.');
        $this->line('  External Script URL : ' . ($updated['url'] ?? $scriptUrl));
        $this->line('  APP_URL (.env)      : ' . $baseUrl);
        $this->line('');
        $this->line('Verify it is reachable, then reload the dialer:');
        $this->line('  curl -i ' . $scriptUrl);

        return 0;
    }

    /**
     * Read the current https tunnel URL from ngrok's local inspection API.
     */
    private function detectNgrokUrl($endpoint)
    {
        try {
            $body = json_decode((string) (new Client(['connect_timeout' => 3, 'timeout' => 5]))
                ->get($endpoint)->getBody(), true);
        } catch (\Exception $e) {
            return null;
        }

        $tunnels = $body['tunnels'] ?? [];
        // Prefer the https tunnel.
        foreach ($tunnels as $tunnel) {
            if (($tunnel['proto'] ?? null) === 'https' && !empty($tunnel['public_url'])) {
                return $tunnel['public_url'];
            }
        }

        return $tunnels[0]['public_url'] ?? null;
    }

    /**
     * Rewrite the APP_URL line in .env without disturbing the rest of the file.
     */
    private function updateEnvAppUrl($baseUrl)
    {
        $path = base_path('.env');

        if (!is_file($path) || !is_writable($path)) {
            $this->warn('.env not writable; skipped APP_URL update. Set APP_URL=' . $baseUrl . ' manually.');
            return;
        }

        $contents = file_get_contents($path);

        if (preg_match('/^APP_URL=.*$/m', $contents)) {
            $contents = preg_replace('/^APP_URL=.*$/m', 'APP_URL=' . $baseUrl, $contents);
        } else {
            $contents .= PHP_EOL . 'APP_URL=' . $baseUrl . PHP_EOL;
        }

        file_put_contents($path, $contents);
    }
}
