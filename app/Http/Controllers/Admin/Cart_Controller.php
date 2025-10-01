<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Admin\Cat_Post_Create_Request;
use App\Http\Requests\Admin\Cat_Post_Update_Request;
use App\Http\Controllers\Admin\HomeController;
use \App\Models\Bill_Details;
use \App\Models\Bills;
use DB;
use Auth;

class Cart_Controller extends Controller
{
    protected $view_index               = 'admin.page.cart-product.index';
    protected $view_create              = 'admin.page.cart-product.create';
    protected $view_edit                = 'admin.page.cart-product.edit';
    protected $route_index              = 'admin.cart-product.index';
    protected $route_back               = 'admin.cart-product.index';
    protected $route_create             = 'admin.cart-product.create';
    protected $route_store              = 'admin.cart-product.store';
    protected $route_edit             	= 'admin.cart-product.edit';
    protected $route_update             = 'admin.cart-product.update';
    protected $route_delete             = 'admin.cart-product.delete';
    protected $route_update_status_ajax = 'admin.cart-product.ajax_update_status';
    protected $route_update_sort_ajax   = 'admin.cart-product.ajax_update_sort';
    protected $text_create_successfully	= 'Tạo mới thành công!';
    protected $text_create_fail			= 'Tạo mới thất bại!';
    protected $text_update_successfully	= 'Cập nhật thành công!';
    protected $text_update_fail			= 'Cập nhật thất bại!';
    protected $text_delete_successfully	= 'Xóa thành công!';
    protected $text_delete_fail			= 'Xóa thất bại!';
    protected $text_delete_fail_has_sub = 'Không thể xóa khi còn danh mục con!';
    protected $text_no_data 			= 'Dữ liệu không tồn tại!';
    protected $table                    = 'cat_post';

    public function __construct() {
        $this->middleware('auth:admin');
    }
    public function index(Request $request){
    	$data_bill = Bills::where('id','>','0');
    	if($request->get('status') !== null){
            $data_bill = $data_bill->where('status', $request->get('status'));
        }
        if($request->get('from') !== null && $request->get('to') != null){
        	$from = $request->get('from') . ' 00:00:00';
        	$from = str_replace('/','-', $from);
        	$to = $request->get('to') . ' 23:59:59';
        	$to = str_replace('/','-', $to);
        	$data_bill = $data_bill->where('date_order','>=', $from)->where('date_order','<=', $to);
        }
        $data_bill = $data_bill->orderBy('date_order','desc')->get()->toArray();
    	return view('admin.page.cart-product.index',[
    		'data_bill' 	=> $data_bill,
    		'route_create' 	=> $this->route_create,
    		'route_index' 	=> $this->route_index,
    		'route_delete' 	=> $this->route_delete,
    		'route_edit' 	=> $this->route_edit,
    	]);
    }
    public function edit_data($id) {
        $row = Bills::find($id);
        $code = $row->code;
        $bill_details = Bill_Details::where('code_bill', $code)->get()->toArray();
        if (!is_null($row)) {
            return view($this->view_edit, [
            	'row' 					=> $row,
            	'bill_details' 			=> $bill_details,
            	'route_update'			=> $this->route_update,
            	'route_index'			=> $this->route_index,
            ]);
        } else {
            return redirect()->back()->with('fail', $this->text_no_data);
        }
    }
    public function update_data(Request $request, $id) {
    	try {
            $data = $request->all();
            $rs = Bills::updateData($id, $data);
            return redirect()->back()->with('success', $this->text_update_successfully);
        } catch (Exception $ex) {
            return redirect()->back()->with('fail', $this->text_update_fail);
        }
    }
    public function delete_data($id) {
        try {
            $item = Bills::find($id);
            if (!is_null($item)) {
                $item->delete();
                Bill_Details::where('code_bill', $item->code)->delete();
                return redirect()->back()->with('success', $this->text_delete_successfully);
            } else {
                return redirect()->back()->with('danger', $this->text_delete_fail);
            }
        } catch (Exception $ex) {
            return redirect()->back()->with('danger', $this->text_delete_fail);
        }
    }
}
