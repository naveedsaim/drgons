<?php

namespace App\Http\Controllers;

use App\TimeSetting;
// use App\Service\Imap\imap;
use App\Service\Imap\imap;
use Webklex\PHPIMAP\Client;
use Illuminate\Http\Request;
use Webklex\PHPIMAP\ClientManager;
use App\Http\Providers\TwilioSourceProvider;

// use Webklex\IMAP\Client as ClientImap;
class TimeSettingController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $cm = new ClientManager($this->mailConfig());
    
        $oClient = new Client([
            'host'          => 'host61.registrar-servers.com',
            'port'          => 993,
            'encryption'    => 'ssl',
            'validate_cert' => true,
            'username'      => 'naveed@ikonic.xyz',
            'password'      => 'naveed@123',
            'protocol'      => 'imap'
        ]);

        
        $oClient->connect();

        $aFolder = $oClient->getFolders();
        
        foreach($aFolder as $oFolder){
            $aMessage = $oFolder->messages()->all()->get();

            foreach($aMessage as $oMessage){
                $subject = 'Subject: "'.$oMessage->getSubject().'" ';
                //    echo 'Attachments: '.$oMessage->getAttachments()->count().'<br />';
                $body = " => Message Body ".$oMessage->getTextBody(true);
                
               $message = $subject . $body;
                $twilio  = new TwilioSourceProvider( auth()->id() );
                $twilio->sendMessage( '+18328722228', '+18312318398', $message );

                $message = $oMessage->delete($expunge = true);
                
                
            }
        }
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
    public function edit()
    {
        $time = TimeSetting::where( 'user_id', auth()->id() )->first();

        if(!$time)

            $time   = new  TimeSetting;
        
            
        
		return view( 'user.timesetting.index', compact( 'time' ) );
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        $this->validate( $request, [

			'time'  => 'required',
            
        ] );
        
        $sms = TimeSetting::where('user_id', auth()->id() )->first();
        if (!$sms)
        
            $sms   = new  TimeSetting;
	    
		$sms->user_id = auth()->Id();
		$sms->time    = $request->time;
		$sms->save();

		// success time
		$request->session()->flash( 'alert-success', 'Time has been updated successfully!' );

		// redirect back
		return redirect()->route('time');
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
    
    public function mailConfig()
    {
        return [

            /*
            |--------------------------------------------------------------------------
            | IMAP default account
            |--------------------------------------------------------------------------
            |
            | The default account identifier. It will be used as default for any missing account parameters.
            | If however the default account is missing a parameter the package default will be used.
            | Set to 'false' [boolean] to disable this functionality.
            |
            */
            'default' => 'default',
        
            /*
            |--------------------------------------------------------------------------
            | Default date format
            |--------------------------------------------------------------------------
            |
            | The default date format is used to convert any given Carbon::class object into a valid date string.
            | These are currently known working formats: "d-M-Y", "d-M-y", "d M y"
            |
            */
            'date_format' => 'd-M-Y',
        
            /*
            |--------------------------------------------------------------------------
            | Available IMAP accounts
            |--------------------------------------------------------------------------
            |
            | Please list all IMAP accounts which you are planning to use within the
            | array below.
            |
            */
            'accounts' => [
        
                'default' => [// account identifier
                    'host'  => 'host61.registrar-servers.com',
                    'port'  => 993,
                    'protocol'  => 'imap', //might also use imap, [pop3 or nntp (untested)]
                    'encryption'    => 'ssl', // Supported: false, 'ssl', 'tls'
                    'validate_cert' => true,
                    'username' => 'naveed@ikonic.xyz',
                    'password' => 'naveed@123',
                ],
        
                /*
                'gmail' => [ // account identifier
                    'host' => 'imap.gmail.com',
                    'port' => 993,
                    'encryption' => 'ssl',
                    'validate_cert' => true,
                    'username' => 'example@gmail.com',
                    'password' => 'PASSWORD',
                ],
                'another' => [ // account identifier
                    'host' => '',
                    'port' => 993,
                    'encryption' => false,
                    'validate_cert' => true,
                    'username' => '',
                    'password' => '',
                ]
                */
            ],
        
            /*
            |--------------------------------------------------------------------------
            | Available IMAP options
            |--------------------------------------------------------------------------
            |
            | Available php imap config parameters are listed below
            |   -Delimiter (optional):
            |       This option is only used when calling $oClient->
            |       You can use any supported char such as ".", "/", (...)
            |   -Fetch option:
            |       IMAP::FT_UID  - Message marked as read by fetching the message
            |       IMAP::FT_PEEK - Fetch the message without setting the "read" flag
            |   -Body download option
            |       Default TRUE
            |   -Attachment download option
            |       Default TRUE
            |   -Flag download option
            |       Default TRUE
            |   -Message key identifier option
            |       You can choose between 'id', 'number' or 'list'
            |       'id'     - Use the MessageID as array key (default, might cause hickups with yahoo mail)
            |       'number' - Use the message number as array key (isn't always unique and can cause some interesting behavior)
            |       'list'   - Use the message list number as array key (incrementing integer (does not always start at 0 or 1)
            |   -Fetch order
            |       'asc'  - Order all messages ascending (probably results in oldest first)
            |       'desc' - Order all messages descending (probably results in newest first)
            |   -Open IMAP options:
            |       DISABLE_AUTHENTICATOR - Disable authentication properties.
            |                               Use 'GSSAPI' if you encounter the following
            |                               error: "Kerberos error: No credentials cache
            |                               file found (try running kinit) (...)"
            |                               or ['GSSAPI','PLAIN'] if you are using outlook mail
            |   -Decoder options (currently only the message subject and attachment name decoder can be set)
            |       'utf-8' - Uses imap_utf8($string) to decode a string
            |       'mimeheader' - Uses mb_decode_mimeheader($string) to decode a string
            |
            */
            'options' => [
                'delimiter' => '/',
                'fetch' => \Webklex\PHPIMAP\IMAP::FT_UID,
                'fetch_body' => true,
                'fetch_attachment' => true,
                'fetch_flags' => true,
                'message_key' => 'id',
                'fetch_order' => 'asc',
                'open' => [
                    // 'DISABLE_AUTHENTICATOR' => 'GSSAPI'
                ],
                'decoder' => [
                    'message' => [
                        'subject' => 'utf-8' // mimeheader
                    ],
                    'attachment' => [
                        'name' => 'utf-8' // mimeheader
                    ]
                ]
            ],
        
            /*
            |--------------------------------------------------------------------------
            | Available masking options
            |--------------------------------------------------------------------------
            |
            | By using your own custom masks you can implement your own methods for
            | a better and faster access and less code to write.
            |
            | Checkout the two examples custom_attachment_mask and custom_message_mask
            | for a quick start.
            |
            | The provided masks below are used as the default masks.
             */
            'masks' => [
                'message' => \Webklex\PHPIMAP\Support\Masks\MessageMask::class,
                'attachment' => \Webklex\PHPIMAP\Support\Masks\AttachmentMask::class
            ]
        ];
    }
}
