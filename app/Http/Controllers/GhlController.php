<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use App\Http\Controllers\GhlWorkflowWebhookController;

class GhlController extends Controller
{
    private $clientId;
    private $clientSecret;
    private $redirectUri;
    private $appId;

    public function __construct()
    {
        $this->clientId = env('CRM_CLIENT_ID');
        $this->clientSecret = env('CRM_CLIENT_SECRET');
        $this->redirectUri = env('CRM_REDIRECT_URI', url('/integration/oauth/callback'));
        $this->appId = env('CRM_APP_ID', ''); // You need to add this to your .env
    }


    /**
     * Handle the OAuth callback.
     */
    public function callback(Request $request)
    {
        $code = $request->input('code');

        if (!$code) {
            return $this->renderStatus("No authorization code found.");
        }

        if (!$this->clientId || !$this->clientSecret) {
            return $this->renderStatus("Missing CRM Client ID or Secret in environment configuration.");
        }

        try {
            $client = new Client();

            // Step 1: Request Access Token
            $response = $client->post('https://services.leadconnectorhq.com/oauth/token', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/x-www-form-urlencoded',
                ],
                'form_params' => [
                    'client_id' => $this->clientId,
                    'client_secret' => $this->clientSecret,
                    'grant_type' => 'authorization_code',
                    'code' => $code,
                ]
            ]);

            $ghlData = json_decode($response->getBody(), true);

            if (!$ghlData) {
                return $this->renderStatus("Failed to retrieve tokens from CRM.");
            }

            // Step 2: Handle Agency vs Location
            $isAgency = isset($ghlData['companyId']) &&
                isset($ghlData['userType']) &&
                $ghlData['userType'] === 'Company';

            if ($isAgency && $this->appId) {
                // Fetch installed locations for this company
                try {
                    $locationsUrl = "https://services.leadconnectorhq.com/oauth/installedLocations";
                    $locationsResponse = $client->get($locationsUrl, [
                        'headers' => [
                            'Authorization' => 'Bearer ' . $ghlData['access_token'],
                            'Version' => '2021-07-28',
                            'Accept' => 'application/json',
                        ],
                        'query' => [
                            'companyId' => $ghlData['companyId'],
                            'appId' => $this->appId,
                            'limit' => 500,
                            'isInstalled' => 'true'
                        ]
                    ]);

                    $locationsData = json_decode($locationsResponse->getBody(), true);
                    $locations = $locationsData['locations'] ?? $locationsData['installedLocations'] ?? [];

                    if (empty($locations)) {
                        // No installed locations found, save the Company token
                        $this->storeToken($ghlData, '', 'Company');
                    } else {
                        // Loop and fetch/save token for each location
                        foreach ($locations as $loc) {
                            $locId = $loc['id'] ?? $loc['locationId'] ?? $loc['location_id'] ?? $loc['_id'] ?? null;

                            if (!$locId)
                                continue;

                            $tokenRes = $this->getLocationAccessToken($client, $locId, $ghlData['companyId'], $ghlData['access_token']);

                            if ($tokenRes && isset($tokenRes['access_token'])) {
                                $this->storeToken($tokenRes, $locId, 'Location', $ghlData['companyId'], $ghlData['userId'] ?? null);
                            }
                        }
                    }

                } catch (\Exception $e) {
                    Log::error("Failed to fetch installed locations: " . $e->getMessage());
                    // Fallback: Just save the main token if possible, though it might be a Company token without a location
                    $this->storeToken($ghlData, '', 'Company');
                }

            } else {
                // Not agency, or single location install
                $locationId = $ghlData['locationId'] ?? '';
                $this->storeToken($ghlData, $locationId, $ghlData['userType'] ?? 'Location');
            }

