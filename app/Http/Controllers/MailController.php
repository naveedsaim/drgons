<?php

namespace App\Http\Controllers;

use App\Contact;
use Webklex\PHPIMAP\Client;
use Illuminate\Http\Request;
use Webklex\PHPIMAP\ClientManager;
use App\Http\Providers\TwilioSourceProvider;

class MailController extends Controller
{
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
                $body = $oMessage->getTextBody(true);
                
                if($body){
                    $message = $subject . " => Message Body: ".$body;
                
                   $twilio  = new TwilioSourceProvider( auth()->id() );
                   $twilio->sendMessage( '+18328722228', '+18312318398', $message );
               }


                $oMessage->delete($expunge = true);
                
            }
        }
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

    public function optin(Request $request){
        return view('auth.optout');
    }
    public function optout(Request $request){
        $request->merge([
            'phone_number'  =>  $this->makeInternalNumber($request->phone_number)
            ]);

            $rules = [

			'first_name'    => 'required',
			'last_name'     => 'required',
            'email'         => 'nullable|email',
            'phone_number'  => 'required|min:8|max:15',
            // 'group'         => 'required',
            // 'country'       => 'required',
            
        ];

        $message = [

            'phone_number.required'  => 'The Provided Number is Invalid'
        ];
        
        $this->validate($request,$rules, $message);
        
        $contact                = new Contact();
        $contact->user_id       = 2;
        $contact->first_name    = $request->first_name;
        $contact->last_name     = $request->last_name;
        $contact->email         = $request->email;
        $contact->phone_number  = $request->phone_number;
        $contact->group_id      = null;
        $contact->save();

        // success message
		$request->session()->flash( 'alert-success', 'Contact has been Created successfully!' );

		// redirect back
		return redirect()->back();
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
        if ( $size == 12 and $this->startsWith( $number, '+1' ) ) {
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
}
