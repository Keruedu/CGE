<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Admin\Cat_Post_Create_Request;
use App\Http\Requests\Admin\Cat_Post_Update_Request;
use App\Http\Controllers\Admin\HomeController;
use \App\Models\Cat_Post;
use DB;
use Image;
use File;
use Auth;
use Str;

class Cat_Post_Controller extends Controller
{
    protected $view_index               = 'admin.page.cat-post.index';
    protected $view_create              = 'admin.page.cat-post.create';
    protected $view_edit                = 'admin.page.cat-post.edit';
    protected $route_index              = 'admin.cat-post.index';
    protected $route_back               = 'admin.cat-post.index';
    protected $route_create             = 'admin.cat-post.create';
    protected $route_store              = 'admin.cat-post.store';
    protected $route_edit             	= 'admin.cat-post.edit';
    protected $route_update             = 'admin.cat-post.update';
    protected $route_delete             = 'admin.cat-post.delete';
    protected $route_update_status_ajax = 'admin.cat-post.ajax_update_status';
    protected $route_update_sort_ajax   = 'admin.cat-post.ajax_update_sort';
    protected $dir_upload 				= 'uploads/images/';
    protected $text_create_successfully	= 'Tạo mới thành công!';
    protected $text_create_fail			= 'Tạo mới thất bại!';
    protected $text_update_successfully	= 'Cập nhật thành công!';
    protected $text_update_fail			= 'Cập nhật thất bại!';
    protected $text_delete_successfully	= 'Xóa thành công!';
    protected $text_delete_fail			= 'Xóa thất bại!';
    protected $text_delete_fail_has_sub = 'Không thể xóa khi còn danh mục con!';
    protected $text_delete_fail_has_item_of_cat = 'Không thể xóa khi còn bài viết!';
    protected $text_no_data 			= 'Dữ liệu không tồn tại!';
    protected $table                    = 'cat_post';

    public function __construct() {
        $this->middleware('auth:admin');
    }

    public function list(){
        $data_menu = DB::table($this->table)->where('parent',0)->orderBy('sort','asc')->get();
        $table_html = "";
        foreach ($data_menu as $item) {
            $check = "";
            if($item->status == 1){
                $check = "checked='checked'";
            }

            $table_html .= "<tr>";
            $table_html .= '<td><input style="width:50px;" type="number" value="' . $item->sort . '" class="input-sort" data-id="' . $item->id . '" data-url="'.route($this->route_update_sort_ajax,['id'=>$item->id]).'"></td>';
            $table_html .= "<td>" . $item->title . "</td>";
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
            $data_sub_menu = DB::table($this->table)->where('parent', $item->id)->orderBy('sort','asc')->get();
            if(!empty($data_sub_menu)){
                foreach ($data_sub_menu as $item_sub) {
                    $check = "";
                    if($item_sub->status == 1){
                        $check = "checked='checked'";
                    }
                    $table_html .= "<tr>";
                    $table_html .= '<td><input style="width:50px;" type="number" value="' . $item_sub->sort . '" class="input-sort" data-id="' . $item_sub->id . '" data-url="'.route($this->route_update_sort_ajax,['id'=>$item_sub->id]).'"></td>';
                    $table_html .= "<td>|---" . $item_sub->title . "</td>";
                    $table_html .= '
                                <td style="text-align: center;">
                                    <div class="checkbox checkbox-format">
                                        <label style="margin:0">
                                            <input type="checkbox" class="click-status click-status-'.$item_sub->id.'" data-url="'.route($this->route_update_status_ajax,['id'=>$item_sub->id]).'" '.$check.'>
                                        </label>
                                    </div>
                                </td>';
                    $table_html .= "<td class='text-center'>";
                    $table_html .= "<a href=\"" . route($this->route_edit,['id'=>$item_sub->id]). "\" class=\"btn btn-simple btn-info btn-icon\"><i class=\"fa fa-pencil-square-o\" aria-hidden=\"true\"></i></a>";
                    $table_html .= "<a data-href=\"" . route($this->route_delete,['id'=>$item_sub->id]) . "\" class=\"click-delete btn btn-simple btn-danger btn-icon\"><i class=\"fa fa-trash\" aria-hidden=\"true\"></i></a>";
                    $table_html .= "</td>";
                    $table_html .= "</tr>";
                }
            }
        }
        return view($this->view_index,[
            'table_html'=>$table_html,
            'route_create' => $this->route_create
        ]);
    }
    public function create(){
        $get_sort_max = DB::table($this->table)->select('sort')->max('sort');
        $get_data = DB::table($this->table)->where('parent',0)->get();
        return view($this->view_create,[
            'route_store' => $this->route_store,
            'route_index' => $this->route_index,
            'get_sort_max'=>$get_sort_max, 
            'get_data'=>$get_data,
        ]);
    }
    public function store(Cat_Post_Create_Request $request){
        $data = $request->all();
        // Check unique
        $check_unique = HomeController::check_unique($data['title'],$data['slug']);
        if($check_unique[0] == false){
            return redirect()->route($this->route_index)->with('fail',$check_unique[1]);
        }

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
            $data['photo'] = 'style/admin/img/image_placeholder.jpg';
        }
        $rs = \App\Models\Cat_Post::addData($data);
        return redirect()->route($this->route_index)->with('success',$this->text_create_successfully);
    }
    public function edit($id){
        $get_detail = Cat_Post::findOrFail($id);
        $get_data = Cat_Post::where('parent',0)->where('id','<>',$id)->get();
        $count_child = Cat_Post::where('parent', $id)->count();
        return view($this->view_edit,[
            'route_update'=>$this->route_update,
            'route_index' =>$this->route_index,
            'get_detail'=>$get_detail,
            'get_data'=>$get_data,
            'count_child'=>$count_child,
            ]
        );
    }
    public function update(Cat_Post_Update_Request $request, $id){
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
            $rs = \App\Models\Cat_Post::updateData($id, $data);
        return redirect()->back()->with('success',$this->text_update_successfully);
    }
    public function delete($id){
        $get_item = Cat_Post::findOrFail($id);
        $get_child = Cat_Post::where("parent",$id)->count();
        if($get_child == 0){
            $get_item->delete();
            return redirect()->route($this->route_index)->with("success",$this->text_delete_successfully);
        }else{
            return redirect()->route($this->route_index)->with("fail",$this->text_delete_fail_has_sub);
        }
    }
    public function ajax_update_status($id) {
        try {
            $item = \App\Models\Cat_Post::find($id);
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
            $item = \App\Models\Cat_Post::find($id);
            $item->sort = $request->get('sort');
            $item->save();
            return ['status'=>'true','message'=>$this->text_update_successfully];
        } catch (Exception $ex) {
            return ['status'=>'false','message'=>$this->text_update_fail];
        }
    }
}
