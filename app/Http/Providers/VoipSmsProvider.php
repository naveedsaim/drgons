<?php

namespace App\Http\Providers;

use Exception;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;

class VoipSmsProvider
{
    private $apiUrl;
    private $apiKey;
    private $apiSecret;

    public function __construct()
    {
        $this->apiUrl = 'https://api4.apidaze.io/9ihqvb06';
        $this->apiKey = '9ihqvb06'; // Replace with your API key
        $this->apiSecret = 'a4dc9127e006e10a6c1334a01a205f56'; // Replace with your API secret
    }

    public function sendMessage(string $origin, string $destination, string $body)
    {
        try {
            // Initialize the Guzzle HTTP Client
            $client = new Client([
                'base_uri' => 'https://api4.apidaze.io/9ihqvb06/',
                'timeout'  => 10.0,
            ]);

            // Define your API key and secret
            $api_key = '9ihqvb06'; // Replace with your actual API key
            $api_secret = 'a4dc9127e006e10a6c1334a01a205f56'; // Replace with your actual API secret
        
            // API endpoint
            $endpoint = 'sms/send';
        
            // Request headers
            $headers = [
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
            ];
        
            // Request body
            $requestBody = [
                'to'            => str_replace('+', '', $destination),
                'from'          => str_replace('+', '', $origin),
                'body'          => $body,
                'message_type'  => 'SMS',
                'num_retries'   => 3,
                'skip_defer'    => false,
            ];
        
        
            $response = $client->post($endpoint, [
                'headers' => $headers,
                'query'   => [
                    'api_secret' => $api_secret,
                ],
                'json'    => $requestBody,
            ]);
            
            $responseBody = json_decode($response->getBody()->getContents());
            $responseCode = $response->getStatusCode();
            
            return (Object)[
                'success'   => $responseBody->ok,
                'status'    => $responseCode,
                'uuid'  => $responseBody->details->uuid,
                'response'  => $responseBody->message
            ];
        
        } catch (\Exception $e) {
            // Handle errors
            return (Object)[
                'success'   => false,
                'status'    => $e->getCode(),
                'uuid'    => null,
                'response'  => $e->getMessage()
            ];
        }
        
    }
}
