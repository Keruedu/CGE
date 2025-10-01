<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\User\ChangePassword;
use Auth;
use Hash;

class HomeController extends Controller
{
   	public function __construct() {
         $this->middleware('auth');
    }
    public function logout() {
        if (Auth::check()) {
            Auth::guard('web')->logout();
        }
        return redirect()->route('web.home');
        return redirect()->route('web.login');
    }
    public function change_info() {
    	$user = Auth::user();
        return view('auth.page.user.change-info',['user'=>$user]);
    }
    public function post_change_info(Request $request) {
        $data = $request->all();
        if(!$data['name']){
        	return redirect()->back()->with('fail','Bạn chưa nhập họ tên');
        }
        if(!$data['email']){
            return redirect()->back()->with('fail','Bạn chưa nhập email');
        }
        $row = \App\User::find(Auth::user()->id);
        $row->name = $data['name'];
        $row->email = $data['email'];
        $row->phone = $data['phone'];
        $row->acc_vcb = $data['acc_vcb'];
        $row->acc_momo = $data['acc_momo'];
        $row->save();
        return redirect()->back()->with('success','Cập nhật thông tin thành công');
    }
    public function change_password() {
        return view('auth.page.user.change-password');
    }
    public function post_change_password(ChangePassword $request) {
        $data = $request->all();
        $user_password = Auth::user()->password;
        $input_password = $data['old_password'];
        if (!Hash::check($input_password, $user_password)){
        	return redirect()->back()->with('fail','Mật khẩu cũ không khớp');
        }
        $row = \App\User::find(Auth::user()->id);
        $row->password = Hash::make($data['old_password']);
        $row->save();
        return redirect()->back()->with('success','Cập nhật mật khẩu thành công');
    }
}
