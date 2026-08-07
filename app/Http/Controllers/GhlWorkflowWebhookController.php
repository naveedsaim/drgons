<?php

namespace App\Http\Controllers;

use App\Service\GhlLocationTokenService;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class GhlWorkflowWebhookController extends Controller
{
    private const TRIGGER_KEYS = [
        'message_received_dragon' => 'message_received_dragon',
    ];

    /** @var GhlLocationTokenService */
    private $tokenService;

    // public function __construct(GhlLocationTokenService $tokenService)
    // {
    //     $this->tokenService = $tokenService;
    // }

    /**
     * GHL custom trigger webhook: register/update/delete workflow target URL per subaccount.
     */
    public function receiveTrigger(Request $request)
    {
        try {
            $body = $request->all();
            Log::info('GHL trigger payload', $body);

            $triggerData = $body['triggerData'] ?? null;
            $meta = $body['meta'] ?? null;
            $extras = $body['extras'] ?? null;

            if (!is_array($triggerData) || !is_array($meta) || !is_array($extras)) {
                return response()->json(['message' => 'Invalid payload'], 400);
            }

            $ghlEventKey = $meta['key'] ?? null;
            $mapped = $ghlEventKey && isset(self::TRIGGER_KEYS[$ghlEventKey]);

            if (!$mapped) {
                Log::info('No mapping for GHL event key: ' . (string) $ghlEventKey);

                return response()->json(['message' => 'Event key not mapped, ignoring'], 200);
            }

            $eventType = $triggerData['eventType'] ?? null;
            $targetUrl = $triggerData['targetUrl'] ?? null;
            $ghlId = $triggerData['id'] ?? null;
            $extrasLocationId = $extras['locationId'] ?? null;

            // Subaccount key for token + relay: prefer GHL location id; fall back to trigger id (ghlId) per product mapping.
            $locationId = $extrasLocationId ?: $ghlId;
            $appId = (string) env('CRM_APP_ID', '');

            if (!$locationId || !$targetUrl) {
                return response()->json(['message' => 'Invalid payload'], 400);
            }

            if ($eventType === 'CREATED' || $eventType === 'UPDATED') {
                $now = now();
                $query = DB::table('ghl_webhooks')
                    ->where('location_id', $locationId)
                    ->where('app_id', $appId);

                // Use trigger id (ghlId) if present to manage specific webhooks for the same location
                if ($ghlId) {
                    $query->where('ghl_id', $ghlId);
                } else {
                    // Fallback to match by URL if trigger id is missing to avoid duplicates
                    $query->where('url', $targetUrl);
                }

                $existing = $query->first();

                if ($existing) {
                    DB::table('ghl_webhooks')
                        ->where('id', $existing->id)
                        ->update([
                            'url' => $targetUrl,
                            'updated_at' => $now,
                        ]);
                } else {
                    DB::table('ghl_webhooks')->insert([
                        'location_id' => $locationId,
                        'ghl_id' => $ghlId,
                        'url' => $targetUrl,
                        'app_id' => $appId,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }

                Log::info("GHL trigger {$eventType} for location_id={$locationId}. ghl_id=" . (string) $ghlId);

                return response()->json(['message' => 'Trigger saved successfully']);
            }

            if ($eventType === 'DELETED') {
                $query = DB::table('ghl_webhooks')
                    ->where('location_id', $locationId)
                    ->where('app_id', $appId);

                if ($ghlId) {
                    $query->where('ghl_id', $ghlId);
                } else {
                    // If no trigger ID, we might delete by URL if available, or stay cautious
                    $query->where('url', $targetUrl);
                }

                $query->delete();

                Log::info("GHL trigger DELETED for location_id={$locationId}. ghl_id=" . (string) $ghlId);

                return response()->json(['message' => 'Trigger removed']);
            }

            return response()->json(['message' => 'Event type ignored']);
        } catch (\Exception $e) {
            Log::error('GHL trigger handler error: ' . $e->getMessage());

            return response()->json([
                'message' => 'Internal Server Error',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * When an inbound message is received, POST its data to the stored workflow URL using the location access token.
     */
    public function relayInboundMessage(Request $request)
    {
		\Log::info('relayInboundMessage');
		\Log::info([$request]);
        $locationId = $request->input('location_id');
        if (!$locationId || !is_string($locationId)) {
            return response()->json(['message' => 'location_id is required'], 400);
        }

        $appId = (string) env('CRM_APP_ID', '');
        $webhooks = DB::table('ghl_webhooks')
            ->where('location_id', $locationId)
            ->where('app_id', $appId)
            ->get();

        if ($webhooks->isEmpty()) {
            return response()->json(['message' => 'No webhooks registered for this location'], 404);
        }

        $tokenService = new GhlLocationTokenService();
        $token = $tokenService->getAccessToken($locationId);
        if (!$token) {
            return response()->json(['message' => 'Token not found for location'], 404);
        }

        $payload = $request->except(['location_id']);
        $client = new Client();
        $results = [];

        foreach ($webhooks as $webhook) {
            try {
                $response = $client->post($webhook->url, [
                    'headers' => [
                        'Authorization' => 'Bearer ' . $token,
                        'Version' => '2021-07-28',
                        'Accept' => 'application/json',
                        'Content-Type' => 'application/json',
                    ],
                    'json' => $payload,
                    'http_errors' => false,
                ]);

                $status = $response->getStatusCode();
                $body = (string) $response->getBody();

                $results[] = [
                    'url' => $webhook->url,
                    'status' => $status,
                ];

                if ($status >= 400) {
                    Log::warning("GHL relay failed HTTP {$status} for URL {$webhook->url}: {$body}");
                }
            } catch (RequestException $e) {
                Log::error("GHL relay request error for {$webhook->url}: " . $e->getMessage());
                $results[] = [
                    'url' => $webhook->url,
                    'error' => 'Request Exception',
                ];
            } catch (\Exception $e) {
                Log::error("GHL relay error for {$webhook->url}: " . $e->getMessage());
                $results[] = [
                    'url' => $webhook->url,
                    'error' => 'Internal Error',
                ];
            }
        }

        return response()->json([
            'message' => 'Relay process completed',
            'results' => $results,
        ]);
    }
}
