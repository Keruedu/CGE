<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Meta_Photo_Product extends Model
{
    protected $table = 'meta_photo_product';
    protected $fillable = ['images','id_product','id_parent','variant_color'];
    public static function addData($id_product, $images, $variant_color) {
        $slider = new Meta_Photo_Product();
        $slider->id_product 	= $id_product;
        $slider->images 		= $images;
        $slider->variant_color 	= $variant_color;
        $slider->save();
        return $slider;
    }
}
