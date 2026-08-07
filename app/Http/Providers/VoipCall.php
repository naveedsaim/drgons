<?php

namespace App\Http\Providers;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Support\Facades\Log;

class VoipCall
{
    protected $apiUrl;
    protected $apiSecret;
    protected $connectTimeout;
    protected $timeout;

    public function __construct($userId)
    {
        // Credentials come from config/services.php (env), never hard-coded.
        $this->apiUrl = rtrim(config('services.apidaze.api_url'), '/') . '/';
        $this->apiSecret = config('services.apidaze.api_secret');
        $this->connectTimeout = (float) config('services.apidaze.connect_timeout', 5);
        $this->timeout = (float) config('services.apidaze.timeout', 30);
    }

    /**
     * Originate an outbound call through the Apidaze REST API.
     *
     * Maps to Apidaze's placeCall(callerid, type, origin, destination):
     *   POST {api_url}/calls?api_secret=...
     * `origin` is dialed first; once it answers Apidaze bridges to `destination`.
     * What happens on the call is driven by the ExternalScript URL configured on
     * your API key (the call.voice route) -- it is NOT passed per call.
     *
     * NOTE on legs: `origin` should be a number that reaches the user (so they
     * can talk). We default it to the user's DID ($from); if your users have a
     * separate personal/agent phone, pass that as `origin` instead.
     *
     * @param string $from Caller ID shown + originating leg (user's DID).
     * @param string $to   Destination number to connect the call to.
     */
    public function makeCall($from, $to)
    {
        try {
            $client = new Client([
                'base_uri' => $this->apiUrl,
                'connect_timeout' => $this->connectTimeout,
                'timeout' => $this->timeout,
            ]);

            $response = $client->post('calls', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/x-www-form-urlencoded',
                ],
                'query' => [
                    'api_secret' => $this->apiSecret,
                ],
                'form_params' => [
                    'callerid' => $this->formatNumber($from),
                    'type' => 'number',
                    'origin' => $this->formatNumber($from),
                    'destination' => $this->formatNumber($to),
                ],
            ]);

            $responseBody = json_decode($response->getBody()->getContents());
            $success = isset($responseBody->ok) ? $responseBody->ok : true;

            return array(
                'success' => $success,
                'uuid' => isset($responseBody->details->uuid)
                    ? $responseBody->details->uuid
                    : (isset($responseBody->uuid) ? $responseBody->uuid : null),
                'status' => $response->getStatusCode(),
                'error_message' => isset($responseBody->message) ? $responseBody->message : null,
                'response' => $responseBody,
            );
        } catch (ConnectException $exception) {
            Log::warning('Apidaze call connection failed.', [
                'error' => $exception->getMessage(),
                'from' => $this->formatNumber($from),
                'to' => $this->formatNumber($to),
            ]);

            return array(
                'success' => false,
                'error_code' => $exception->getCode(),
                'error_message' => 'The calling service did not respond in time. Please try again.',
            );
        } catch (RequestException $exception) {
            $response = $exception->getResponse();
            $body = $response ? (string) $response->getBody() : null;
            $message = 'Unable to start call with the calling service.';

            if ($body) {
                $decoded = json_decode($body);
                if (isset($decoded->message)) {
                    $message = $decoded->message;
                } elseif (isset($decoded->error)) {
                    $message = $decoded->error;
                }
            }

            Log::warning('Apidaze call request failed.', [
                'status' => $response ? $response->getStatusCode() : null,
                'body' => $body,
                'error' => $exception->getMessage(),
                'from' => $this->formatNumber($from),
                'to' => $this->formatNumber($to),
            ]);

            return array(
                'success' => false,
                'error_code' => $exception->getCode(),
                'error_message' => $message,
            );
        } catch (\Exception $exception) {
            Log::error('Apidaze call failed unexpectedly.', [
                'error' => $exception->getMessage(),
                'from' => $this->formatNumber($from),
                'to' => $this->formatNumber($to),
            ]);

            return array(
                'success' => false,
                'error_code' => $exception->getCode(),
                'error_message' => 'Unable to start call. Please try again.',
            );
        }
    }

    private function formatNumber($number)
    {
        return preg_replace('/\D+/', '', $number);
    }
}
