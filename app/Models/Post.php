<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Auth;

class Post extends Model
{
    protected $table = 'post';

    public static function addData($data = []) {
        $slider = new Post();
        $slider->title 			= $data['title'];
        $slider->slug 			= $data['slug'];
        $slider->keyword 		= $data['keyword'];
        $slider->photo 			= isset($data['photo']) ? $data['photo'] : '';
        $slider->description    = isset($data['ck-description']) ? $data['ck-description'] : '';
        $slider->meta_description 	= isset($data['meta-description']) ? $data['meta-description'] : '';
        $slider->content 		= isset($data['ck-content']) ? $data['ck-content'] : '';
        $slider->sort 			= isset($data['sort']) ? $data['sort'] : 1;
        $slider->status 		= (isset($data['status']) && $data['status'] == 'on') ? 1 : 0;
        $slider->user 			= Auth::guard('admin')->id();
        $slider->source 		= $data['source'];
        $slider->sort           = 1;
        $slider->id_cat         = $data['id_cat'];
        $slider->lang 	 	    = isset($data['lang']) ? $data['lang'] : NULL;
        $slider->save();
        return $slider;
    }

    public static function updateData($id, $data = []) {
        $slider = \App\Models\Post::find($id);
        $slider->title 			= $data['title'];
        $slider->slug 			= $data['slug'];
        $slider->keyword 		= $data['keyword'];
        $slider->photo 			= isset($data['photo']) ? $data['photo'] : '';
        $slider->description 	= isset($data['ck-description']) ? $data['ck-description'] : '';
        $slider->meta_description   = isset($data['meta-description']) ? $data['meta-description'] : '';
        $slider->content 		= isset($data['ck-content']) ? $data['ck-content'] : '';
        $slider->sort 			= isset($data['sort']) ? $data['sort'] : 1;
        $slider->status 		= (isset($data['status']) && $data['status'] == 'on') ? 1 : 0;
        $slider->user 			= Auth::guard('admin')->id();
        $slider->source 		= $data['source'];
        $slider->sort 	 		= 1;
        $slider->id_cat         = $data['id_cat'];
        $slider->lang           = isset($data['lang']) ? $data['lang'] : NULL;
        $slider->save();
        return $slider;
    }
}
