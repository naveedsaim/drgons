<?php

namespace App\Http\Controllers;
use App\Dnc;
use App\Schedule;
use Carbon\Carbon;
use App\Http\Providers\TwilioSourceProvider;
use App\Log;
use App\Contact;
use App\ScheduleMeta;
use App\TimeSetting;
use App\User;
use App\Responder;
use Illuminate\Http\Request;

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
            
            $twilio = new TwilioSourceProvider($schedule->user_id);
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
                    
                    if ($response['error_code'] == null ){
                        $scheduleMeta->message_sid   = $response['uuid'];
                        $scheduleMeta->status        = 'sent';
                        
                    }else{
                        $scheduleMeta->status        = 'failed';
                        $scheduleMeta->error_code    = $response['error_code'];
                        $scheduleMeta->error_message = $response['error_message'];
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
		$user = User::where('number', $request->To)->latest('id')->first();
		$checkContact = Contact::where('user_id', $user->id)->where('phone_number', $request->From)->first();
		if(!$checkContact){
			$contact                = new Contact();
			$contact->user_id       = $user->id;
			$contact->first_name    = 'New';
			$contact->last_name     = 'User';
			$contact->email         = 'noreply@dragonmessages.com';
			$contact->phone_number  = $request->From;
			$contact->group_id      = null;
			$contact->save();
		}
		
		$log = Log::where('to', $request->From)->latest('id')->first();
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
        $InBound->to            = $request->From;
        $InBound->from          = $request->To;  
        $InBound->message_body  = $request->Body;
        $InBound->message_sid   = $request->MessageSid;
        $InBound->direction     = 'Received';
        $InBound->status        = 'unread';
        $InBound->save();

		$autoResponse = Responder::where('name', $request->Body)->first();
        
        if($autoResponse && $autoResponse->name == $request->Body){
            \Log::info('response body'.$request);

            $twilio = new TwilioSourceProvider(1);
            $response     = $twilio->sendMessage( $request->To, $request->From, $autoResponse->message);
            $outBound               = new Log();
            if($log){
                $outBound->user_id    	= $user->id;
                $outBound->contact_id   = $log->contact_id;
            }else{
                $outBound->user_id    	= $user->id;
                $outBound->contact_id   = 0;
            }
                $outBound->to            = $request->From;
                $outBound->from          = $request->To;  
                $outBound->message_body  = $request->Body;

            if ($response['error_code'] == null ){
                $outBound->status        = 'sent';
                $outBound->direction     = $response[ 'direction' ];
                $outBound->message_sid   = $response[ 'uuid' ];
            }else{
                $outBound->status        = 'failed';
                $outBound->direction     = $response[ 'direction' ];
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
}
