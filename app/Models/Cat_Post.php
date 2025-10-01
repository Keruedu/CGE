<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cat_Post extends Model
{
    protected $table = 'cat_post';

    public static function addData($data = []) {
        $slider = new Cat_Post();
        $slider->parent         = isset($data['parent']) ? $data['parent'] : 0;
        $slider->title 			= $data['title'];
        $slider->slug 			= $data['slug'];
        $slider->photo 			= isset($data['photo']) ? $data['photo'] : '';
        $slider->description 	= isset($data['ck-description']) ? $data['ck-description'] : '';
        $slider->content 		= isset($data['ck-content']) ? $data['ck-content'] : '';
        $slider->sort 			= isset($data['sort']) ? $data['sort'] : 1;
        $slider->status 		= (isset($data['status']) && $data['status'] == 'on') ? 1 : 0;
        $slider->keyword        = $data['keyword'];
        $slider->meta_description   = isset($data['meta-description']) ? $data['meta-description'] : '';
        $slider->save();
        return $slider;
    }

    public static function updateData($id, $data = []) {
        $slider = \App\Models\Cat_Post::find($id);
        $slider->parent         = isset($data['parent']) ? $data['parent'] : 0;
        $slider->title 			= $data['title'];
        $slider->slug 			= $data['slug'];
        $slider->photo 			= isset($data['photo']) ? $data['photo'] : '';
        $slider->description 	= isset($data['ck-description']) ? $data['ck-description'] : '';
        $slider->content 		= isset($data['ck-content']) ? $data['ck-content'] : '';
        $slider->sort 			= isset($data['sort']) ? $data['sort'] : 1;
        $slider->status 		= (isset($data['status']) && $data['status'] == 'on') ? 1 : 0;
        $slider->keyword        = $data['keyword'];
        $slider->meta_description   = isset($data['meta-description']) ? $data['meta-description'] : '';
        $slider->save();
        return $slider;
    }
}
