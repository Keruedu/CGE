<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\ResetsPasswords;
use Auth;
use Illuminate\Http\Request;

class ResetPasswordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Password Reset Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling password reset requests
    | and uses a simple trait to include this behavior. You're free to
    | explore this trait and override any methods you wish to tweak.
    |
    */

    use ResetsPasswords;

    /**
     * Where to redirect users after resetting their password.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;
    public function new_password($token){
        $row_user = \App\User::where('token_reset_pass', $token)->first();
        if(empty($row_user)){
            abort(404);
        }
        $created_at = $row_user->created_at_token_reset_pass;
        if(time() - strtotime($created_at) >= 86400){
            return redirect()->route('web.forgot_password')->with('fail', 'Yêu cầu đổi mật khẩu hết hạn. Vui lòng nhập Email để tiến hành đổi mật khẩu.');
        }
        return view('auth.page.new-password',['token'=>$token]);
    }
    public function post_new_password(Request $request, $token){
        $rule = array(
            'password' => 'required|min:8',
            'confirm-password' => 'same:password',
        );
        $messages = array( 
            'password.required' => 'Bạn chưa nhập mật khẩu',
            'password.min' => 'Mật khẩu mới ít nhất 8 ký tự',
            'confirm-password.same' => 'Mật khẩu không khớp',
        );
        $request->validate($rule, $messages);
        // Proccess
        $data = $request->only('password');
        $new_password = \Hash::make($data['password']);
        $item_user = \App\User::where('token_reset_pass', $token)->first();
        $item_user->password = $new_password;
        $item_user->token_reset_pass = NULL;
        $item_user->created_at_token_reset_pass = NULL;
        $item_user->save();
        return redirect()->route('web.login')->with('success', 'Thay đổi mật khẩu thành công');
    }
}
