<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HomeController extends Controller
{
	public function __construct() {
    	$this->middleware('auth:admin');
    }
    public function getIndex() {
    	return "Day la trang admin sau khi da dang nhap, neu chua dang nhap thi se khong duoc phep vao day.";
    }
    public function getLogout() {
    	Auth::guard('admin')->logout();
    	return redirect()->route('admin.getLogin');
    }
    public function upload_editor() {
        return view('upload-editor.index');
    }
    public static function check_unique($title, $slug){
        $arr_cat_post_title = [];
        $arr_cat_post_slug = [];
        $cat_post = \DB::table('cat_post')->select('title', 'slug')->get();
        foreach ($cat_post as $value) {
            $arr_cat_post_title[] = $value->title;
            $arr_cat_post_slug[] = $value->slug;
        }
        if(in_array($title, $arr_cat_post_title)){
            return [false, 'Tiêu đề trùng với Danh mục bài viết'];
        }
        if(in_array($slug, $arr_cat_post_slug)){
            return [false, 'Slug trùng với Danh mục bài viết'];
        }
        // ----------
        $arr_post_title = [];
        $arr_post_slug = [];
        $post = \DB::table('post')->select('title', 'slug')->get();
        foreach ($post as $value) {
            $arr_post_title[] = $value->title;
            $arr_post_slug[] = $value->slug;
        }
        if(in_array($title, $arr_post_title)){
            return [false, 'Tiêu đề trùng với Bài viết'];
        }
        if(in_array($slug, $arr_post_slug)){
            return [false, 'Slug trùng với Bài viết'];
        }
        // ----------
        $arr_page_title = [];
        $arr_page_slug = [];
        $post = \DB::table('page')->select('title', 'slug')->get();
        foreach ($post as $value) {
            $arr_page_title[] = $value->title;
            $arr_page_slug[] = $value->slug;
        }
        if(in_array($title, $arr_page_title)){
            return [false, 'Tiêu đề trùng với Trang'];
        }
        if(in_array($slug, $arr_page_slug)){
            return [false, 'Slug trùng với Trang'];
        }
        // ----------
        $arr_cat_product_title = [];
        $arr_cat_product_slug = [];
        $post = \DB::table('sanpham_danhmuc')->select('title', 'slug')->get();
        foreach ($post as $value) {
            $arr_cat_product_title[] = $value->title;
            $arr_cat_product_slug[] = $value->slug;
        }
        if(in_array($title, $arr_cat_product_title)){
            return [false, 'Tiêu đề trùng với Danh mục sản phẩm'];
        }
        if(in_array($slug, $arr_cat_product_slug)){
            return [false, 'Slug trùng với Danh mục sản phẩm'];
        }
        // ----------
        $arr_product_title = [];
        $arr_product_slug = [];
        $post = \DB::table('sanpham')->select('title', 'slug')->get();
        foreach ($post as $value) {
            $arr_product_title[] = $value->title;
            $arr_product_slug[] = $value->slug;
        }
        if(in_array($title, $arr_product_title)){
            return [false, 'Tiêu đề trùng với Sản phẩm'];
        }
        if(in_array($slug, $arr_product_slug)){
            return [false, 'Slug trùng với Sản phẩm'];
        }
        return [true, 'next'];
    }
}
