<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\SendsPasswordResetEmails;
use Auth;
use Illuminate\Http\Request;
use Str;
use App\Mail\ResetPassUser;
use Mail;

class ForgotPasswordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Password Reset Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling password reset emails and
    | includes a trait which assists in sending these notifications from
    | your application to your users. Feel free to explore this trait.
    |
    */

    use SendsPasswordResetEmails;
    public function forgot_password(){
        return view('auth.page.forgot-password');
    }
    public function post_forgot_password(Request $request){
        $email = $request->get('email');
        $check_mail = \App\User::where('email', $email)->first();
        if(empty($check_mail)){
            return redirect()->back()->with('fail', 'Email không tồn tại');
        }
        $token = time() . Str::random(100);
        // *****
        // Code Send Email Here
        $link = route('web.new_password',['token'=>$token]);
        Mail::to($email)->send(new ResetPassUser($link));
        // *****
        $item_user = \App\User::where('email', $email)->first();
        $item_user->token_reset_pass = $token;
        $item_user->created_at_token_reset_pass = date('Y-m-d H:i:s');
        $item_user->save();
        return redirect()->back()->with('success', 'Vui lòng kiểm tra Email để khôi phục mật khẩu của bạn.');
    }
}
