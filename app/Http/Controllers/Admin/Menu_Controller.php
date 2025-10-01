<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Admin\Menu_Create_Request;
use App\Http\Requests\Admin\Menu_Update_Request;
use \App\Models\Menu;
use DB;
use View;

class Menu_Controller extends Controller
{
    protected $view_index               = 'admin.page.menu.index';
    protected $view_create              = 'admin.page.menu.create';
    protected $view_edit                = 'admin.page.menu.edit';
    protected $route_index              = 'admin.menu.index';
    protected $route_back               = 'admin.menu.index';
    protected $route_create             = 'admin.menu.create';
    protected $route_store              = 'admin.menu.store';
    protected $route_edit             	= 'admin.menu.edit';
    protected $route_update             = 'admin.menu.update';
    protected $route_delete             = 'admin.menu.delete';
    protected $route_update_status_ajax = 'admin.menu.ajax_update_status';
    protected $route_update_sort_ajax   = 'admin.menu.ajax_update_sort';
    protected $dir_upload 				= 'uploads/images/';
    protected $text_create_successfully	= 'Tạo mới thành công!';
    protected $text_create_fail			= 'Tạo mới thất bại!';
    protected $text_update_successfully	= 'Cập nhật thành công!';
    protected $text_update_fail			= 'Cập nhật thất bại!';
    protected $text_delete_successfully	= 'Xóa thành công!';
    protected $text_delete_fail			= 'Xóa thất bại!';
    protected $text_delete_fail_has_sub = 'Không thể xóa khi còn menu con!';
    protected $text_no_data 			= 'Dữ liệu không tồn tại!';
    protected $table                    = 'menu';

