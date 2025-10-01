<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    protected $table = 'tag';

    public static function addData($data = []) {
        $slider = new Tag();
        $slider->title 			= $data['title'];
        $slider->slug 			= $data['slug'];
        $slider->photo 			= isset($data['photo']) ? $data['photo'] : '';
        $slider->description 	= isset($data['description']) ? $data['description'] : '';
        $slider->content 		= isset($data['content']) ? $data['content'] : '';
        $slider->sort 			= isset($data['sort']) ? $data['sort'] : 1;
        $slider->status 		= (isset($data['status']) && $data['status'] == 'on') ? 1 : 0;
        $slider->save();
        return $slider;
    }

    public static function updateData($id, $data = []) {
        $slider = \App\Models\Tag::find($id);
        $slider->title 			= $data['title'];
        $slider->slug 			= $data['slug'];
        $slider->photo 			= isset($data['photo']) ? $data['photo'] : '';
        $slider->description 	= isset($data['description']) ? $data['description'] : '';
        $slider->content 		= isset($data['content']) ? $data['content'] : '';
        $slider->sort 			= isset($data['sort']) ? $data['sort'] : 1;
        $slider->status 		= (isset($data['status']) && $data['status'] == 'on') ? 1 : 0;
        $slider->save();
        return $slider;
    }
}
