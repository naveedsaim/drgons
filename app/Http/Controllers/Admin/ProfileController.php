<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\User;

class ProfileController extends Controller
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
        $profile = User::find(auth()->id());
        return view('admin.profile.index', compact('profile'));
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
        // dd($request);
        $user = User::find( auth()->id() );
        
        // Set Rules Validation
        $rules = [
            'name'          => 'required|regex:/^[a-zA-Z0-9]+([_\s\-]?[a-zA-Z0-9])+s*$/',
            'email'         => 'required:unqie,email,'.$user->id,
            'password'      => 'nullable|string|min:6|',
            
        ];
        $this->validate($request,$rules);

        // Save to database

        $user               = User::find($user->id);
        $user->name         = $request->name;
        $user->email        = $request->email;
        $user->password     = ( null === $request->password ) ? $user->password : \Hash::make( $request->password );
        $user->save();

        $request->session()->flash( 'alert-success', 'Success: Profile has been Updated Successfully');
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
