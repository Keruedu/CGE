<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Admin\Admin_Create_Request;
use App\Http\Requests\Admin\Admin_Update_Request;
use Image;
use File;
use Auth;
use Str;

class Admin_Controller extends Controller
{
	protected $view_index               = 'admin.page.admin.index';
    protected $view_create              = 'admin.page.admin.create';
    protected $view_edit                = 'admin.page.admin.edit';
    protected $route_index              = 'admin.index';
    protected $route_back               = 'admin.index';
    protected $route_create             = 'admin.create';
    protected $route_store              = 'admin.store';
    protected $route_edit             	= 'admin.edit';
    protected $route_update             = 'admin.update';
    protected $route_delete             = 'admin.delete';
    protected $route_update_status_ajax = 'admin.ajax_update_status';
    protected $dir_upload 				= 'uploads/images/';
    protected $text_create_successfully	= 'Tạo mới thành công!';
    protected $text_create_fail			= 'Tạo mới thất bại!';
    protected $text_update_successfully	= 'Cập nhật thành công!';
    protected $text_update_fail			= 'Cập nhật thất bại!';
    protected $text_delete_successfully	= 'Xóa thành công!';
    protected $text_delete_fail			= 'Xóa thất bại!';
    protected $text_no_data 			= 'Dữ liệu không tồn tại!';
    protected $text_check_password      = 'Mật khẩu không khớp';
    protected $table             		= 'admins';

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
            'route_delete'              => $this->route_delete,
        	'route_index'				=> $this->route_index,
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

    public function store_data(Admin_Create_Request $request) {
        try {
            $data = $request->all();
            $data_password = $data['password'];
            $data_re_password = $data['re-password'];
            if($data_password == $data_re_password){
            	$data['password'] = bcrypt($data_password);
            }else{
            	return redirect()->back()->with('fail', $this->text_check_password);
            }
            $rs = \App\Models\Admin::addData($data);
            return redirect()->back()->with('success', $this->text_create_successfully);
        } catch (Exception $ex) {
            return redirect()->back()->with('fail', $this->text_create_fail);
        }
    }

    public function edit_data($id) {
        $row = \App\Models\Admin::find($id);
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

    public function update_data(Admin_Update_Request $request, $id) {
    	try {
            $data = $request->all();
           	$data_password = $data['password'];
            $data_re_password = $data['re-password'];
            if($data_password == null || $data_password == ''){
            	$item_user = \App\Models\Admin::where('id',$id)->first();
            	$data['password'] = $item_user['password'];
            }else{
	            if($data_password == $data_re_password){
	            	$data['password'] = bcrypt($data_password);
	            }else{
	            	return redirect()->back()->with('fail', $this->text_check_password);
	            }
            }
            $rs = \App\Models\Admin::updateData($id, $data);
            return redirect()->back()->with('success', $this->text_update_successfully);
        } catch (Exception $ex) {
            return redirect()->back()->with('fail', $this->text_update_fail);
        }
    }

    public function delete_data($id) {
        try {
            $item = \App\Models\Admin::find($id);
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
            $item = \App\Models\Admin::find($id);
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
    public function postLogout() {
        Auth::guard('admin')->logout();
        return redirect()->route('admin.getLogin');
    }
    public function log_trans(){
        $data = \DB::table('log_trans')->orderBy('id', 'desc')->paginate(50);
        return view('admin.page.log-trans',['data'=>$data]);
    }
}
