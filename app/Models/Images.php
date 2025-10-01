<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Auth;

class Images extends Model
{
    protected $table = 'images';
    public static function addData($data = []) {
        $slider = new Images();
        $slider->title          = $data['title'];
        $slider->photo          = isset($data['photo']) ? $data['photo'] : '';
        $slider->description    = isset($data['ck-description']) ? $data['ck-description'] : '';
        $slider->content        = isset($data['ck-content']) ? $data['ck-content'] : '';
        $slider->sort           = isset($data['sort']) ? $data['sort'] : 1;
        $slider->type           = isset($data['type']) ? $data['type'] : '';
        $slider->status         = (isset($data['status']) && $data['status'] == 'on') ? 1 : 0;
        $slider->url            = isset($data['url']) ? $data['url'] : '';
        $slider->user           = Auth::guard('admin')->id();
        $slider->save();
        return $slider;
    }

    public static function updateData($id, $data = []) {
        $slider = \App\Models\Images::find($id);
        $slider->title          = $data['title'];
        $slider->photo          = isset($data['photo']) ? $data['photo'] : '';
        $slider->description    = isset($data['ck-description']) ? $data['ck-description'] : '';
        $slider->content        = isset($data['ck-content']) ? $data['ck-content'] : '';
        $slider->sort           = isset($data['sort']) ? $data['sort'] : 1;
        $slider->type           = isset($data['type']) ? $data['type'] : '';
        $slider->status         = (isset($data['status']) && $data['status'] == 'on') ? 1 : 0;
        $slider->url            = isset($data['url']) ? $data['url'] : '';
        $slider->user           = Auth::guard('admin')->id();
        $slider->save();
        return $slider;
    }
}
