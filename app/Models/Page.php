<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Auth;

class Page extends Model
{
    protected $table = 'page';
    public static function addData($data = []) {
        $slider = new Page();
        $slider->title 			= $data['title'];
        $slider->slug 			= $data['slug'];
        $slider->photo          = isset($data['photo']) ? $data['photo'] : '';
        $slider->keyword 		= $data['keyword'];
        $slider->description 	= isset($data['ck-description']) ? $data['ck-description'] : '';
        $slider->meta_description   = isset($data['meta-description']) ? $data['meta-description'] : '';
        $slider->content 		= isset($data['ck-content']) ? $data['ck-content'] : '';
        $slider->sort 			= isset($data['sort']) ? $data['sort'] : 1;
        $slider->status 		= (isset($data['status']) && $data['status'] == 'on') ? 1 : 0;
        $slider->user 			= Auth::guard('admin')->id();
        $slider->save();
        return $slider;
    }

    public static function updateData($id, $data = []) {
        $slider = \App\Models\Page::find($id);
        $slider->title 			= $data['title'];
        $slider->slug 			= $data['slug'];
        $slider->photo          = isset($data['photo']) ? $data['photo'] : '';
        $slider->keyword 		= $data['keyword'];
        $slider->description 	= isset($data['ck-description']) ? $data['ck-description'] : '';
        $slider->meta_description   = isset($data['meta-description']) ? $data['meta-description'] : '';
        $slider->content 		= isset($data['ck-content']) ? $data['ck-content'] : '';
        $slider->sort 			= isset($data['sort']) ? $data['sort'] : 1;
        $slider->status 		= (isset($data['status']) && $data['status'] == 'on') ? 1 : 0;
        $slider->user 			= Auth::guard('admin')->id();
        $slider->save();
        return $slider;
    }
}
