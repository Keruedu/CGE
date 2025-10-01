<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Meta_Tag_Post extends Model
{
    protected $table = 'meta_tag_post';

    public static function addData($content, $id_post) {
        $slider = new Meta_Tag_Post();
        $slider->id_post 	= $id_post;
        $slider->content 	= $content;
        $slider->save();
        return $slider;
    }
}
