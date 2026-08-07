<?php

namespace App\Http\Controllers;
use App\Dnc;
use App\Log;
use App\User;
use App\Contact;
use App\Schedule;
use App\Responder;
use GuzzleHttp\Client;
use Carbon\Carbon;
use App\TimeSetting;
use App\ScheduleMeta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Http\Providers\VoipSmsProvider;
use App\Http\Providers\TwilioSourceProvider;

class SmsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        // dd(786);
		\Log::info('Cron job hit this function');
		
        $today          = Carbon::now('GMT-5')->format('Y-m-d');
        $currenttime    = Carbon::now('GMT-5')->format('H:i:s');
        $tomorrow       = Date('Y-m-d', strtotime('+3 days'));
        
        //$tomorrow   = $tomorrow  . ' 23:59:59';
		$tomorrow   = $tomorrow  ." ".  $currenttime;
        $today      = $today ." ".  $currenttime;
        
        $schedules = Schedule::where('status', 'pending')->whereBetween('scheduled_at', [$today, $tomorrow])->get();
		//dd($schedules);
		\Log::info($schedules);
        foreach($schedules as $schedule){
            
            $twilio = new VoipSmsProvider();
            $from           = $schedule->from_number;
            $email          = $schedule->contact->email;
            $message_body   = $schedule->message_body;
            $to             = $schedule->contact->phone_number;
            $name           = $schedule->contact->first_name.' '.$schedule->contact->last_name;
            $date           = $schedule->scheduled_at;
            
            /**
             * Replace if any Variable Given in Message
             */
            $temp_body  = $message_body;
            $message    = str_replace("[name]",$name,$temp_body);
            $message    = str_replace("[email]",$email,$message);
            $message    = str_replace("[phone]",$to,$message);
            $message    = str_replace("[date]",$date,$message);

            \Log::info('Replace Name: ');
            \Log::info($name);
            \Log::info('Replace Message: ');
            \Log::info($message);
            
            $dnc       = Dnc::where('from', $to)->first();
            $timecheck = TimeSetting::where('user_id', $schedule->user_id)->first();
            
            $time1 = strtotime($today);
            $time2 = strtotime($schedule->scheduled_at);
            if($time2 < $time1) {
                $time2 += 24 * 60 * 60;
            }
            $time = ($time2 - $time1) / 60;
            
            $hours = $time / 60;
            
            if(!$dnc){
                // echo $hours;
                // echo '<br>';
                // echo $timecheck->time;
                if($hours <= $timecheck->time ){
                    
                     //dd($hours);

                    $response     = $twilio->sendMessage( $from, $to, $message);

                    $scheduleMeta = new ScheduleMeta();
                    
                    $scheduleMeta->user_id       = $schedule->user_id;
                    $scheduleMeta->schedule_id   = $schedule->id;
                    $scheduleMeta->from_number   = $from;
                    $scheduleMeta->to_number     = $to;
                    $scheduleMeta->message       = $message;
                    
                    if ($response->success){
                        $scheduleMeta->message_sid   = $response->uuid;
                        $scheduleMeta->status        = 'sent';
                        
                    }else{
                        $scheduleMeta->status        = 'failed';
                        $scheduleMeta->error_code    = '';
                        $scheduleMeta->error_message = $response->response;
                    }

                    $scheduleMeta->save();
                    $schedulestatus = Schedule::find($schedule->id);
                    $schedulestatus->status = 'sent';
                    $schedulestatus->save();
                }
            }
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function incoming(Request $request)
    {
		\Log::info($request);
		\Log::info('incoming sms');
		$toNo = '+'.$request->to;
		$fromNo = '+'.$request->from;
		
		$user = User::where('number', $toNo)->latest('id')->first();
		$checkContact = Contact::where('user_id', $user->id)->where('phone_number', $fromNo)->first();
		if(!$checkContact){
			$contact                = new Contact();
			$contact->user_id       = $user->id;
			$contact->first_name    = 'New';
			$contact->last_name     = 'User';
			$contact->email         = 'noreply@dragonmessages.com';
			$contact->phone_number  = $fromNo;
			$contact->group_id      = null;
			$contact->save();
		}
		
		$log = Log::where('to', $fromNo)->latest('id')->first();
		\Log::info('user'.$user);
		\Log::info('Logs'.$log);
        $InBound                = new Log();
		if($log){
		$InBound->user_id    	= $user->id;
		$InBound->contact_id    = $log->contact_id;
		}else{
		
		$InBound->user_id    	= $user->id;
		$InBound->contact_id    = 0;
		}
        $InBound->to            = $fromNo;
        $InBound->from          = $toNo;  
        $InBound->message_body  = $request->text;
        $InBound->message_sid   = $request->uuid;
        $InBound->direction     = 'Received';
        $InBound->status        = 'unread';
        $InBound->save();

		$autoResponse = Responder::where('name', $request->text)->first();
        
        if($autoResponse && $autoResponse->name == $request->text){
            \Log::info('response body'.$request);

            $twilio = new VoipSmsProvider();
            $response     = $twilio->sendMessage( $request->to, $request->from, $autoResponse->message);
            $outBound               = new Log();
            if($log){
                $outBound->user_id    	= $user->id;
                $outBound->contact_id   = $log->contact_id;
            }else{
                $outBound->user_id    	= $user->id;
                $outBound->contact_id   = 0;
            }
                $outBound->to            = $fromNo;
                $outBound->from          = $toNo;  
                $outBound->message_body  = $request->text;
            
            if ($response->success){
                $outBound->status        = 'sent';
                $outBound->direction     = 'outbound-api';
                $outBound->message_sid   = $response->uuid;
            }else{
                $outBound->status        = 'failed';
                $outBound->direction     = 'outbound-api';
            }
            $outBound->save();
           
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $sms = Dnc::truncate();
    }

	public function incomingGhl(Request $request)
	{
		
		\Log::info('Incoming SMS Request from GHL', $request->all());
		$to = $request->input('phone') ?? $request->input('data.phone');
    	$message = $request->input('message') ?? $request->input('data.message');
		$locationId = $request->input('locationId') ?? $request->input('extras.locationId');
		//$from = '+14054219877';
		\Log::info($to);
		\Log::info($message);
		$to = preg_replace('/[^0-9]/', '', $to);
		$ghlInt = \DB::table('ghl_integrations')->where('location_id', $locationId)->first();
		$from = preg_replace('/[^0-9]/', '', $ghlInt->phone);
  		$accessToken = $ghlInt->access_token;
		\Log::info($from);
        if (!$from) {
            return response()->json(['status' => 'error', 'message' => 'Integration not found for phone number: ' . $to], 404);
        }		


		$twilio = new VoipSmsProvider();
		$response     = $twilio->sendMessage( $from, $to, $message);
		if ($response->success){
			
			if($request->input('data.message_type') == 'action'){
				$this->ghlSendMessage($accessToken, $request->input('extras.contactId'), $message);
			}
			return response()->json([
				'success' => true,
				'status'  => 'sent',
				'message' => 'Message sent successfully',
			], 200);
		}else{
			return response()->json([
				'success' => false,
				'status'  => 'failed',
				'message' => $response->response,
			], 400);
		}
	}
	
	public function ghlSendMessage($token, $contactId, $message)
	{
    $client = new Client();

		try {
			$response = $client->post('https://services.leadconnectorhq.com/conversations/messages', [
				'headers' => [
					'Content-Type'  => 'application/json',
					'Accept'        => 'application/json',
					'Version'       => '2021-04-15',
					'Authorization' => 'Bearer ' . $token,
				],
				'json' => [
					"type" => "Custom",
					"contactId" => $contactId,
					"message" => $message,
					"status" => "delivered",
					"conversationProviderId" => "6989ccef3826309b46348e5d"
				]
			]);

			return json_decode($response->getBody(), true);

		} catch (\RequestException $e) {

			if ($e->hasResponse()) {
				return response()->json([
					'error' => $e->getResponse()->getBody()->getContents()
				], $e->getResponse()->getStatusCode());
			}

			return response()->json([
				'error' => $e->getMessage()
			], 500);
		}
	}

	public function getNumber(Request $request)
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
