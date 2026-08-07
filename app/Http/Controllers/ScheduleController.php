<?php

namespace App\Http\Controllers;

use App\Contact;
use App\Schedule;
use App\ScheduleMeta;
use App\Template;
use App\User;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $schedules  = Schedule::where('user_id', auth()->id())->paginate(25);
        $counter = 0;
        return view( 'user.schedule.index', compact('schedules', 'counter') );
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $user       = User::find(auth()->id());
        $users      = Contact::where('user_id', auth()->id())->get();
        $templates  = Template::where('user_id', auth()->id())->get();
        
        return view('user.schedule.create', compact( 'templates', 'user', 'users'));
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
            
			'signal_number' => 'required',
			'patient_id'    => 'required',
            'schedule_at'   => 'required',
			'message_body'  => 'required',
            
        ] );

        $schedule               = new Schedule();
        $schedule->user_id      = auth()->id();
        $schedule->from_number  = $request->signal_number;
        $schedule->contact_id   = $request->patient_id;
        $schedule->scheduled_at = $request->schedule_at;
        $schedule->message_body = $request->message_body;
        $schedule->status       = "pending";
        $schedule->save();

        // success message
		$request->session()->flash( 'alert-success', 'Scheduled has been Created successfully!' );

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
        
        $schedule      = ScheduleMeta::where('schedule_id', $id)->first();
        
        return view('user.schedule.show', compact('schedule'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $schedule   = Schedule::find($id);
        $auth       = User::find(auth()->id());
        $users      = Contact::where('user_id', auth()->id())->get();
        $templates  = Template::where('user_id', auth()->id())->get();
        
        return view('user.schedule.edit', compact( 'templates', 'auth', 'users', 'schedule'));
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
            
			'signal_number' => 'required',
			'patient_id'    => 'required',
            'schedule_at'   => 'required',
			'message_body'  => 'required',
            
        ] );

        $schedule               = Schedule::find($id);
        $schedule->user_id      = auth()->id();
        $schedule->from_number  = $request->signal_number;
        $schedule->contact_id   = $request->patient_id;
        $schedule->scheduled_at = $request->schedule_at;
        $schedule->message_body = $request->message_body;
        $schedule->status       = "pending";
        $schedule->save();


        // success message
		$request->session()->flash( 'alert-success', 'Schedule has been Updated successfully!' );

		// redirect back
		return redirect()->route('schedule.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {

        $schedule = Schedule::find($id);
        $schedule->delete();
        // success message
        session()->flash( 'alert-success', 'Schedule has been Deleted successfully!' );
        
        return redirect()->back();
    }
}
