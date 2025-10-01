<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Admin\Product_Create_Request;
use App\Http\Requests\Admin\Product_Update_Request;
use App\Http\Controllers\Admin\HomeController;
use App\Models\Variant_Color;
use App\Models\Variant_Size;
use Image;
use File;
use Auth;
use Str;

class Product_Controller extends Controller
{
    protected $view_index               = 'admin.page.product.index';
    protected $view_create              = 'admin.page.product.create';
    protected $view_edit                = 'admin.page.product.edit';
    protected $route_index              = 'admin.product.index';
    protected $route_back               = 'admin.product.index';
    protected $route_create             = 'admin.product.create';
    protected $route_store              = 'admin.product.store';
    protected $route_edit             	= 'admin.product.edit';
    protected $route_update             = 'admin.product.update';
    protected $route_delete             = 'admin.product.delete';
    protected $route_update_status_ajax = 'admin.product.ajax_update_status';
    protected $dir_upload               = 'uploads/product/';
    protected $dir_upload_garelly		= 'uploads/product/garelly/';
    protected $text_create_successfully	= 'Tạo mới thành công!';
    protected $text_create_fail			= 'Tạo mới thất bại!';
    protected $text_update_successfully	= 'Cập nhật thành công!';
    protected $text_update_fail			= 'Cập nhật thất bại!';
    protected $text_delete_successfully	= 'Xóa thành công!';
    protected $text_delete_fail			= 'Xóa thất bại!';
    protected $text_no_data 			= 'Dữ liệu không tồn tại!';
    protected $table                    = 'sanpham';

    public function __construct() {
        $this->middleware('auth:admin');
    }

    public function index(Request $request) {
        $data_cat_product = \App\Models\Cat_Product::get()->toArray();
        $data = \DB::table($this->table);
        if($request->get('cat') !== null){
            $data = $data->where('id_cat',$request->get('cat'));
        }
        if($request->get('status') !== null){
            $data = $data->where('status',$request->get('status'));
        }
        $data = $data->orderBy('id','desc')->get()->toArray();
        return view($this->view_index,[
            'route_index'               => $this->route_index,
        	'route_create'				=> $this->route_create,
        	'route_edit'				=> $this->route_edit,
        	'route_delete'				=> $this->route_delete,
        	'route_update_status_ajax'	=> $this->route_update_status_ajax,
            'data'                      => $data,
            'data_cat_product'          => $data_cat_product,
        ]);
    }

    public function create_data() {
        $html_cat_product = "";
        $data_cat_product = \App\Models\Cat_Product::where('parent',0)->orderBy('sort')->get()->toArray();
        if(!empty($data_cat_product)){
            $html_cat_product = "<select name='id_cat' class='form-control'>";
            foreach ($data_cat_product as $value) {
                $html_cat_product .= "<option value='".$value['id']."'>";
                $html_cat_product .= $value['title'];
                $html_cat_product .= "</option>";

                $id = $value['id'];
                $data_cat_product_child = \App\Models\Cat_Product::where('parent',$id)->orderBy('sort')->get()->toArray();
                if(!empty($data_cat_product_child)){
                    foreach ($data_cat_product_child as $value_child) {
                        $html_cat_product .= "<option value='".$value_child['id']."'>";
                        $html_cat_product .= "|-- ".$value_child['title'];
                        $html_cat_product .= "</option>";
                    }
                }
            }
            $html_cat_product .= "</select>";
        }

        return view($this->view_create, [
            'route_store' 	          => $this->route_store,
            'route_index'	          => $this->route_index,
            'html_cat_product'        => $html_cat_product,
        ]);
    }

    public function store_data(Product_Create_Request $request) {
        try {
            $data = $request->all();
            // Check unique
            $check_unique = HomeController::check_unique($data['title'],$data['slug']);
            if($check_unique[0] == false){
                return redirect()->route($this->route_index)->with('fail',$check_unique[1]);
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
            	$data['photo'] = null;
            }
            $rs = \App\Models\Product::addData($data);
            return redirect()->back()->with('success', $this->text_create_successfully);
        } catch (Exception $ex) {
            return redirect()->back()->with('fail', $this->text_create_fail);
        }
    }