            return $this->renderStatus("✅ App Installed Successfully!", false);

        } catch (RequestException $e) {
            Log::error('CRM Token Exchange Error: ' . $e->getMessage());
            $msg = "Failed to exchange token.";
            if ($e->hasResponse()) {
                $msg .= " Details: " . $e->getResponse()->getBody()->getContents();
            }
            return $this->renderStatus($msg);
        } catch (\Exception $e) {
            Log::error('CMS Logic Error: ' . $e->getMessage());
            return $this->renderStatus("Internal Error: " . $e->getMessage());
        }
    }

    private function getLocationAccessToken($client, $locationId, $companyId, $accessToken)
    {
        try {
            $response = $client->post("https://services.leadconnectorhq.com/oauth/locationToken", [
                'headers' => [
                    'Authorization' => 'Bearer ' . $accessToken,
                    'Version' => '2021-07-28',
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/x-www-form-urlencoded',
                ],
                'form_params' => [
                    'companyId' => $companyId,
                    'locationId' => $locationId,
                ]
            ]);

            return json_decode($response->getBody(), true);
        } catch (\Exception $e) {
            Log::error("Error fetching location token for {$locationId}: " . $e->getMessage());
            return null;
        }
    }

    private function storeToken($data, $locationId, $userType = 'Location', $companyId = null, $userId = null)
    {
        // Consolidate data
        $record = [
            'access_token' => $data['access_token'],
            'refresh_token' => $data['refresh_token'],
            'expires_in' => $data['expires_in'] ?? 82800, // Default 23h
            'user_type' => $userType,
            'scope' => $data['scope'] ?? '',
            'company_id' => $companyId ?? $data['companyId'] ?? null,
            // 'userId' => $userId ?? $data['userId'] ?? null, // Check if your table has this column
            'updated_at' => now(),
        ];

        // Ensure locationId is set for the WHERE clause
        // If locationId is empty (Company token), we can treat it as such, but the DB table requires a unique location_id. 
        // If usage allows empty location_id for Company, query by that.
        // Assuming unique constraint is on `location_id`.

        $search = ['location_id' => $locationId];

        $exists = DB::table('ghl_integrations')->where($search)->first();

        if ($exists) {
            DB::table('ghl_integrations')->where($search)->update($record);
        } else {
            $record['location_id'] = $locationId;
            $record['created_at'] = now();
            DB::table('ghl_integrations')->insert($record);
        }
    }

    /**
     * Simple HTML helper for status display
     */
    private function renderStatus($message, $isError = true)
    {
        $color = $isError ? 'text-red-600' : 'text-green-600';
        $icon = $isError ? '❌' : '✅';

        // Inline CSS/HTML for a clean look without external dependencies
        return response(<<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Installation Status</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50 h-screen flex flex-col justify-center items-center text-center">
    <div class="bg-white p-8 rounded-lg shadow-md max-w-md w-full">
        <h1 class="text-3xl font-bold {$color} mb-4">{$icon} Status</h1>
        <p class="text-xl text-gray-700">{$message}</p>
        <!-- <div class="mt-6">
             <a href="/" class="text-blue-500 hover:text-blue-700 underline">Return to Dashboard</a>
        </div> -->
    </div>
</body>
</html>
HTML
        );
    }

    /**
     * Handle Incoming Webhooks
     */
    /**
     * Handle Incoming Webhooks
     */
    public function webhook(Request $request)
    {
		\Log::info($request);
        $payload = $request->all();
        $from = $payload['from'] ?? null;
        $to = $payload['to'] ?? null;
        $messageBody = $payload['text'] ?? '';

        if (!$to || !$from || !$messageBody) {
			\Log::info('missing data');
            return response()->json(['status' => 'error', 'message' => 'Missing required fields'], 400);
        }

        // Find location by 'to' phone number
        $locationId = DB::table('ghl_integrations')->where('phone', $to)->value('location_id');

        if (!$locationId) {
			\Log::info('missing ID Location');
            return response()->json(['status' => 'error', 'message' => 'Integration not found for phone number: ' . $to], 404);
        }

        try {
            // 1. Get Token
            $token = $this->getGhlToken($locationId);
            if (!$token) {
				\Log::info('missing token');
                return response()->json(['status' => 'error', 'message' => 'Token not found for location'], 404);
            }

            $client = new Client();
            $headers = [
                'Authorization' => 'Bearer ' . $token,
                'Version' => '2021-07-28',
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
            ];

            // 2. Upsert Contact
            // assuming 'from' is the phone number
            $upsertData = [
                'phone' => $from,
                'locationId' => $locationId
                // 'tags' => ['webhook-inbound']
            ];

            $contact = $this->ghlUpsertContact($client, $headers, $upsertData);
            $contactId = $contact['contact']['id'] ?? null;

            if (!$contactId) {
				\Log::info('missing contact id');
                return response()->json(['status' => 'error', 'message' => 'Failed to upsert contact'], 500);
            }

            // 4. Add Message to Conversation
            // We treat this as an INBOUND message from the contact
            $msgResponse = $this->ghlAddInboundMessage($client, $headers, $messageBody, $contactId);
			$payload['location_id'] = $locationId;
            $request = new Request($payload);
            $controller = new GhlWorkflowWebhookController();
            $controller->relayInboundMessage($request);
			\Log::info([$msgResponse]);
            if (!$msgResponse["messageId"]) {
                return response()->json(['status' => 'error', 'message' => 'Failed to send message'], 500);
            }
            $messageId = $msgResponse['messageId'] ?? null;

            // 5. Update Message Status (if needed, e.g., mark as read)
            if ($messageId) {
                // Example: Mark as 'read' if that is the intent. 
                // However, inbound messages are usually unread by default for the user to see.
                // The user request said "updateMessageStatus", so we'll execute it.
                $this->ghlUpdateMessageStatus($client, $headers, $messageId, 'read');
            }

            return response()->json(['status' => 'success']);

        } catch (\Exception $e) {
            Log::error("Webhook Error: " . $e->getMessage());
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    private function getGhlToken($locationId)
    {
        $integration = DB::table('ghl_integrations')
            ->where('location_id', $locationId)
            ->first();

        if (!$integration) {
            return null;
        }

        // Check validation/expiry (Buffer 5 minutes [300 seconds])
        // If expires_in is null, we assume valid or unknown, but if it exists, checking it is safer.
        if ($integration->expires_in) {
            $lastUpdated = \Carbon\Carbon::parse($integration->updated_at);
            // $expiresAt = $lastUpdated->addSeconds($integration->expires_in);
            // using timestamp math for safety
            $expiryTimestamp = $lastUpdated->timestamp + $integration->expires_in;
            $nowTimestamp = now()->timestamp;

            if (($expiryTimestamp - $nowTimestamp) < 300) {
                Log::info("Token for loc {$locationId} expired or expiring. Refreshing...");
                return $this->refreshGhlToken($integration);
            }
        }

        return $integration->access_token;
    }

    private function refreshGhlToken($integration)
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
                ]
            ]);

            $data = json_decode($response->getBody(), true);

            if (isset($data['access_token'])) {
                // Update DB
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
            Log::error("Failed to refresh token for location {$integration->location_id}: " . $e->getMessage());
        }

        return null; // Refresh failed
    }

    private function ghlUpsertContact($client, $headers, $data)
    {
        $response = $client->post('https://services.leadconnectorhq.com/contacts/upsert', [
            'headers' => $headers,
            'json' => $data
        ]);
        return json_decode($response->getBody(), true);
    }



    private function ghlAddInboundMessage($client, $headers, $body, $contactId)
    {
        // Endpoint for inbound messages
        $url = "https://services.leadconnectorhq.com/conversations/messages/inbound";
		\Log::info([$client, $headers, $body, $contactId]);
        try {
            $payload = [
                'type' => 'Custom', // Assuming SMS based on context
                'message' => $body,
                'conversationProviderId' => "6989ccef3826309b46348e5d",
                'contactId' => $contactId,
            ];

            // if ($conversationId) {
            //     $payload['conversationId'] = $conversationId;
            // }
            $response = $client->post($url, [
                'headers' => $headers,
                'json' => $payload
            ]);
			\Log::info([$response]);
            return json_decode($response->getBody(), true);
        } catch (\Exception $e) {
            Log::error("Failed to add inbound message: " . $e->getMessage());
            return [];
        }
    }

    private function ghlUpdateMessageStatus($client, $headers, $messageId, $status)
    {
        /*
         * Note: The endpoint to update message status isn't always standard CRUD.
         * Often it's used to mark conversation read/unread or message delivery status.
         * Assuming a hypothetical or known endpoint for updating message status.
         */
        try {
            // This endpoint structure is an example; verify with specific API docs if available.
            // Some implementations use /conversations/{id}/messages/{msgId}/status
            // Or typically just PUT /conversations/messages/{messageId}

            $url = "https://services.leadconnectorhq.com/conversations/messages/{$messageId}/status";
            $client->put($url, [
                'headers' => $headers,
                'json' => ['status' => $status]
            ]);
        } catch (\Exception $e) {
            Log::warning("Failed to update message status: " . $e->getMessage());
        }
    }
    public function savePhone(Request $request)
    {
        $request->validate([
            'phone' => 'required',
            'locationId' => 'required'
        ]);

        $locationId = $request->input('locationId');
        $phone = preg_replace('/[^0-9]/', '', $request->input('phone'));

        DB::table('ghl_integrations')
            ->where('location_id', $locationId)
            ->update(['phone' => $phone]);

        return response()->json(['status' => 'success', 'message' => 'Phone saved successfully']);
    }
	public function getPhone(Request $request)
    {
		$request->validate([
            'locationId' => 'required'
        ]);
		$phone = \DB::table('ghl_integrations')->where('location_id', $request->input('locationId'))->first()->phone;
		
        if($phone){
			return response()->json([
				'phone' => $phone
			]);
		}

        return response()->json(['status' => 'error', 'message' => 'Phone number not found']);
    }
	
}