<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Admin\GiatriThuoctinh_Create_Request;
use App\Http\Requests\Admin\GiatriThuoctinh_Update_Request;
use App\Http\Controllers\Admin\HomeController;
use Image;
use File;
use Auth;
use Str;

class GiatriThuoctinhController extends Controller
{
    protected $view_index               = 'admin.page.giatri-thuoctinh.index';
    protected $view_create              = 'admin.page.giatri-thuoctinh.create';
    protected $view_edit                = 'admin.page.giatri-thuoctinh.edit';
    protected $route_index              = 'admin.giatri-thuoctinh.index';
    protected $route_back               = 'admin.giatri-thuoctinh.index';
    protected $route_create             = 'admin.giatri-thuoctinh.create';
    protected $route_store              = 'admin.giatri-thuoctinh.store';
    protected $route_edit             	= 'admin.giatri-thuoctinh.edit';
    protected $route_update             = 'admin.giatri-thuoctinh.update';
    protected $route_delete             = 'admin.giatri-thuoctinh.delete';
    protected $route_update_status_ajax = 'admin.giatri-thuoctinh.ajax_update_status';
    protected $route_update_sort_ajax   = 'admin.giatri-thuoctinh.ajax_update_sort';
    protected $dir_upload 				= 'uploads/images/';
    protected $text_create_successfully	= 'Tạo mới thành công!';
    protected $text_create_fail			= 'Tạo mới thất bại!';
    protected $text_update_successfully	= 'Cập nhật thành công!';
    protected $text_update_fail			= 'Cập nhật thất bại!';
    protected $text_delete_successfully	= 'Xóa thành công!';
    protected $text_delete_fail			= 'Xóa thất bại!';
    protected $text_no_data 			= 'Dữ liệu không tồn tại!';
    protected $table                    = 'sanpham_giatri_thuoctinh';

    public function __construct() {
        $this->middleware('auth:admin');
    }

    public function index(Request $request) {
        $data = \App\Models\GiatriThuoctinh::where('id','>',0);
        if($request->get('status') !== null){
            $data = $data->where('status', $request->get('status'));
        }
        $data = $data->orderBy('sort','asc')->get();
        $table_html = "";
        if(!empty($data)){
            foreach ($data as $item) {
                $check = "";
                if($item->status == 1){
                    $check = "checked='checked'";
                }

                $table_html .= "<tr>";
                $table_html .= '<td><input style="width:50px;" type="number" value="' . $item->sort . '" class="input-sort" data-id="' . $item->id . '" data-url="'.route($this->route_update_sort_ajax,['id'=>$item->id]).'"></td>';
                $table_html .= "<td>" . $item->code . "</td>";
                $table_html .= "<td>" . $item->name . "</td>";
                $table_html .= '
                                <td style="text-align: center;">
                                    <div class="checkbox checkbox-format">
                                        <label style="margin:0">
                                            <input type="checkbox" class="click-status click-status-'.$item->id.'" data-url="'.route($this->route_update_status_ajax,['id'=>$item->id]).'" '.$check.'>
                                        </label>
                                    </div>
                                </td>';
                $table_html .= "<td class='text-center'>";
                $table_html .= "<a href=\"" . route($this->route_edit,['id'=>$item->id]). "\" class=\"btn btn-simple btn-info btn-icon\"><i class=\"fa fa-pencil-square-o\" aria-hidden=\"true\"></i></a>";
                $table_html .= "<a data-href=\"" . route($this->route_delete,['id'=>$item->id]) . "\" class=\"click-delete btn btn-simple btn-danger btn-icon\"><i class=\"fa fa-trash\" aria-hidden=\"true\"></i></a>";
                $table_html .= "</td>";
                $table_html .= "</tr>";
            }
        }
        return view($this->view_index,[
            'route_index'               => $this->route_index,
            'route_create'              => $this->route_create,
            'route_edit'                => $this->route_edit,
            'route_delete'              => $this->route_delete,
            'route_update_sort_ajax'    =>$this->route_update_sort_ajax,
            'route_update_status_ajax'  => $this->route_update_status_ajax,
            'data'                      => $data,
            'table_html'                => $table_html
        ]);
    }

    public function create_data() {
        $get_sort_max = \App\Models\GiatriThuoctinh::max('sort');
        return view($this->view_create, [
            'get_sort_max'  => $get_sort_max,
            'route_store'   => $this->route_store,
            'route_index'   => $this->route_index
        ]);
    }

    public function store_data(GiatriThuoctinh_Create_Request $request) {
        try {
            $data = $request->all();
            $rs = \App\Models\GiatriThuoctinh::addData($data);
            return redirect()->route($this->route_create)->with('success', $this->text_create_successfully);
        } catch (Exception $ex) {
            return redirect()->back()->with('fail', $this->text_create_fail);
        }
    }

    public function edit_data($id) {
        $row = \App\Models\GiatriThuoctinh::find($id);
        if (!is_null($row)) {
            return view($this->view_edit, [
                'row'                   => $row,
                'route_update'          => $this->route_update,
                'route_index'           => $this->route_index
            ]);
        } else {
            return redirect()->back()->with('fail', $this->text_no_data);
        }
    }

    public function update_data(GiatriThuoctinh_Update_Request $request, $id) {
        try {
            $data = $request->all();
            $data['id'] = $id;
            $rs = \App\Models\GiatriThuoctinh::updateData($id, $data);
            return redirect()->back()->with('success', $this->text_update_successfully);
        } catch (Exception $ex) {
            return redirect()->back()->with('fail', $this->text_update_fail);
        }
    }

    public function delete_data($id) {
        try {
            $item = \App\Models\GiatriThuoctinh::find($id);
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
            $item = \App\Models\GiatriThuoctinh::find($id);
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
    public function ajax_update_sort(Request $request, $id) {
        try {
            $item = \App\Models\GiatriThuoctinh::find($id);
            $item->sort = $request->get('sort');
            $item->save();
            return ['status'=>'true','message'=>$this->text_update_successfully];
        } catch (Exception $ex) {
            return ['status'=>'false','message'=>$this->text_update_fail];
        }
    }
}