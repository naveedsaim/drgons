<?php

namespace App\Service;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class GhlLocationTokenService
{
    /** @var string */
    private $clientId;

    /** @var string */
    private $clientSecret;

    public function __construct()
    {
        $this->clientId = (string) env('CRM_CLIENT_ID', '');
        $this->clientSecret = (string) env('CRM_CLIENT_SECRET', '');
    }

    /**
     * Valid access token for a GHL subaccount (location), or null if missing / refresh failed.
     */
    public function getAccessToken(string $locationId): ?string
    {
        $integration = DB::table('ghl_integrations')
            ->where('location_id', $locationId)
            ->first();

        if (!$integration) {
            return null;
        }

        if ($integration->expires_in) {
            $lastUpdated = \Carbon\Carbon::parse($integration->updated_at);
            $expiryTimestamp = $lastUpdated->timestamp + (int) $integration->expires_in;
            $nowTimestamp = now()->timestamp;

            if (($expiryTimestamp - $nowTimestamp) < 300) {
                Log::info("Token for loc {$locationId} expired or expiring. Refreshing...");
                return $this->refreshToken($integration);
            }
        }

        return $integration->access_token;
    }

    /**
     * @param object $integration row from ghl_integrations
     */
    public function refreshToken($integration): ?string
    {
        try {
            $client = new Client();
            $response = $client->post('https://services.leadconnectorhq.com/oauth/token', [
                'headers' => ['Content-Type' => 'application/x-www-form-urlencoded'],
                'form_params' => [
                    'client_id' => $this->clientId,
                    'client_secret' => $this->clientSecret,
                    'grant_type' => 'refresh_token',
                    'refresh_token' => $integration->refresh_token,
                ],
            ]);

            $data = json_decode($response->getBody()->getContents(), true);

            if (isset($data['access_token'])) {
                DB::table('ghl_integrations')
                    ->where('id', $integration->id)
                    ->update([
                        'access_token' => $data['access_token'],
                        'refresh_token' => $data['refresh_token'] ?? $integration->refresh_token,
                        'expires_in' => $data['expires_in'] ?? $integration->expires_in,
                        'updated_at' => now(),
                    ]);

                return $data['access_token'];
            }
        } catch (\Exception $e) {
            Log::error('Failed to refresh token for location ' . $integration->location_id . ': ' . $e->getMessage());
        }

        return null;
    }
}
