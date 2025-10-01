<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use App\Http\Requests\Auth\Login;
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
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function login() {
        if(Auth::check()){
            return redirect()->route('web.home');
        }
        return view('auth.page.login');
    }
    public function login_post(Request $request) {
        $data = $request->only('email', 'password');
        // Check status
        $email = $request->get('email');
        $check_mail = \App\User::where('email', $email)->first();
        if(empty($check_mail)){
            return redirect()->back()->with('fail', 'Email hoặc mật khẩu không đúng');
        }
        if($check_mail['status'] == 0){
            return redirect()->back()->with('fail', 'Tài khoản bị khóa');
        }
        // Login
        if (Auth::guard('web')->attempt(['email' => $data['email'], 'password' => $data['password']])) {
            $user = Auth::user();
            $user->last_login = date('Y-m-d H:i:s');
            $user->save();
            if($request->has('link-back')){
                return redirect($request->get('link-back'));
            }
            return redirect()->route('web.home');
        } else {
            return redirect()->back()->with('fail','Email hoặc mật khẩu không đúng');
        }
    }
}
