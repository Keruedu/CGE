<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Meta_Cat_Post extends Model
{
    protected $table = 'meta_cat_post';
    public static function addData($id_cat, $id_post) {
        $slider = new Meta_Cat_Post();
        $slider->id_cat 	= $id_cat;
        $slider->id_post 	= $id_post;
        $slider->save();
        return $slider;
    }
}
