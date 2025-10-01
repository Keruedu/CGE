<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\Admin\HomeController;
use App\Models\Variant_Color;
use App\Models\Variant_Size;
use Image;
use File;
use Auth;
use Str;

class Product_Variant_Controller extends Controller
{
    protected $view_index               = 'admin.page.product-variant.index';
    protected $view_create              = 'admin.page.product-variant.create';
    protected $view_edit                = 'admin.page.product-variant.edit';
    protected $route_index              = 'admin.product-variant.index';
    protected $route_back               = 'admin.product-variant.index';
    protected $route_create             = 'admin.product-variant.create';
    protected $route_store              = 'admin.product-variant.store';
    protected $route_edit             	= 'admin.product-variant.edit';
    protected $route_update             = 'admin.product-variant.update';
    protected $route_delete             = 'admin.product-variant.delete';
    protected $route_update_status_ajax = 'admin.product-variant.ajax_update_status';
    protected $dir_upload               = 'uploads/product-variant/';
    protected $dir_upload_garelly		= 'uploads/product-variant/garelly/';
    protected $text_create_successfully	= 'Tạo mới thành công!';
    protected $text_create_fail			= 'Tạo mới thất bại!';
    protected $text_update_successfully	= 'Cập nhật thành công!';
    protected $text_update_fail			= 'Cập nhật thất bại!';
    protected $text_delete_successfully	= 'Xóa thành công!';
    protected $text_delete_fail			= 'Xóa thất bại!';
    protected $text_no_data 			= 'Dữ liệu không tồn tại!';
    protected $table                    = 'product';

    public function __construct() {
        $this->middleware('auth:admin');
    }

    public function index($id_product, Request $request) {
        $data = \App\Models\Product::where('id','>',0);
        if($request->get('status') !== null){
            $data = $data->where('status',$request->get('status'));
        }
        $data = $data->where('parent', $id_product)->orderBy('sort')->get();
        $title_product = \App\Models\Product::where('id', $id_product)->first()->title;

        // Product child for Modal
        $child_product = \App\Models\Product::select('id','variant_color')->where('parent', $id_product)->get()->toArray();
        $data_size = [];
        if(!empty($child_product)){
            foreach ($child_product as $item) {
                $color = $item['variant_color'];
                $data_size[$item['id']] = \App\Models\Meta_Size_Product::where('id_product',$item['id'])->orderBy('sort')->get()->toArray();
            }
        }
        // List Variant Size
        $list_variant_size = Variant_Size::get()->toArray();

        return view($this->view_index,[
            'route_index'               => $this->route_index,
        	'route_create'				=> $this->route_create,
        	'route_edit'				=> $this->route_edit,
        	'route_delete'				=> $this->route_delete,
        	'route_update_status_ajax'	=> $this->route_update_status_ajax,
            'data'                      => $data,
            'id_product'				=> $id_product,
            'title_product'				=> $title_product,
            'list_variant_size'         => $list_variant_size,
            'data_size'                 => $data_size,
        ]);
    }

    public function create_data($id_product) {
        $max_sort = \App\Models\Product::max('sort');
        // List Variant Color
        $list_variant_color = Variant_Color::get()->toArray();
        // List color selected
        $list_color_selected = \App\Models\Product::select('variant_color')->where('parent', $id_product)->get()->toArray();
        $arr_color_selected = [];
        if(!empty($list_color_selected)){
            foreach ($list_color_selected as $item) {
                $arr_color_selected[] = $item['variant_color'];
            }
        }
        $title_product = \App\Models\Product::where('id', $id_product)->first()->title;
        return view($this->view_create, [
            'max_sort' 		          => $max_sort + 1,
            'route_store' 	          => $this->route_store,
            'route_index'	          => $this->route_index,
            'list_variant_color'      => $list_variant_color,
            'arr_color_selected'      => $arr_color_selected,
            'id_product'			  => $id_product,
            'title_product'			  => $title_product,
        ]);
    }

