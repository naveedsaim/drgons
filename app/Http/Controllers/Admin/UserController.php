<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\User;
use App\Http\Providers\TwilioSourceProvider;
use Illuminate\Database\Eloquent\Collection;

class UserController extends Controller
{
     /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $users = User::where('type', 'user')->get();
        $counter = 0;
        // dd($users);
        return view( 'admin.user.index', compact('users', 'counter') );
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view( 'admin.user.create' );
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $rules = [

			'name'      => 'required',
            'email'     => 'required|email|unique:users,email',
            'number'    => 'required|min:8|max:15',
            'password'  => 'required',
            
        ];
        // $twilioNumberData   = json_decode( $request->twilio_number );
        // $from               = $twilioNumberData->number;
        // dd($from);
        
        $this->validate($request,$rules);
        
        $user           = new User();
        $user->name     = $request->name;
        $user->email    = $request->email;
        $user->number   = $request->number;
        $user->type     = 'user';
        $user->password = \Hash::make( $request->password );
        $user->save();

        // success message
		$request->session()->flash( 'alert-success', 'User has been Created successfully!' );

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

        $user = User::find($id);
        // $groups  = Group::where('user_id', auth()->id())->get();

        return view( 'admin.user.edit', compact('user') );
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
        // dd($request);
        $rules = [
			'name'      => 'required',
            'email'     => 'required:unqie,email,',
            'number'    => 'required|min:8|max:15',
            'password'  => 'required',
        ];
        // $twilioNumberData   = json_decode( $request->twilio_number );
        // $from               = $twilioNumberData->number;
        $this->validate($request,$rules);
        
        $user           = User::find($id);
        $user->name     = $request->name;
        $user->email    = $request->email;
        $user->number   = $request->number;
        $user->type     = 'user';
        $user->password = ( null === $request->password ) ? $user->password : \Hash::make( $request->password );
        $user->save();

        // success message
		$request->session()->flash( 'alert-success', 'User has been Updated successfully!' );

		// redirect back
		return redirect()->route('user.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $user  = User::find($id);
        $user->delete();
        // success message
        session()->flash( 'alert-success', 'User has been Deleted successfully!' );
        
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
            // echo $number;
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

        /**
    * Login to users account as Impersonate user
    * 
    * @param int $id
    * @return \Illuminate\Http\Response
    */
    public function login($id){

        // Store Admin id in Session
        \Cookie::queue('Impersonate',auth()->Id(), 120);

        // Login to user Account
        \Auth::loginUsingId($id);

        // Redirect to user dashboard
        return redirect()->route('user.home');
    }
}
