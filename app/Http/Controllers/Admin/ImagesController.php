<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Admin\Images_Create_Request;
use App\Http\Requests\Admin\Images_Update_Request;
use App\Http\Controllers\Admin\HomeController;
use \App\Models\Images;
use Image;
use File;
use Auth;
use Str;

class ImagesController extends Controller
{
    protected $view_index               = 'admin.page.images.index';
    protected $view_create              = 'admin.page.images.create';
    protected $view_edit                = 'admin.page.images.edit';
    protected $route_index              = 'admin.images.index';
    protected $route_back               = 'admin.images.index';
    protected $route_create             = 'admin.images.create';
    protected $route_store              = 'admin.images.store';
    protected $route_edit               = 'admin.images.edit';
    protected $route_update             = 'admin.images.update';
    protected $route_delete             = 'admin.images.delete';
    protected $route_update_status_ajax = 'admin.images.ajax_update_status';
    protected $route_update_sort_ajax   = 'admin.images.ajax_update_sort';
    protected $dir_upload               = 'uploads/images/banner/';
    protected $text_create_successfully = 'Tạo mới thành công!';
    protected $text_create_fail         = 'Tạo mới thất bại!';
    protected $text_update_successfully = 'Cập nhật thành công!';
    protected $text_update_fail         = 'Cập nhật thất bại!';
    protected $text_delete_successfully = 'Xóa thành công!';
    protected $text_delete_fail         = 'Xóa thất bại!';
    protected $text_no_data             = 'Dữ liệu không tồn tại!';
    protected $table                    = 'images';

    public function __construct() {
        $this->middleware('auth:admin');
    }

    public function index(Request $request) {
        $data = \App\Models\Images::where('id','>',0);
        if($request->get('status') !== null){
            $data = $data->where('status', $request->get('status'));
        }
        $data = $data->orderBy('sort','asc')->get()->toArray();
        return view($this->view_index,[
            'route_index'               => $this->route_index,
            'route_create'              => $this->route_create,
            'route_edit'                => $this->route_edit,
            'route_delete'              => $this->route_delete,
            'route_update_sort_ajax'    =>$this->route_update_sort_ajax,
            'route_update_status_ajax'  => $this->route_update_status_ajax,
            'data'                      => $data,
        ]);
    }

    public function create_data() {
        $max_sort = \App\Models\Images::max('sort');
        return view($this->view_create, [
            'max_sort'      => $max_sort + 1,
            'route_store'   => $this->route_store,
            'route_index'   => $this->route_index
        ]);
    }

    public function store_data(Images_Create_Request $request) {
        try {
            $data = $request->all();
            if ($request->hasFile('photo')) {
                $file = $request->file('photo');
                $name_random = time() . Str::random(12);;
                $filename = $name_random . '.' . $file->getClientOriginalExtension();
                $path = $this->dir_upload . $filename;
                if (!File::exists($this->dir_upload)) {
                    File::makeDirectory($this->dir_upload, $mode = 0777, true, true);
                }
                Image::make($file)->save($path);
                $data['photo'] = $path;
            }else{
                $data['photo'] = null;
            }
            
            $rs = \App\Models\Images::addData($data);
            return redirect()->back()->with('success', $this->text_create_successfully);
        } catch (Exception $ex) {
            return redirect()->back()->with('fail', $this->text_create_fail);
        }
    }

    public function edit_data($id) {
        $row = Images::find($id);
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

    public function update_data(Images_Update_Request $request, $id) {
        try {
            $data = $request->all();
            if ($request->hasFile('photo')) {
                $file = $request->file('photo');
                $name_random = time() . Str::random(12);;
                $filename = $name_random . '.' . $file->getClientOriginalExtension();
                $path = $this->dir_upload . $filename;
                if (!File::exists($this->dir_upload)) {
                    File::makeDirectory($this->dir_upload, $mode = 0777, true, true);
                }
                Image::make($file)->save($path);
                $data['photo'] = $path;
            }else{
                $data['photo'] = $data['old_photo'];
            }
            $rs = Images::updateData($id, $data);
            return redirect()->back()->with('success', $this->text_update_successfully);
        } catch (Exception $ex) {
            return redirect()->back()->with('fail', $this->text_update_fail);
        }
    }

    public function delete_data($id) {
        try {
            $item = Images::find($id);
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
            $item = Images::find($id);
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
            $item = \App\Models\Images::find($id);
            $item->sort = $request->get('sort');
            $item->save();
            return ['status'=>'true','message'=>$this->text_update_successfully];
        } catch (Exception $ex) {
            return ['status'=>'false','message'=>$this->text_update_fail];
        }
    }
}