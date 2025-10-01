<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Admin\Variant_Color_Create_Request;
use App\Http\Requests\Admin\Variant_Color_Update_Request;
use \App\Models\Variant_Color;

class Variant_Color_Controller extends Controller
{
    protected $view_index               = 'admin.page.variant-color.index';
    protected $view_create              = 'admin.page.variant-color.create';
    protected $view_edit                = 'admin.page.variant-color.edit';
    protected $route_index              = 'admin.variant-color.index';
    protected $route_back               = 'admin.variant-color.index';
    protected $route_create             = 'admin.variant-color.create';
    protected $route_store              = 'admin.variant-color.store';
    protected $route_edit             	= 'admin.variant-color.edit';
    protected $route_update             = 'admin.variant-color.update';
    protected $route_delete             = 'admin.variant-color.delete';
    protected $route_update_status_ajax = 'admin.variant-color.ajax_update_status';
    protected $text_create_successfully	= 'Tạo mới thành công!';
    protected $text_create_fail			= 'Tạo mới thất bại!';
    protected $text_update_successfully	= 'Cập nhật thành công!';
    protected $text_update_fail			= 'Cập nhật thất bại!';
    protected $text_delete_successfully	= 'Xóa thành công!';
    protected $text_delete_fail			= 'Xóa thất bại!';
    protected $text_no_data 			= 'Dữ liệu không tồn tại!';
    protected $table                    = 'variant_color';

    public function __construct() {
        $this->middleware('auth:admin');
    }

    public function index(Request $request) {
        $data = \DB::table($this->table);
        if($request->get('status') !== null){
            $data = $data->where('status', $request->get('status'));
        }
        $data = $data->orderBy('id','desc')->get()->toArray();
        return view($this->view_index,[
            'route_index'               => $this->route_index,
        	'route_create'				=> $this->route_create,
        	'route_edit'				=> $this->route_edit,
        	'route_delete'				=> $this->route_delete,
        	'route_update_status_ajax'	=> $this->route_update_status_ajax,
            'data'                      => $data,
        ]);
    }

    public function create_data() {
        $max_sort = \App\Models\Variant_Color::max('sort');
        return view($this->view_create, [
            'max_sort' 		=> $max_sort + 1,
            'route_store' 	=> $this->route_store,
            'route_index'	=> $this->route_index
        ]);
    }

    public function store_data(Variant_Color_Create_Request $request) {
        try {
            $data = $request->all();
            $rs = \App\Models\Variant_Color::addData($data);
            return redirect()->back()->with('success', $this->text_create_successfully);
        } catch (Exception $ex) {
            return redirect()->back()->with('fail', $this->text_create_fail);
        }
    }

    public function edit_data($id) {
        $row = Variant_Color::find($id);
        if (!is_null($row)) {
            return view($this->view_edit, [
            	'row' 					=> $row,
            	'route_update'			=> $this->route_update,
            	'route_index'			=> $this->route_index
            ]);
        } else {
            return redirect()->back()->with('fail', $this->text_no_data);
        }
    }

    public function update_data(Variant_Color_Update_Request $request, $id) {
    	try {
            $data = $request->all();
            $rs = Variant_Color::updateData($id, $data);
            return redirect()->back()->with('success', $this->text_update_successfully);
        } catch (Exception $ex) {
            return redirect()->back()->with('fail', $this->text_update_fail);
        }
    }

    public function delete_data($id) {
        try {
            $item = Variant_Color::find($id);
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
            $item = Variant_Color::find($id);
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
