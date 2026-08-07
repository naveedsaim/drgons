<?php

namespace App\Http\Controllers;

use App\Contact;
use App\Schedule;
use App\Template;
use App\Log;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
        // $this->middleware('admin');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $total = (Object)array(
            'contact'       => Contact::where('user_id', auth()->id())->count(),
            'group'         => Schedule::where('user_id', auth()->id())->count(),
            'campaigns'     => Schedule::where('user_id', auth()->id())->where('status', 'pending')->count(),
            'templates'     => Template::where('user_id', auth()->id())->count(),
        );
        
        return view('user.dashboard.index', compact('total') );
    }
	
	public function logs()
    {   
		$logs = Log::where('user_id', auth()->id())->get();
		$counter = 0;
        return view('user.log.index', compact('logs', 'counter') );
    }
}
