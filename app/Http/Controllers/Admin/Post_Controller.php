<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Admin\Post_Create_Request;
use App\Http\Requests\Admin\Post_Update_Request;
use App\Http\Controllers\Admin\HomeController;
use Image;
use File;
use Auth;
use Str;

class Post_Controller extends Controller
{
    protected $view_index               = 'admin.page.post.index';
    protected $view_create              = 'admin.page.post.create';
    protected $view_edit                = 'admin.page.post.edit';
    protected $route_index              = 'admin.post.index';
    protected $route_back               = 'admin.post.index';
    protected $route_create             = 'admin.post.create';
    protected $route_store              = 'admin.post.store';
    protected $route_edit             	= 'admin.post.edit';
    protected $route_update             = 'admin.post.update';
    protected $route_delete             = 'admin.post.delete';
    protected $route_update_status_ajax = 'admin.post.ajax_update_status';
    protected $dir_upload 				= 'uploads/images/';
    protected $text_create_successfully	= 'Tạo mới thành công!';
    protected $text_create_fail			= 'Tạo mới thất bại!';
    protected $text_update_successfully	= 'Cập nhật thành công!';
    protected $text_update_fail			= 'Cập nhật thất bại!';
    protected $text_delete_successfully	= 'Xóa thành công!';
    protected $text_delete_fail			= 'Xóa thất bại!';
    protected $text_no_data 			= 'Dữ liệu không tồn tại!';
    protected $table                    = 'post';

    public function __construct() {
        $this->middleware('auth:admin');
    }

