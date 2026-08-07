<?php

namespace App\Http\Controllers;

use App\Contact;
use App\Optput;
use Illuminate\Http\Request;

class OptoutController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $optouts = Optput::where('user_id',auth()->id())->get();
        $counter = 0;
        return view('user.optout.index', compact('optouts','counter'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('auth.optout');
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
            'phone_number'  =>  $this->makeInternalNumber($request->phone_number)
        ]);

        $rules = [
			'first_name'    => 'required',
			'last_name'     => 'required',
            'email'         => 'nullable|email',
            'phone_number'  => 'required|min:8|max:15',            
        ];

        $message = [
            'phone_number.required'  => 'The Provided Number is Invalid'
        ];
        
        $this->validate($request,$rules, $message);

        $findContact = Contact::where('phone_number',$request->phone_number)
        ->orWhere('email',$request->email)->first();
        
        $contact                = new Optput();
        $contact->user_id       = $findContact?$findContact->user_id:2;
        $contact->first_name    = $request->first_name;
        $contact->last_name     = $request->last_name;
        $contact->email         = $request->email;
        $contact->phone_number  = $request->phone_number;
        $contact->from_number   = $request->from_number;
        $contact->message       = $request->message;
        $contact->optout        = $request->optout;
        $contact->save();

        // success message
		$request->session()->flash( 'alert-success', 'form has been submited successfully!' );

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
