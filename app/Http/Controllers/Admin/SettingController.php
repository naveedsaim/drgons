<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Setting;

class SettingController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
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
        $settings = Setting::where( 'user_id', auth()->id() )->first();
        
        if(!$settings)

            $settings   = new  Setting;

		return view( 'admin.settings.index', compact( 'settings' ) );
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

			'sid'       => 'required',
            'token'     => 'required',
            'url'     => 'required',
            
        ] );
        
        $settings = Setting::where('user_id', auth()->id() )->first();

        if (!$settings)
        
            $settings   = new  Setting;
	    
		$settings->user_id  = auth()->Id();
		$settings->sid      = $request->sid;
		$settings->token    = $request->token;
		$settings->url      = $request->url;
		$settings->save();

		// success message
		$request->session()->flash( 'alert-success', 'Settings has been updated successfully!' );

		// redirect back
		return redirect()->back();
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
}