    public function index(Request $request) {
        $data_cat_post = \App\Models\Cat_Post::get()->toArray();
        $data_tag = \App\Models\Tag::get()->toArray();

        $data = \DB::table($this->table);
        if($request->get('cat') !== null){
            $data = $data->where('id_cat',$request->get('cat'));
        }
        // if($request->get('tag') !== null){
        //    $data = $data
        //         ->join('meta_tag_post', function($join){
        //                 $join->on('post.id','=','meta_tag_post.id_post');
        //             })
        //         ->where('meta_tag_post.content',$request->get('tag'));
        // }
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
            'data_cat_post'             => $data_cat_post,
        	'data_tag' 				    => $data_tag
        ]);
    }

    public function create_data() {
        $max_sort = \App\Models\Post::max('sort');

        $html_cat_post = "";
        $data_cat_post = \App\Models\Cat_Post::where('parent',0)->orderBy('sort')->get()->toArray();
        if(!empty($data_cat_post)){
            $html_cat_post .= '<select name="id_cat" class="form-control">';
            foreach ($data_cat_post as $value) {
                $html_cat_post .= '<option value="'.$value['id'].'">'.$value['title'].'</option>';

                $id = $value['id'];
                $data_cat_post_child = \App\Models\Cat_Post::where('parent',$id)->orderBy('sort')->get()->toArray();
                foreach ($data_cat_post_child as $value_child) {
                    $html_cat_post .= '<option value="'.$value_child['id'].'">|-- '.$value_child['title'].'</option>';
                }
            }
            $html_cat_post .= '</select>';
        }

        $data_tag = \App\Models\Tag::get()->toArray();
        return view($this->view_create, [
            'max_sort' 		=> $max_sort + 1,
            'route_store' 	=> $this->route_store,
            'route_index'	=> $this->route_index,
            'data_cat_post' => $data_cat_post,
            'data_tag'      => $data_tag,
            'html_cat_post' => $html_cat_post
        ]);
    }

    public function store_data(Post_Create_Request $request) {
        try {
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
            	$data['photo'] = null;
            }
            $rs = \App\Models\Post::addData($data);
            
            // Meta Tag
            $tag = $request->get('tag');
            $arr_tag = explode(';', $tag);
            $arr_tag = array_unique($arr_tag);
            foreach ($arr_tag as $value) {
                if($value == null || $value == '') continue;
                $value = trim($value);
                $value = preg_replace('/\s+/', ' ', $value);;
                \App\Models\Meta_Tag_Post::addData($value, $row->id);
            }
            return redirect()->back()->with('success', $this->text_create_successfully);
        } catch (Exception $ex) {
            return redirect()->back()->with('fail', $this->text_create_fail);
        }
    }

    public function edit_data($id) {
        $row = \App\Models\Post::find($id);

        $html_cat_post = "";
        $data_cat_post = \App\Models\Cat_Post::where('parent',0)->orderBy('sort')->get()->toArray();
        if(!empty($data_cat_post)){
            $html_cat_post .= '<select name="id_cat" class="form-control">';
            foreach ($data_cat_post as $value) {
                $selected = '';
                if($row->id_cat == $value['id']){
                    $selected = "selected='selected'";
                }
                $html_cat_post .= '<option value="'.$value['id'].'" '.$selected.'>'.$value['title'].'</option>';

                $id_cat = $value['id'];
                $data_cat_post_child = \App\Models\Cat_Post::where('parent',$id_cat)->orderBy('sort')->get()->toArray();
                foreach ($data_cat_post_child as $value_child) {
                    $selected_child = '';
                    if($row->id_cat == $value_child['id']){
                        $selected_child = "selected='selected'";
                    }
                    $html_cat_post .= '<option value="'.$value_child['id'].'" '.$selected_child.'>|-- '.$value_child['title'].'</option>';
                }
            }
            $html_cat_post .= '</select>';
        }
        // Tag
        $str_tag = "";
        $data_tag = \App\Models\Meta_Tag_Post::where('id_post', $id)->get()->toArray();
        if(!empty($data_tag)){
            foreach ($data_tag as $value) {
                $str_tag .= $value['content'] . "; ";
            }
        }
        if (!is_null($row)) {
            return view($this->view_edit, [
            	'row' 					=> $row,
            	'route_update'			=> $this->route_update,
            	'route_index'			=> $this->route_index,
                'str_tag'               => $str_tag,
                'html_cat_post'         => $html_cat_post,
            ]);
        } else {
            return redirect()->back()->with('fail', $this->text_no_data);
        }
    }

    public function update_data(Post_Update_Request $request, $id) {
    	try {
            $data = $request->all();
            $row = \App\Models\Post::find($id);
            // Check unique
            $check_unique = HomeController::check_unique($data['title'],$data['slug']);
            if($check_unique[0] == false && $data['title'] != $row->title && $data['slug'] != $row->slug){
                return redirect()->route($this->route_edit,['id'=>$id])->with('fail',$check_unique[1]);
            }
            if ($request->hasFile('photo')) {
                $file = $request->file('photo');
                $name_random = time() . Str::random(12);
                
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
            $rs = \App\Models\Post::updateData($id, $data);

            // Meta Tag
            // \App\Models\Meta_Tag_Post::where('id_post', $id)->delete();
            // $tag = $request->get('tag');
            // $arr_tag = explode(';', $tag);
            // $arr_tag = array_unique($arr_tag);
            // foreach ($arr_tag as $value) {
            //     if($value == null || $value == '') continue;
            //     $value = trim($value);
            //     $value = preg_replace('/\s+/', ' ', $value);;
            //     \App\Models\Meta_Tag_Post::addData($value, $id);
            // }
            
            return redirect()->back()->with('success', $this->text_update_successfully);
        } catch (Exception $ex) {
            return redirect()->back()->with('fail', $this->text_update_fail);
        }
    }

    public function delete_data($id) {
        try {
            $item = \App\Models\Post::find($id);
            if (!empty($item)) {
                $item->delete();
                return redirect()->route($this->route_index)->with('success', $this->text_delete_successfully);
            } else {
                return redirect()->route($this->route_index)->with('danger', $this->text_delete_fail);
            }
        } catch (Exception $ex) {
            return redirect()->route($this->route_index)->with('danger', $this->text_delete_fail);
        }
    }

    public function ajax_update_status($id) {
        try {
            $item = \App\Models\Post::find($id);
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
