<?php

namespace App\Http\Controllers;

use App\Http\Providers\VoipCall;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CallController extends Controller
{
    /**
     * Show the browser dialer page.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        return view('user.call.dialer', [
            'rtcConfig' => [
                'apiKey' => config('services.apidaze.api_key'),
                'wsurl' => config('services.apidaze.webrtc_ws_url'),
                'callerId' => '13373820913',//auth()->user()->number,
                'iceServers' => array_filter([
                    config('services.apidaze.webrtc_stun_url')
                        ? ['urls' => config('services.apidaze.webrtc_stun_url')]
                        : null,
                ]),
            ],
        ]);
    }

    /**
     * Serve the bundled APIdaze browser SDK used by the dialer.
     *
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function rtc()
    {
        return response()->file(app_path('Http/Providers/rtc.js'), [
            'Content-Type' => 'application/javascript; charset=UTF-8',
        ]);
    }

    public function store(Request $request)
    {
        $request->merge([
            'phone_number' => preg_replace('/\D+/', '', (string) $request->phone_number),
        ]);

        $this->validate($request, [
            'phone_number' => [
                'required',
                'regex:/^(?:1)?[2-9]\d{2}[2-9]\d{6}$/',
            ],
        ], [
            'phone_number.required' => 'Please enter a phone number.',
            'phone_number.regex' => 'Please enter a valid US phone number.',
        ]);

        $to = $this->normalizeUsNumber($request->phone_number);
        $from = 13373820913;//auth()->user()->number;

        if (!$from) {
            return response()->json([
                'success' => false,
                'message' => 'Your account does not have a calling number configured.',
            ], 422);
        }

        $voipCall = new VoipCall(auth()->id());
        $response = $voipCall->makeCall($from, $to);

        if (isset($response['success']) && $response['success'] == true) {
            return response()->json([
                'success' => true,
                'message' => 'Call started successfully.',
                'call_sid' => $response['uuid'],
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => isset($response['error_message']) ? $response['error_message'] : 'Unable to start call.',
        ], 422);
    }

    /**
     * POST /api/v1/calls -- place a call from an external client.
     *
     * `from` is dialed first; once that leg answers, Apidaze bridges it to `to`.
     * Both numbers are supplied by the caller.
     *
     * Validated explicitly rather than with $this->validate() so the response is
     * always JSON, even if the client omits an Accept header.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function apiCall(Request $request)
    {
        $input = [
            'from' => preg_replace('/\D+/', '', (string) $request->input('from')),
            'to'   => preg_replace('/\D+/', '', (string) $request->input('to')),
        ];

        $validator = Validator::make($input, [
            'from' => ['required', 'regex:/^1?[2-9]\d{2}[2-9]\d{6}$/'],
            'to'   => ['required', 'regex:/^1?[2-9]\d{2}[2-9]\d{6}$/'],
        ], [
            'from.required' => 'The originating number is required.',
            'from.regex'    => 'The originating number must be a valid US number.',
            'to.required'   => 'The destination number is required.',
            'to.regex'      => 'The destination number must be a valid US number.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid request.',
                'errors'  => $validator->errors()->toArray(),
            ], 422);
        }

        $voipCall = new VoipCall(null);
        $response = $voipCall->makeCall(
            $this->normalizeUsNumber($input['from']),
            $this->normalizeUsNumber($input['to'])
        );

        if (isset($response['success']) && $response['success'] == true) {
            return response()->json([
                'success'   => true,
                'message'   => 'Call started successfully.',
                'call_uuid' => $response['uuid'],
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => isset($response['error_message'])
                ? $response['error_message']
                : 'Unable to start call.',
        ], 422);
    }

    /**
     * Apidaze ExternalScript handler (answer/speak/dial instructions).
     *
     * Apidaze invokes this automatically when a call hits your application --
     * set this route's public URL as the ExternalScript URL on your API key in
     * the Apidaze dashboard. It returns Apidaze XML (<document><work>...),
     * NOT Twilio TwiML. Add a <dial> command inside <work> to bridge legs.
     */
    public function voice(Request $request)
    {
        // Log exactly what Apidaze sends so we can see how it forwards the
        // WebRTC userKeys (destination number). Check /log after a test call.
        \Log::info('Apidaze ExternalScript hit.', [
            'query' => $request->query(),
            'post' => $request->post(),
            'all' => $request->all(),
        ]);

        $destination = $request->input('destination')
            ?: $request->input('userKeys.destination')
            ?: $request->input('params.userKeys.destination')
            ?: $request->input('userKeys[destination]')
            ?: $this->extractDestinationFromUserKeys($request);
        $destination = $destination ? $this->normalizeUsNumber($destination) : null;

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'
            . '<document>'
            . '<work>'
            . '<answer/>';

        if ($destination) {
            $xml .= '<dial><number>' . e($destination) . '</number></dial>';
        } else {
            $xml .= '<speak language="en" voice="en-US-Standard-C">Call connected from Dragon Messages.</speak>';
        }

        $xml .= '</work>'
            . '</document>';

        return response($xml, 200)->header('Content-Type', 'text/xml');
    }

    /**
     * Apidaze may forward the WebRTC userKeys in several shapes depending on
     * account/version: a JSON-encoded "userKeys" string, or individual
     * channel-variable style keys (e.g. "variable_destination"). Try them all.
     */
    private function extractDestinationFromUserKeys(Request $request)
    {
        // userKeys posted as a JSON string.
        $raw = $request->input('userKeys');
        if (is_string($raw) && $raw !== '') {
            $decoded = json_decode($raw, true);
            if (is_array($decoded) && !empty($decoded['destination'])) {
                return $decoded['destination'];
            }
        }

        // Channel-variable / prefixed variants.
        foreach (['variable_destination', 'var_destination', 'sip_to_user', 'callee'] as $key) {
            if ($request->filled($key)) {
                return $request->input($key);
            }
        }

        return null;
    }

    private function normalizeUsNumber($phoneNumber)
    {
        $digits = preg_replace('/\D+/', '', $phoneNumber);

        if (strlen($digits) == 11 && substr($digits, 0, 1) == '1') {
            $digits = substr($digits, 1);
        }

        return '1' . $digits;
    }
}