    public function edit_data($id) {
        $id_product = $id;

        $row = \App\Models\Product::find($id);
        $data_cat_product = \App\Models\Cat_Product::where('parent',0)->orderBy('sort')->get()->toArray();
        if(!empty($data_cat_product)){
            $html_cat_product = "<select name='id_cat' class='form-control'>";
            foreach ($data_cat_product as $value) {
                $selected = '';
                if($row->id_cat == $value['id']) $selected = 'selected="selected"';
                $html_cat_product .= "<option value='".$value['id']."' ".$selected.">";
                $html_cat_product .= $value['title'];
                $html_cat_product .= "</option>";

                $id = $value['id'];
                $data_cat_product_child = \App\Models\Cat_Product::where('parent',$id)->orderBy('sort')->get()->toArray();
                if(!empty($data_cat_product_child)){
                    foreach ($data_cat_product_child as $value_child) {
                        $selected_child = '';
                        if($row->id_cat == $value_child['id']) $selected_child = 'selected="selected"';

                        $html_cat_product .= "<option value='".$value_child['id']."' ".$selected_child.">";
                        $html_cat_product .= "|-- ".$value_child['title'];
                        $html_cat_product .= "</option>";
                    }
                }
            }
            $html_cat_product .= "</select>";
        }

        $data_thuoctinh = \App\Models\Thuoctinh::orderBy("sort")->get()->toArray();
        $data_giatri_thuoctinh = \App\Models\GiatriThuoctinh::orderBy("sort")->get()->toArray();

        if (!is_null($row)) {
            $data_variant = \DB::table("sanpham_bienthe")->where("id_sanpham_nhom", $id_product)->orderBy("sort")->get();
            return view($this->view_edit, [
            	'row' 					          => $row,
            	'route_update'			          => $this->route_update,
            	'route_index'			          => $this->route_index,
                'html_cat_product'                => $html_cat_product,
                'data_variant'                    => $data_variant,
                'data_thuoctinh'                  => $data_thuoctinh,
                'data_giatri_thuoctinh'           => $data_giatri_thuoctinh,
            ]);
        } else {
            return redirect()->back()->with('fail', $this->text_no_data);
        }
    }

    public function update_data(Product_Update_Request $request, $id) {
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
            $rs = \App\Models\Product::updateData($id, $data);

            /*Update Vaiant*/
            $arr_name_of_variant = isset($data['name_of_variant']) ? $data['name_of_variant'] : [];
            /*Đếm số lượng*/
            $count_arr_name_of_variant = count($arr_name_of_variant);
            if($count_arr_name_of_variant > 0){
                $arr_value_of_variant = isset($data['value_of_variant']) ? $data['value_of_variant'] : [];
                /*Xóa biến thể*/
                \DB::table("sanpham_bienthe")->where("id_sanpham_nhom", $id)->delete();
                /*array_chunk*/
                $split_arr_value_of_variant = array_chunk($arr_value_of_variant, $count_arr_name_of_variant); // [[1, 2, 3], [4, 5, 6], [7, 8, 9]]
                /*count_product_variant*/
                $count_product_variant = count($split_arr_value_of_variant);
                /*Add DB*/
                if($count_product_variant){
                    for($i = 0; $i < $count_product_variant; $i++){
                        \DB::table("sanpham_bienthe")->insert(
                            [
                                "stock"                 => $data['quantity_variant'][$i],
                                "code_variant_key"      => implode("|",$arr_name_of_variant),
                                "code_variant_value"    => implode("|",$split_arr_value_of_variant[$i]),
                                "status"                => $data['status_variant'][$i],
                                "id_sanpham_nhom"       => $id,
                                "price"                 => $data['price_variant'][$i],
                                "price_before"          => $data['price_before_variant'][$i],
                                "sort"                  => $data['sort_variant'][$i],
                            ]
                        );
                    }
                }
            }
            return redirect()->back()->with('success', $this->text_update_successfully);
        } catch (Exception $ex) {
            return redirect()->back()->with('fail', $this->text_update_fail);
        }
    }

    public function delete_data($id) {
        $row = \App\Models\Product::find($id);
        if(!empty($row)){
            $row->delete();
        }
        return redirect()->back()->with('success', $this->text_delete_successfully);
    }
    public function ajax_update_status($id) {
        try {
            $item = \App\Models\Product::find($id);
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
