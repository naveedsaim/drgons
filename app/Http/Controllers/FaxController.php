<?php

namespace App\Http\Controllers;

use App\Fax;
use App\User;
use App\Contact;
use App\Template;
use Illuminate\Http\Request;
use App\Http\Providers\TwilioSourceProvider;

class FaxController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($type = null)
    {
        $faxes = Fax::where('user_id', auth()->id())
        ->where('direction', $type)
        ->get();
        $counter = 0;
        return view( 'user.fax.index', compact('faxes', 'counter') );
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $user       = User::find(auth()->id());
        $users      = Contact::where('fax_number','!=', null )->where('user_id', auth()->id())->get();
        $templates  = Template::where('user_id', auth()->id())->get();
        
        return view('user.fax.create', compact( 'templates', 'user', 'users'));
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
			'patient_id'      => 'required',
            'media'           => "required|mimetypes:application/pdf|max:10000",  
        ]);
        $file = $request->media;
        $file_name = $file->getClientOriginalName();
        $relativePath = "assets/faxes/";
                 /**
         * Check if Directory is not Exist than Create one
        */
        if (!file_exists($relativePath)) {
            mkdir($relativePath, 0777, true);
        }
        
        $contact    = Contact::find($request->patient_id);
        $from       = auth()->user()->number;
        $to         = $contact->phone_number;
        $fax               = new Fax();
        $fax->user_id      = auth()->id();
        $fax->contact_id   = $contact->id;
        $fax->to           = $to;
        $fax->from         = $from;
        $fax->direction    = 'outbound';
        $fax->status       = 'pendding';

        if($request->file('media')){
            $media          = md5(microtime()).'.'.$request->file('media')->getClientOriginalExtension();
            $fax->message_body = asset($relativePath.$media);
            $request->file('media')->move('assets/faxes', $media);
        }
        
        $fax->save();

        $twilio = new TwilioSourceProvider(auth()->id());
        $response     = $twilio->sendFax( $from, $to, $fax->message_body);
        if ($response['success'] == true ){
            $fax->message_sid   = $response['uuid'];
            $fax->status        = 'sent';
        }else{
            $fax->status        = 'failed';
            $fax->error_code    = $response['error_code'];
            $fax->error_message = $response['error_message'];
        }
        
        $fax->save();
        // success message
		$request->session()->flash( 'alert-success', 'Fax has been Sent successfully!' );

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
        $template = Fax::find($id);

        return view( 'user.response.edit', compact('template') );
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
        $this->validate( $request, [

			'title'          => 'required',
            'body'           => 'required',
            
        ] );

        $template               = Fax::find($id);
        $template->user_id      = auth()->id();
        $template->name        = $request->title;
        $template->message         = $request->body;
        $template->save();

        // success message
		$request->session()->flash( 'alert-success', 'Auto Response has been Updated successfully!' );

		// redirect 
		return redirect()->route('Fax.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $template  = Fax::find($id);
        $template->delete();
        // success message
        session()->flash( 'alert-success', 'Auto Response Sms has been Deleted successfully!' );
        
        return redirect()->back();
    }
	
	public function incoming(Request $request)
    {
        \Log::info('incoming Fax');
		\Log::info($request);
        $user    = User::where('number', $request->To)->latest('id')->first();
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
        $contact = Contact::where('phone_number',$request->From)->first();

        $from       = $user->number;
        $to         = $contact->phone_number;
        $fax               = new Fax();
        $fax->user_id      = $user->id;
        $fax->contact_id   = $contact->id;
        $fax->to           = $from;
        $fax->from         = $to;
        $fax->direction    = 'inbound';
        $fax->status       = 'received';

        if($request->MediaUrl){
        //     $media          = md5(microtime()).'.'.$request->file('media')->getClientOriginalExtension();
            $fax->message_body = $request->MediaUrl;
            // $request->file('media')->move('assets/faxes', $media);
        }
        
        $fax->save();
		return true;
    }
}
