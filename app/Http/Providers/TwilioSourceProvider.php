<?php
/**
 * Twilio REST API Source Provider Class.
 * This class define Twilio REST API useful method which are required in project
 *
 * @author : AdnanShabbir
 * Date: 21/10/2018
 * Time: 11:08
 */

namespace App\Http\Providers;

use App\Setting;
use Twilio\Exceptions\TwilioException;
//use Twilio\Rest\Client;
use SignalWire\Rest\Client;
use SignalWire\LaML;

class TwilioSourceProvider
{
	protected $userId;
	protected $authToken;
	protected $accountSid;

	/**
	 * TwilioSourceProvider constructor.
	 *
	 * @param $userId
	 */
	public function __construct( $userId )
	{
		$this->userId = $userId;
		$this->setTwilioCredentials( $userId );
	}

	/**
	 * @param $userId
	 */
	public function setTwilioCredentials( $userId )
	{
		$settings         = Setting::where( 'user_id', 1 )->first();
		$this->authToken  = $settings->token;
		$this->accountSid = $settings->sid;
		$this->accountUrl = $settings->url;
	}

	/**
	 * Fetch Twilio account numbers
	 *
	 * @return null|TwilioException|array
	 */
	public function listNumbers()
	{

		$response = null;

		try {
			$twilio               = new Client(  
				$this->accountSid,  //replace with project key
				$this->authToken,        //replace with token
				array("signalwireSpaceUrl" => $this->accountUrl) );
			$incomingPhoneNumbers = $twilio->incomingPhoneNumbers->read();
			$counter              = 0;

			foreach ( $incomingPhoneNumbers as $record ) {

				$response[ $counter ][ 'phone_number' ]           = $record->phoneNumber;
				$response[ $counter ][ 'account_sid' ]            = $record->accountSid;
				$response[ $counter ][ 'number_sid' ]             = $record->sid;
				$response[ $counter ][ 'date_created' ]           = $record->dateCreated;
				$response[ $counter ][ 'date_updated' ]           = $record->dateUpdated;
				$response[ $counter ][ 'friendly_name' ]          = $record->friendlyName;
				$response[ $counter ][ 'sms_application_sid' ]    = $record->smsApplicationSid;
				$response[ $counter ][ 'sms_url' ]                = $record->smsUrl;
				$response[ $counter ][ 'sms_method' ]             = $record->smsMethod;
				$response[ $counter ][ 'sms_fallback_method' ]    = $record->smsFallbackMethod;
				$response[ $counter ][ 'sms_fallback_url' ]       = $record->smsFallbackUrl;
				$response[ $counter ][ 'status_callback_method' ] = $record->statusCallbackMethod;
				$response[ $counter ][ 'capabilities' ]           = $record->capabilities;
				$counter ++;
			}
		} catch ( TwilioException $exception ) {
			$response[ 'error_code' ]    = $exception->getCode();
			$response[ 'error_message' ] = $exception->getMessage();
		}

		return $response;
	}

	/**
	 * Send simple plain messages
	 *
	 * @param $from
	 * @param $to
	 * @param $message
	 *
	 * @return null|\Twilio\Rest\Api\V2010\Account\MessageInstance
	 */
	public function sendMessage( $from, $to, $message )
	{
		
		$response = null;

		try {
			$twilio   = new Client( 
				$this->accountSid,  //replace with project key
				$this->authToken,        //replace with token
				array("signalwireSpaceUrl" => $this->accountUrl)
			 );
			$request = $twilio->messages->create(
				$to,// Where to send a text message (your cell phone?)
				[
					'from' 			 => $from,
					'body' 			 => $message,
					// 'statusCallback' => route('twilio.sms.statusCallBack'),
				]
			);
			// dd($request);
			$response[ 'uuid' ]          = $request->sid;
			$response[ 'account_sid' ]   = $request->accountSid;
			$response[ 'from' ]          = $request->from;
			$response[ 'to' ]            = $request->to;
			$response[ 'body' ]          = $request->body;
			$response[ 'status' ]        = $request->status;
			$response[ 'error_code' ]    = $request->errorCode;
			$response[ 'error_message' ] = $request->errorMessage;
			$response[ 'date_sent' ]     = $request->dateSent;
			$response[ 'direction' ]     = $request->direction;

		} catch ( TwilioException $exception ) {
			$response[ 'error_code' ]    = $exception->getCode();
			$response[ 'error_message' ] = $exception->getMessage();
		}
		// dd($response);
		return $response;
	}

	/**
	 * Update a number directly to Twilio
	 * Initiated from the purchase numbers view
	 *
	 * @ref-url https://www.twilio.com/docs/tutorials/buy-a-number
	 * @ref-url https://www.twilio.com/docs/api/rest/incoming-phone-numbers#create-a-new-incomingphonenumber in use
	 */
	public function updateNumber($sid,array $params){
		try{
			$twilio   = new Client(  
				$this->accountSid,  //replace with project key
				$this->authToken,        //replace with token
				array("signalwireSpaceUrl" => $this->accountUrl) );
			$response = $twilio->incomingPhoneNumbers($sid)

			->update(array(
							"voiceUrl"             => $params['url'],
							'voiceMethod'		=> 'POST'
						)
			);
			return (Object)[
				'success'      =>  true,
				'message'   =>  $response,
			];
		}catch(Exception $ex){
			return (Object)[
				'success'      =>  true,
				'message'   =>  $ex->getMessage()
			];
		}
	}

	public function sendFax( $from, $to, $filePath )
	{
		
		$response = null;

		try {
			$twilio   = new Client( 
				$this->accountSid,  //replace with project key
				$this->authToken,        //replace with token
				array("signalwireSpaceUrl" => $this->accountUrl)
			 );
			$request = $twilio->fax->v1->faxes
			->create($to, // to
					 $filePath,// mediaUrl
					 array("from" => $from)
			);
			$response[ 'success' ]       = true;
			$response[ 'uuid' ]          = $request->sid;
			$response[ 'account_sid' ]   = $request->accountSid;
			$response[ 'from' ]          = $request->from;
			$response[ 'to' ]            = $request->to;
			$response[ 'mediaSid' ]      = $request->mediaSid;
			$response[ 'status' ]        = $request->status;
			$response[ 'direction' ]     = $request->direction;

		} catch ( TwilioException $exception ) {
			$response[ 'success' ]       = false;
			$response[ 'error_code' ]    = $exception->getCode();
			$response[ 'error_message' ] = $exception->getMessage();
		}
		// dd($response);
		return $response;
	}


}