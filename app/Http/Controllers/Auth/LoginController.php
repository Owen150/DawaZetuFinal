<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Notifications\TwoFactorCode;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Symfony\Component\Mailer\Exception\TransportException;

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
    protected function authenticated(Request $request, $user) 
    {
        $userRole = $user->role;

        if ($userRole === 'admin') {
            $user->resetTwoFactorCode();

            if ($user->changed_password) {
                return redirect()->route('home');
            }

            return redirect()->route('change_password');
        }

        try {
            $user->generateTwoFactorCode();
            
            $user->notify(new TwoFactorCode());  
        } catch (TransportException $th) {
            return redirect('/login')->with('unsuccess', 'please try again');
        }
    }

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }
}
