<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Auth;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    // protected $redirectTo = '/home';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function redirectTo()
    {

        if(Auth::user()->isAdmin()){
            return route('admin.home');
        }
        if (Auth::user()->isUser()){
            return route('user.home');
        }
        
        Auth::logout();
        return redirect('login');
        
    }

        /**
     * The user has logged out of the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return mixed
     */
    protected function loggedOut(Request $request)
    {
        if ( \Cookie::get('Impersonate') ) {

            \Auth::loginUsingId(\Cookie::get('Impersonate'));
            
            \Cookie::queue(
                \Cookie::forget('Impersonate')
            );

            return redirect()->route('admin.home');
        }

        return redirect()->route('login');
    }

}