    public function store_data($id_product, Request $request) {
        try {
            $data = $request->all();

            // Validate
            if(empty($data['variant_color'])){
                return redirect()->back()->with('fail','Bạn chưa chọn màu');
            }
            $get_row_to_check = \App\Models\Product::where('parent', $id_product)
                                            ->where('variant_color', $data['variant_color'])
                                            ->get()->first();
            if(!empty($get_row_to_check)){
                return redirect()->back()->with('fail','Thuộc tính đã tồn tại');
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
            	$data['photo'] = 'style/admin/img/image_placeholder.jpg';
            }
            $rs = \App\Models\Product::addData_child($id_product, $data);

            // Meta Images
            $variant_color = $data['variant_color'];
            if ($request->hasFile('garelly')) {
                //Delete File
                // $meta_photo = \App\Models\Meta_Photo_Product::where('id_product', $id_product)->get()->toArray();
                // if(!empty($meta_photo)){
                //     foreach ($meta_photo as $value) {
                //         File::delete(public_path($value['images']));
                //     }
                // }
                // Delete in DB
                // $meta_photo = \App\Models\Meta_Photo_Product::where('id_product', $id_product);
                // $meta_photo->delete();

                //Save
                foreach($request->file('garelly') as $image){
                    $name_random = time() . Str::random(12);
                    $filename = $name_random . '.' . $image->getClientOriginalExtension();
                    $path = $this->dir_upload_garelly . $filename;
                    if (!File::exists($this->dir_upload_garelly)) {
                        File::makeDirectory($this->dir_upload_garelly, $mode = 0777, true, true);
                    }
                    Image::make($image)->save($path);
                    \App\Models\Meta_Photo_Product::addData($id_product, $path, $variant_color);
                }
            }
            return redirect()->back()->with('success', $this->text_create_successfully);
        } catch (Exception $ex) {
            return redirect()->back()->with('fail', $this->text_create_fail);
        }
    }

    public function edit_data($id_product, $id) {
        $row = \App\Models\Product::find($id);
        //Get Color
        $get_color = $row->variant_color;
        // Meta Photo
        $data_meta_photo = \App\Models\Meta_Photo_Product::select('images','id')
                                                        ->where('id_product',$id_product)
                                                        ->where('variant_color',$get_color)
                                                        ->get()->toArray();

        // Variant
        $row_variant = \App\Models\Product::where('id', $id)->get()->toArray();
        // List Variant Color
        $list_variant_color = Variant_Color::get()->toArray();
        // List color selected
        $list_color_selected = \App\Models\Product::select('variant_color')->where('parent', $id_product)->get()->toArray();
        $arr_color_selected = [];
        if(!empty($list_color_selected)){
            foreach ($list_color_selected as $item) {
                $arr_color_selected[] = $item['variant_color'];
            }
        }
        $title_product = \App\Models\Product::where('id', $id_product)->first()->title;
        if (!is_null($row)) {
            return view($this->view_edit, [
            	'row' 					=> $row,
            	'route_update'			=> $this->route_update,
            	'route_index'			=> $this->route_index,
                'data_meta_photo'       => $data_meta_photo,
                'row_variant'           => $row_variant,
                'list_variant_color'    => $list_variant_color,
                'arr_color_selected'    => $arr_color_selected,
                'id_product'			=> $id_product,
                'title_product' 		=> $title_product,
            ]);
        } else {
            return redirect()->back()->with('fail', $this->text_no_data);
        }
    }

