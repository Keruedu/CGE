<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Admin\User_Create_Request;
use App\Http\Requests\Admin\User_Update_Request;
use Image;
use File;
use Auth;
use Str;

class User_Controller extends Controller
{
    protected $view_index               = 'admin.page.user.index';
    protected $view_create              = 'admin.page.user.create';
    protected $view_edit                = 'admin.page.user.edit';
    protected $route_index              = 'admin.user.index';
    protected $route_back               = 'admin.user.index';
    protected $route_create             = 'admin.user.create';
    protected $route_store              = 'admin.user.store';
    protected $route_edit             	= 'admin.user.edit';
    protected $route_update             = 'admin.user.update';
    protected $route_delete             = 'admin.user.delete';
    protected $route_update_status_ajax = 'admin.user.ajax_update_status';
    protected $dir_upload 				= 'uploads/images/';
    protected $text_create_successfully	= 'Tạo mới thành công!';
    protected $text_create_fail			= 'Tạo mới thất bại!';
    protected $text_update_successfully	= 'Cập nhật thành công!';
    protected $text_update_fail			= 'Cập nhật thất bại!';
    protected $text_delete_successfully	= 'Xóa thành công!';
    protected $text_delete_fail			= 'Xóa thất bại!';
    protected $text_no_data 			= 'Dữ liệu không tồn tại!';
    protected $text_check_password 		= 'Mật khẩu không khớp';
    protected $table                    = 'users';

    public function __construct() {
        $this->middleware('auth:admin');
    }

    public function index(Request $request) {
    	$data = \DB::table($this->table);
        if($request->get('status') !== null){
            $data = $data->where('status',$request->get('status'));
        }
        $data = $data->get();
        return view($this->view_index,[
        	'route_create'				=> $this->route_create,
        	'route_edit'				=> $this->route_edit,
        	'route_delete'				=> $this->route_delete,
            'route_index'               => $this->route_index,
        	'route_update_status_ajax'	=> $this->route_update_status_ajax,
        	'data' 						=> $data
        ]);
    }

    public function create_data() {
        return view($this->view_create, [
            'route_store' 	=> $this->route_store,
            'route_index'	=> $this->route_index,
        ]);
    }

    public function store_data(User_Create_Request $request) {
        try {
            $data = $request->all();
            $data_password = $data['password'];
            $data_re_password = $data['re-password'];
            if($data_password == $data_re_password){
            	$data['password'] = bcrypt($data_password);
            }else{
            	return redirect()->back()->with('fail', $this->text_check_password);
            }
            $rs = \App\Models\User::addData($data);
            return redirect()->back()->with('success', $this->text_create_successfully);
        } catch (Exception $ex) {
            return redirect()->back()->with('fail', $this->text_create_fail);
        }
    }

    public function edit_data($id) {
        $row = \App\Models\User::find($id);
        if (!is_null($row)) {
            return view($this->view_edit, [
            	'row' 			=> $row,
            	'route_update'	=>$this->route_update,
            	'route_index'	=> $this->route_index,
            ]);
        } else {
            return redirect()->back()->with('fail', $this->text_no_data);
        }
    }

    public function update_data(User_Update_Request $request, $id) {
    	try {
            $data = $request->all();
           	$data_password = $data['password'];
            $data_re_password = $data['re-password'];
            if($data_password == null || $data_password == ''){
            	$item_user = \App\Models\User::where('id',$id)->first();
            	$data['password'] = $item_user['password'];
            }else{
	            if($data_password == $data_re_password){
	            	$data['password'] = bcrypt($data_password);
	            }else{
	            	return redirect()->back()->with('fail', $this->text_check_password);
	            }
            }
            if($data['balance'] >= 0 && $data['balance'] != null){
                $so_du_before = \App\Models\User::where('id', $id)->first()->balance;
                $rs = \App\Models\User::updateData($id, $data);
                $so_du = \App\Models\User::where('id', $id)->first()->balance;

                $id_admin = Auth::guard('admin')->id();
                $row_admin = \App\Models\Admin::find($id_admin)->toArray();
                $text = "";
                $text .= "<code>" . "<br>";
                $text .= "-----Nạp tiền-----" . "<br>";
                $text .= "Số tiền trước giao dịch: " . number_format($so_du_before) . "<br>";
                $text .= "Số tiền thêm: " . number_format($data['balance']) . "<br>";
                $text .= "Số dư: " . number_format($so_du) . "<br>";
                $text .= "ID User: " . $id . "<br>";
                $text .= "Email nhận: " . $data['email'] . "<br>";
                $text .= "Admin thực hiện: " . $row_admin['email'] . "<br>";
                $text .= "</code>";
                log_trans($text);
            }
            if($data['balance'] < 0 && $data['balance'] != null){
                $so_du_before = \App\Models\User::where('id', $id)->first()->balance;
                $rs = \App\Models\User::updateData($id, $data);
                $so_du = \App\Models\User::where('id', $id)->first()->balance;

                $id_admin = Auth::guard('admin')->id();
                $row_admin = \App\Models\Admin::find($id_admin)->toArray();
                $text = "";
                $text .= "<code>" . "<br>";
                $text .= "-----Rút tiền-----" . "<br>";
                $text .= "Số tiền trước giao dịch: " . number_format($so_du_before) . "<br>";
                $text .= "Số tiền rút: " . number_format($data['balance']) . "<br>";
                $text .= "Số dư: " . number_format($so_du) . "<br>";
                $text .= "ID User: " . $id . "<br>";
                $text .= "Email nhận: " . $data['email'] . "<br>";
                $text .= "Admin thực hiện: " . $row_admin['email'] . "<br>";
                $text .= "</code>";
                log_trans($text);
            }
            return redirect()->back()->with('success', $this->text_update_successfully);
        } catch (Exception $ex) {
            return redirect()->back()->with('fail', $this->text_update_fail);
        }
    }

    public function delete_data($id) {
        try {
            $item = \App\Models\User::find($id);
            if (!is_null($item)) {
                $item->delete();
                return redirect()->back()->with('success', $this->text_delete_successfully);
            } else {
                return redirect()->back()->with('danger', $this->text_delete_fail);
            }
        } catch (Exception $ex) {
            return redirect()->back()->with('danger', $this->text_delete_fail);
        }
    }

    public function ajax_update_status($id) {
        try {
            $item = \App\Models\User::find($id);
            if ($item->status == 1) {
                $item->status = 0;
                $item->save();
            } else {
            	$item->status = 1;
                $item->save();
            }
            return ['status'=>'true','message'=>$this->text_update_successfully];
        } catch (Exception $ex) {
            return ['status'=>'false','message'=>$this->text_update_fail];
        }
    }
}