    public function __construct() {
        $this->middleware('auth:admin');
    }
    public function list(){
        $array_html_menu = helper_html_menu();
    	return view($this->view_index,[
            'array_html_menu'=>$array_html_menu,
            'route_update_sort_ajax'=>$this->route_update_sort_ajax,
            'route_update_status_ajax'=>$this->route_update_status_ajax,
            'route_edit'=>$this->route_edit,
            'route_delete'=>$this->route_delete,
    		'route_create' => $this->route_create
    	]);
    }
    public function create(){
    	$get_sort_max = DB::table($this->table)->select('sort')->max('sort');
    	$array_html_menu = helper_html_menu();
    	$data_meta_cat_post = \App\Models\Cat_Post::all();
    	$data_meta_post = \App\Models\Post::all();
    	return view($this->view_create,[
    		'route_store' => $this->route_store,
    		'route_index' => $this->route_index,
    		'get_sort_max'=>$get_sort_max, 
    		'array_html_menu'=>$array_html_menu,
    		'data_meta_cat_post' => $data_meta_cat_post,
    		'data_meta_post' => $data_meta_post
    	]);
    }
    public function store(Menu_Create_Request $request){
    	$data = $request->all();
    	$rs = \App\Models\Menu::addData($data);
    	return redirect()->route($this->route_index)->with('success',$this->text_create_successfully);
    }
    public function edit($id){
    	$get_detail = Menu::findOrFail($id);
        $array_html_menu = helper_html_menu();
        $count_child = Menu::where('parent', $id)->count();
    	return view($this->view_edit,[
            'array_html_menu'=>$array_html_menu,
    		'route_update'=>$this->route_update,
    		'route_index' =>$this->route_index,
    		'get_detail'=>$get_detail,
    		'count_child'=>$count_child,
    		]
    	);
    }
    public function update(Menu_Update_Request $request, $id){
        if(helper_haschild_menu($id) + helper_level_menu($request->get('parent')) > 2){
            return redirect()->back()->with('fail', $this->text_update_fail . ' (Menu tối đa 3 cấp)');
        }
    	$data = $request->all();
    	$rs = \App\Models\Menu::updateData($id, $data);
    	return redirect()->back()->with('success',$this->text_update_successfully);
    }
    public function delete($id){
    	$get_item = Menu::findOrFail($id);
    	$get_child = Menu::where("parent",$id)->count();
    	if($get_child == 0){
    		$get_item->delete();
    		return redirect()->route($this->route_index)->with("success",$this->text_delete_successfully);
    	}else{
    		return redirect()->route($this->route_index)->with("fail",$this->text_delete_fail_has_sub);
    	}
    }
    public function get_list_item($type){
    	$html_data = '';
    	switch ($type) {
            case 'all-product':
                $html_data .= '<input type="text" class="form-control" name="url" placeholder="https://..." value="" readonly="readonly">';
                break;
            case 'cat-product':
                $get_data = \App\Models\Cat_Product::where('id','>',0)->get()->toArray();
                if(!empty($get_data)){
                    $html_data .= '<select class="js-example-basic-single form-control" name="url">';
                    foreach ($get_data as $value) {
                        $html_data .= '<option value="'.$value['slug'].'">'.$value['title'].'</option>';
                    }
                    $html_data .= '<select>';
                }
                break;
            case 'product':
                $get_data = \App\Models\Product::where('id','>',0)->where('parent',NULL)->orderBy('sort','desc')->get()->toArray();
                if(!empty($get_data)){
                    $html_data .= '<select class="js-example-basic-single form-control" name="url">';
                    foreach ($get_data as $value) {
                        $html_data .= '<option value="'.$value['slug'].'">'.$value['title'].'</option>';
                    }
                    $html_data .= '<select>';
                }
                break;
    		case 'cat-post':
    			$get_data = \App\Models\Cat_Post::where('id','>',0)->get()->toArray();
    			if(!empty($get_data)){
    				$html_data .= '<select class="js-example-basic-single form-control" name="url">';
    				foreach ($get_data as $value) {
    					$html_data .= '<option value="'.$value['slug'].'">'.$value['title'].'</option>';
    				}
    				$html_data .= '<select>';
    			}
    			break;
    		case 'post':
    			$get_data = \App\Models\Post::where('id','>',0)->get()->toArray();
    			if(!empty($get_data)){
    				$html_data .= '<select class="js-example-basic-single form-control" name="url">';
    				foreach ($get_data as $value) {
    					$html_data .= '<option value="'.$value['slug'].'">'.$value['title'].'</option>';
    				}
    				$html_data .= '<select>';
    			}
    			break;
            case 'page':
                $get_data = \App\Models\Page::where('id','>',0)->get()->toArray();
                if(!empty($get_data)){
                    $html_data .= '<select class="js-example-basic-single form-control" name="url">';
                    foreach ($get_data as $value) {
                        $html_data .= '<option value="'.$value['slug'].'">'.$value['title'].'</option>';
                    }
                    $html_data .= '<select>';
                }
                break;
            case 'contact':
                $html_data .= '<input type="text" class="form-control" name="url" placeholder="https://..." value="" readonly="readonly">';
                break;
    		case 'other':
    			$html_data .= '<input type="text" class="form-control" name="url" placeholder="https://...">';
    			break;
    		default:
    			# code...
    			break;
    	}
    	return $html_data;
    }
    public function get_list_item_selected($id, $type, $slug){
    	$html_data = '';
    	$check_selected = '';
    	switch ($type) {
            case 'all-product':
                $get_data = \App\Models\Cat_Product::where('id','>',0)->get()->toArray();
                $html_data .= '<input type="text" class="form-control" name="url" placeholder="https://..." value="" readonly="readonly">';
                break;
            case 'cat-product':
                $get_data = \App\Models\Cat_Product::where('id','>',0)->get()->toArray();
                if(!empty($get_data)){
                    $html_data .= '<select class="js-example-basic-single form-control" name="url">';
                    foreach ($get_data as $value) {
                        if($slug == $value['slug']){
                            $check_selected = "selected='selected'";
                        }else{
                            $check_selected = '';
                        }
                        $html_data .= '<option value="'.$value['slug'].'" '.$check_selected.'>'.$value['title'].'</option>';
                    }
                    $html_data .= '<select>';
                }
                break;
            case 'product':
                $get_data = \App\Models\Product::where('id','>',0)->where('parent',NULL)->orderBy('sort','desc')->get()->toArray();
                if(!empty($get_data)){
                    $html_data .= '<select class="js-example-basic-single form-control" name="url">';
                    foreach ($get_data as $value) {
                        if($slug == $value['slug']){
                            $check_selected = "selected='selected'";
                        }else{
                            $check_selected = '';
                        }
                        $html_data .= '<option value="'.$value['slug'].'"'.$check_selected.'>'.$value['title'].'</option>';
                    }
                    $html_data .= '<select>';
                }
                break;
    		case 'cat-post':
    			$get_data = \App\Models\Cat_Post::where('id','>',0)->get()->toArray();
    			if(!empty($get_data)){
    				$html_data .= '<select class="js-example-basic-single form-control" name="url">';
    				foreach ($get_data as $value) {
    					if($slug == $value['slug']){
    						$check_selected = "selected='selected'";
    					}else{
                            $check_selected = '';
                        }
    					$html_data .= '<option value="'.$value['slug'].'" '.$check_selected.'>'.$value['title'].'</option>';
    				}
    				$html_data .= '<select>';
    			}
    			break;
    		case 'post':
    			$get_data = \App\Models\Post::where('id','>',0)->get()->toArray();
    			if(!empty($get_data)){
    				$html_data .= '<select class="js-example-basic-single form-control" name="url">';
    				foreach ($get_data as $value) {
    					if($slug == $value['slug']){
    						$check_selected = "selected='selected'";
    					}else{
                            $check_selected = '';
                        }
    					$html_data .= '<option value="'.$value['slug'].'"'.$check_selected.'>'.$value['title'].'</option>';
    				}
    				$html_data .= '<select>';
    			}
    			break;
            case 'page':
                $get_data = \App\Models\Page::where('id','>',0)->get()->toArray();
                if(!empty($get_data)){
                    $html_data .= '<select class="js-example-basic-single form-control" name="url">';
                    foreach ($get_data as $value) {
                        if($slug == $value['slug']){
                            $check_selected = "selected='selected'";
                        }else{
                            $check_selected = '';
                        }
                        $html_data .= '<option value="'.$value['slug'].'"'.$check_selected.'>'.$value['title'].'</option>';
                    }
                    $html_data .= '<select>';
                }
                break;
            case 'contact':
                $html_data .= '<input type="text" class="form-control" name="url" placeholder="https://..." value="" readonly="readonly">';
                break;
    		case 'other':
    			$get_data = \App\Models\Menu::where('id',$id)->first();
    			$html_data .= '<input type="text" class="form-control" name="url" placeholder="https://..." value="'.$get_data['url'].'">';
    			break;
    		default:
    			# code...
    			break;
    	}
    	return $html_data;
    }
    public function ajax_update_status($id) {
        try {
            $item = \App\Models\Menu::find($id);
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
            $item = \App\Models\Menu::find($id);
            $item->sort = $request->get('sort');
            $item->save();
            return ['status'=>'true','message'=>$this->text_update_successfully];
        } catch (Exception $ex) {
            return ['status'=>'false','message'=>$this->text_update_fail];
        }
    }
}