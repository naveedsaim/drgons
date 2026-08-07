<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use SignalWire\Rest\Client;
use App\Setting;
use App\Contact;
use App\User;
use App\Log;
use App\Http\Providers\VoipSmsProvider;

class ConversationController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($number = null)
    {
        $contacts = Contact::where('user_id', auth()->id())->get();

        if($number){

            $userdeatails   = Contact::where('user_id', auth()->id())->where('phone_number', $number)->first();
            $messages       = Log::where('user_id', auth()->id())->where('to', $number)->get();
            // dd($number);

        }else{
            $userdeatails   = [];
            $messages       = [];
        }
// dd($contacts);
        return view('user.conversation.index', compact('contacts', 'userdeatails', 'messages'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
		
        $request->merge([
            'to'  =>  $this->makeInternalNumber($request->to)
        ]);
        
		$rules = [

            'to'            => 'required|min:10|max:12',
            'message_body'  => 'required',

        ];
        $message = [

            'to.required'  => 'The Provided Number is Invalid'
        ];

        $this->validate($request,$rules, $message);
 
        $user           = User::where( 'id', auth()->id() )->first();
        $fromNumber     = $user->number; 
        $to             = $request->to;
        $messageBody    = $request->message_body;

        $tonumber   =   Contact::where('user_id', $user->id)->where('phone_number', $to)->first();
        
		if(!$tonumber){
			$contact                = new Contact();
			$contact->user_id       = $user->id;
			$contact->first_name    = 'No';
			$contact->last_name     = 'Name';
			$contact->email         = 'noreply@dragonmessages.com';
			$contact->phone_number  = $to;
			$contact->group_id      = null;
			$contact->save();
			$tonumber = $contact;
		}
        // $response       = $this->sendMessage( $fromNumber, $to, $messageBody  );
        $VoipSms = new VoipSmsProvider();
        $response = $VoipSms->sendMessage( $fromNumber, $to, $messageBody);
		\Log::info([$response]);
        $message                    = new Log();
        $message->user_id           = auth()->id();
        $message->to                = $to;
        $message->from              = $fromNumber;
        $message->contact_id        = $tonumber->id;
        $message->message_body      = $messageBody;
        
        if ($response->success ){
            $message->status        = 'sent';
            $message->direction     = 'outbound-api';
            $message->message_sid   = $response->uuid;
            //success message
            $request->session()->flash( 'alert-success', 'Message has been sent successfully!' );
        }else{
            $message->status        = 'failed';
            $message->direction     = 'outbound-api';
            // error message
            $request->session()->flash( 'alert-warning', 'Message sending failed!'.$response->response );
        }
        $message->save();

        return redirect()->back();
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
        //
    }

    /**
     * Whatever the number is, this method adds International Dial code
     * and country code and finally make number into a
     * internal number format.
     *
     * This method returns number with the size
     * of 12 for the United States
     *
     * @param string $number
     * @param string $country
     *
     * @return null|string
     */
    public function makeInternalNumber( $number, $country = 'US' )
    {
        $number         = $this->clearNumberFormatting( $number );
        $internalNumber = null;
        $size           = strlen( $number );
		
        if ( $country != 'US' ) {
            return $internalNumber;
        }
        // if number size is 12 just return it
        if ( $size == 12 and $this->startsWith( $number, '+' ) ) {
            $internalNumber = $number;
        }
        // if number size is 11 then add + operator from the start
        if ( $size == 11 and $this->startsWith( $number, '1' ) ) {
            $internalNumber = '+' . $number;
        }
        // if number size is 10 then add +1 from the start
        if ( $size == 10 ) {
            $internalNumber = '+1' . $number;
        }
        return $internalNumber;
    }

    /**
     * Clean number formatting style
     *
     * @param string $number
     *
     * @return string
     */
    public function clearNumberFormatting( $number )
    {
        $cleanedNumber = str_replace( " ", "", $number );
        $cleanedNumber = str_replace( "-", "", $cleanedNumber );
        $cleanedNumber = str_replace( ")", "", $cleanedNumber );
        $cleanedNumber = str_replace( "(", "", $cleanedNumber );

        return $cleanedNumber;
    }

    public function startsWith ($string, $startString)
    {
       $len = strlen($startString);
       return (substr($string, 0, $len) === $startString);
    }

    public function inboundMessage(Request $request){
        
        
        \Log::info('Incomming Message:');
        \Log::info($request->all());

        $InboundSms                    = new Log();
        
        $InboundSms->user_id        = '1';
        $InboundSms->to             = $request->from;
        $InboundSms->from           = $request->to;
        // $InboundSms->company_number = $request->To;
        $InboundSms->message_body   = $request->text;
        $InboundSms->direction      = 'Received';
        $InboundSms->status         = 'unread';

        $InboundSms->save();

    }

    public function showMessageAjax(){

        $id   = $_GET['id'];
        $logs = Log::where('to', $id)->where('status', 'unread')->get();
        foreach($logs as $log){
            if($log->direction   == 'Received'){
                $getMesg         = Log::find($log->id);
                $getMesg->status = 'read';
                $getMesg->save();
            }
        }

        $response['unread_messages'] = $logs;
        echo json_encode( $response );

    }
}
