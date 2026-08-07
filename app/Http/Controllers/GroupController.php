<?php

namespace App\Http\Controllers;

use App\Campaign;
use App\Contact;
use App\Group;
use Illuminate\Http\Request;

class GroupController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $groups = Group::where('user_id', auth()->id())->get();
        $counter = 0;
        return view( 'user.group.index', compact('groups', 'counter') );
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view( 'user.group.create' );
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

			'name'          => 'required',
            'description'   => 'nullable',
            
        ] );

        $group              = new Group();
        $group->user_id     = auth()->id();
        $group->name        = $request->name;
        $group->description = $request->description;
        $group->save();

        // success message
		$request->session()->flash( 'alert-success', 'Group has been Created successfully!' );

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
        $groups     = Contact::where('group_id', $id)->get();
        $groupName  = Group::find($id);
        $counter = 0;
        return view('user.group.show', compact('counter', 'groups', 'groupName'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $group = Group::find($id);

        return view( 'user.group.edit', compact('group') );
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

			'name'          => 'required',
            'description'   => 'nullable',
            
        ] );

        $group              = Group::find($id);
        $group->user_id     = auth()->id();
        $group->name        = $request->name;
        $group->description = $request->description;
        $group->save();

        // success message
		$request->session()->flash( 'alert-success', 'Group has been Updated successfully!' );

		// redirect back
		return redirect()->route('group.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {

        $campaign = Campaign::where('group_id', $id)->get();
        
        if(count($campaign) != 0){
            // Warning message
            session()->flash( 'alert-warning', 'Please First Delete Campaign of this Group' );
        }else{

            $group      = Group::find($id);
            $group->delete();

            $contacts    = Contact::where('group_id', $id)->get();
            foreach($contacts as $contact){

                $contact->delete();
            }

            // success message
            session()->flash( 'alert-success', 'Group has been Deleted successfully!' );
        }
        
        return redirect()->back();
    }
}
