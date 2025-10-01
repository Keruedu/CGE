<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Auth;

class Product extends Model
{
    protected $table = 'sanpham';
    public static function addData($data = []) {
        $slider = new Product();
        $slider->title              = isset($data['title']) ? $data['title'] : '';
        $slider->slug               = isset($data['slug']) ? $data['slug'] : '';
        $slider->description        = isset($data['ck-description']) ? $data['ck-description'] : '';
        $slider->content            = isset($data['ck-content']) ? $data['ck-content'] : '';
        $slider->status             = (isset($data['status']) && $data['status'] == 'on') ? 1 : 0;
        $slider->sp_uathich         = isset($data['sp_uathich']) ? $data['sp_uathich'] : 0;
        $slider->id_cat             = isset($data['id_cat']) ? $data['id_cat'] : 0;
        $slider->price              = isset($data['price']) ? $data['price'] : 0;
        $slider->price_before       = isset($data['price_before']) ? $data['price_before'] : 0;
        $slider->image              = isset($data['photo']) ? $data['photo'] : '';
        $slider->stock              = isset($data['stock']) ? $data['stock'] : 0;
        $slider->type               = isset($data['type']) ? $data['type'] : 0;
        $slider->seo_title          = isset($data['seo_title']) ? $data['seo_title'] : '';
        $slider->seo_keyword        = isset($data['seo_keyword']) ? $data['seo_keyword'] : '';
        $slider->seo_description    = isset($data['seo_description']) ? $data['seo_description'] : '';
        $slider->save();
        return $slider;
    }
    public static function updateData($id, $data = []) {
        $slider = \App\Models\Product::find($id);
        $slider->title              = isset($data['title']) ? $data['title'] : '';
        $slider->slug               = isset($data['slug']) ? $data['slug'] : '';
        $slider->description        = isset($data['ck-description']) ? $data['ck-description'] : '';
        $slider->content            = isset($data['ck-content']) ? $data['ck-content'] : '';
        $slider->status             = (isset($data['status']) && $data['status'] == 'on') ? 1 : 0;
        $slider->sp_uathich         = isset($data['sp_uathich']) ? $data['sp_uathich'] : 0;
        $slider->id_cat             = isset($data['id_cat']) ? $data['id_cat'] : 0;
        $slider->price              = isset($data['price']) ? $data['price'] : 0;
        $slider->price_before       = isset($data['price_before']) ? $data['price_before'] : 0;
        $slider->image              = isset($data['photo']) ? $data['photo'] : '';
        $slider->stock              = isset($data['stock']) ? $data['stock'] : 0;
        $slider->type               = isset($data['type']) ? $data['type'] : 0;
        $slider->seo_title          = isset($data['seo_title']) ? $data['seo_title'] : '';
        $slider->seo_keyword        = isset($data['seo_keyword']) ? $data['seo_keyword'] : '';
        $slider->seo_description    = isset($data['seo_description']) ? $data['seo_description'] : '';
        $slider->save();
        return $slider;
    }
}