    public function update_data($id_product, $id, Request $request) {
    	try {
            $data = $request->all();
            // Validate
            if(empty($data['variant_color'])){
                return redirect()->back()->with('fail','Bạn chưa chọn màu');
            }
            $get_row_to_check = \App\Models\Product::where('parent', $id_product)
                                            ->where('id', '<>', $id)
                                            ->where('variant_color', $data['variant_color'])
                                            ->get()->first();
            if(!empty($get_row_to_check)){
                return redirect()->back()->with('fail','Thuộc tính đã tồn tại');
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
            	$data['photo'] = $data['old_photo'];
            }
            $rs = \App\Models\Product::updateData_child($id_product, $id, $data);
            // Meta Images
            $variant_color = $data['variant_color'];
            if ($request->hasFile('garelly')) {
                foreach($request->file('garelly') as $key => $image){
                    $name_random = time() . Str::random(12);
                    $filename = $name_random . '.' . $image->getClientOriginalExtension();
                    $path = $this->dir_upload_garelly . $filename;
                    if (!File::exists($this->dir_upload_garelly)) {
                        File::makeDirectory($this->dir_upload_garelly, $mode = 0777, true, true);
                    }
                    Image::make($image)->save($path);
                    \App\Models\Meta_Photo_Product::addData($id_product, $path, $variant_color);
                }
                //Remove photo
                $str_delete_garelly = $data['arr_delete_garelly'];
                $arr_delete_garelly = explode(',', $data['arr_delete_garelly']);
                if(!empty($arr_delete_garelly)){
                    foreach ($arr_delete_garelly as $id_garelly) {
                        $meta_photo = \App\Models\Meta_Photo_Product::where('id', $id_garelly)->first();
                        // Delete File
                        File::delete(public_path($meta_photo['images']));
                        // Delete in DB
                        $meta_photo = \App\Models\Meta_Photo_Product::where('id', $id_garelly)->delete();
                    }
                }
            }else{
                //Remove photo
                $str_delete_garelly = $data['arr_delete_garelly'];
                $arr_delete_garelly = explode(',', $data['arr_delete_garelly']);
                if(!empty($arr_delete_garelly)){
                    foreach ($arr_delete_garelly as $id_garelly) {
                        $meta_photo = \App\Models\Meta_Photo_Product::where('id', $id_garelly)->first();
                        // Delete File
                        File::delete(public_path($meta_photo['images']));
                        // Delete in DB
                        $meta_photo = \App\Models\Meta_Photo_Product::where('id', $id_garelly)->delete();
                    }
                }
            }
            return redirect()->back()->with('success', $this->text_update_successfully);
        } catch (Exception $ex) {
            return redirect()->back()->with('fail', $this->text_update_fail);
        }
    }

    public function delete_data($id_product, $id) {
        try {
            $item = \App\Models\Product::find($id);
            if (!is_null($item)) {
                $item->delete();
                $data_meta_photo = \App\Models\Meta_Photo_Product::where('id_product', $id)->get()->toArray();
                //Remove meta photo
                if(!empty($data_meta_photo)){
                    foreach ($data_meta_photo as $item_meta) {
                        File::delete(public_path($item_meta['images']));
                        \App\Models\Meta_Photo_Product::where('id_product', $id)->delete();
                    }
                }
                //Remove sub product
                $item_sub = \App\Models\Product::where('parent',$id)->delete();
                return redirect()->back()->with('success', $this->text_delete_successfully);
            } else {
                return redirect()->back()->with('danger', $this->text_delete_fail);
            }
        } catch (Exception $ex) {
            return redirect()->back()->with('danger', $this->text_delete_fail);
        }
    }

    public function ajax_update_status($id_product, $id) {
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
    public function ajax_update_sort(Request $request, $id_product, $id) {
        try {
            $item = \App\Models\Product::find($id);
            $item->sort = $request->get('sort');
            $item->save();
            return ['status'=>'true','message'=>$this->text_update_successfully];
        } catch (Exception $ex) {
            return ['status'=>'false','message'=>$this->text_update_fail];
        }
    }

    public function update_size(Request $request, $id_product, $id_child){
        $data_add_sort = $request->get('add_sort');
        $data_add_size = $request->get('add_size');
        $data_add_stock = $request->get('add_stock');
        $data_add_status = $request->get('add_status');

        \App\Models\Meta_Size_Product::where('id_product',$id_child)->delete();
        if(!empty($data_add_sort)){
            $count = count($data_add_sort);
        }else{
            $count = 0;
        }
        if($count > 0){
            for ($i=0; $i < $count; $i++) { 
                $row_data = [
                    'data_add_sort' => $data_add_sort[$i],
                    'data_add_size' => $data_add_size[$i],
                    'data_add_stock' => $data_add_stock[$i],
                    'data_add_status' => $data_add_status[$i],
                    'id_child'=>$id_child
                ];
               \App\Models\Meta_Size_Product::add_data($row_data);
            }
        }
        return redirect()->route($this->route_index,['id_product'=>$id_product])->with('success', $this->text_update_successfully);
    }
}
