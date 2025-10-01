<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Validator;
use Auth;

class AuthController extends Controller
{
	public function getLogin(){
        if(Auth::guard('admin')->check()){
            return redirect()->intended(route('admin.dashboard'));
        }
    	return view('admin.auth.login');
    }
    public function postLogin(Request $request){
    	if (Auth::guard('admin')->attempt(['email' => $request->get('email'), 'password' => $request->get('password')], $request->get('remember'))) {
    		return redirect()->intended(route('admin.dashboard'));
    	}
    	return redirect()->back()->with('fail','Email hoặc mật khẩu không đúng');
    }
}
