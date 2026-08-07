<?php

namespace App\Http\Controllers;

use App\Dnc;
use App\User;
use App\Group;
use App\Campaign;
use App\Template;
use SignalWire\LaML;
// use Twilio\Twiml;
use App\CampaignMeta;
use Illuminate\Http\Request;
use CreateCampaignMetasTable;
use PhpParser\Node\Stmt\Foreach_;
use App\Http\Providers\VoipSmsProvider;
use Illuminate\Support\Facades\Response;
use App\Http\Providers\TwilioSourceProvider;
use Illuminate\Database\Eloquent\Collection;

class CampaignController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        
        $campaigns  = Campaign::with('group')->where('user_id',auth()->id())->paginate(25);
        
        $counter    = 0;


        return view('user.campaign.index', compact('counter', 'campaigns'));
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function message_logs(){

        // $campaigns = CampaignMeta::with('campaign')->get();
        
        // $counter = 0;
        // return view('user.log.index', compact('campaigns', 'counter'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    { 
        $user       = User::find(auth()->id());
        $groups     = Group::where('user_id', auth()->id())->get();
        $templates  = Template::where('user_id', auth()->id())->get();
        // dd($groups);
        return view('user.campaign.create', compact('groups', 'templates', 'user'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validate( $request, [
            
            'title'         => 'required',
			'twilio_number' => 'required',
			'group_id'      => 'required',
			'message_body'  => 'required',
            
        ] );

        // $twilioNumberData   = json_decode( $request->twilio_number );
        // $from               = $twilioNumberData->number;
        $from               = $request->twilio_number;
        $message_body       = $request->message_body;

        $groups = Group::with('contacts')->whereHas('contacts', function($q) use($request){
            $q->where('contacts.group_id',$request->group_id);
        })->get();

        // dd($groups);

        
        $campaign                  = new Campaign();
        $campaign->user_id         = auth()->id();
        $campaign->title           = $request->title;
        $campaign->from_numbers    = $from;
        $campaign->group_id        = $request->group_id;
        $campaign->message_body    = $message_body;
        $campaign->status          = 'in-process';
        $campaign->save();
        $id = $campaign->id;
        
        $response = $this->campaign($groups, $from, $message_body, $id);
        
        $campaign                  = Campaign::find($id);
        $campaign->status          = 'completed';
        $campaign->total_delivered = $response['sent'];
        $campaign->total_failed    = $response['failed'];
        $campaign->total_sent      = $response['total'];
        $campaign->save();

        // success message
		$request->session()->flash( 'alert-success', 'Campaign has been Created successfully!' );

		// redirect back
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
        
        $campaigns = CampaignMeta::where('campaign_id', $id)->paginate(25);
        
        $counter = 0;
        return view('user.campaign.show', compact('counter', 'campaigns') );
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
        $campaign       = Campaign::find($id);
        $campaign->delete();

        $campaignMeta   = CampaignMeta::where('campaign_id',$id)->get();
        Foreach($campaignMeta as $meta){
            $meta->delete();
        }
        // success message
        session()->flash( 'alert-success', 'Campaign has been Deleted successfully!' );
        
        return redirect()->back();
    }

    /**
	 * Get the From Twilio numbers group on page load. An ajax method which
	 * had been written to make campaigns view a little responsive
	 *
	 * @return string
	*/
	public function fromNumberGroups()
	{
        /**
         * Fetch all number from twilio account
         */
        $twilio  = new TwilioSourceProvider( auth()->id() );
        $numbers = collect($twilio->listNumbers());

        /**
         * Check if numbers exist on twilio
         */
        if(!$numbers)
            $numbers    = collect([]);

        /**
         * Filter numbers that are already used
         */
        // $numberAlreadyUsed = Setting::all()->pluck('signalwire_number')->toArray();
        $numberAlreadyUsed = [];

        $filtered = new Collection;
        foreach($numbers as $number){
            if (!in_array($number['phone_number'],$numberAlreadyUsed)){
                $filtered->push((Object)$number);
            }
        }
        
        /**
         * Genrate Html for Numbers drop down
         */
		$html    = '';
        foreach ( $filtered as $number ):
            $numberData = json_encode(array('number' =>$number->phone_number ,'sid' => $number->number_sid ));
            $html .= "<option value='" . $numberData . "'>" . $number->phone_number. "</option>";
        endforeach;

        /**
         * if all numbers used or no number exists in users twilio account
         * than return no number available option
         */
        if (count($numbers) ==0 ){
            $html .= '<option value="" disabled>Numbers no more Available </option>';
        }
		return $html;
    }

    public function campaign($groups, $from, $message_body, $id){

        $twilio = new VoipSmsProvider();

        foreach($groups as $group){
        
            $sent       = 0;
            $failed     = 0;
        
            foreach($group->contacts as $contact){

                // $to     = $contact->country_code.$contact->phone_number;
                $to     = $contact->phone_number;
                $name   = $contact->first_name.' '.$contact->last_name;
                $email  = $contact->email;
                // dd($to);
                // print_r($name);
                /**
                 * Replace if any Variable Given in Message
                 */
                $temp_body = $message_body;
                $message = str_replace("[name]",$name,$temp_body);
                $message = str_replace("[email]",$email,$message);
                $message = str_replace("[phone]",$to,$message);

                \Log::info('Replace Name: ');
                \Log::info($name);
                \Log::info('Replace Message: ');
                \Log::info($message);
                
                $dnc = Dnc::where('from', $to)->first();
                if(!$dnc){

                
                    $response     = $twilio->sendMessage( $from, $to, $message);

                    $campaignMeta = new CampaignMeta();
                    
                    $campaignMeta->user_id       = auth()->id();
                    $campaignMeta->campaign_id   = $id;
                    $campaignMeta->from_number   = $from;
                    $campaignMeta->to_number     = $to;
                    $campaignMeta->message       = $message;
                    
                    if ($response->success){
                        $campaignMeta->message_sid   = $response->uuid;
                        $campaignMeta->status        = 'sent';
                        $sent++;
                    }else{
                        $campaignMeta->status        = 'failed';
                        $campaignMeta->error_code    = '';
                        $campaignMeta->error_message = $response->response;
                        $failed++;
                    }
                    $campaignMeta->save();
                    
                }
            }
            // dd($name);
        }

        return array('sent'=>$sent , 'failed'=>$failed, 'total'=> $sent+$failed );

    }
}
