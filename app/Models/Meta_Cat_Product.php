<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Meta_Cat_Product extends Model
{
    protected $table = 'meta_cat_product';
    public static function addData($id_cat, $id_product) {
        $slider = new Meta_Cat_Product();
        $slider->id_cat 	= $id_cat;
        $slider->id_product = $id_product;
        $slider->save();
        return $slider;
    }
}
