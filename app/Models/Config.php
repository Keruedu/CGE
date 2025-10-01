<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Config extends Model
{
    protected $table = 'config';
    public static function addData($data = []) {
        $slider = new Config();
        $slider->code 	= isset($data['code']) ? $data['code'] : '';
        $slider->name 	= isset($data['name']) ? $data['name'] : '';
        $slider->value  = isset($data['ck-content']) ? $data['ck-content'] : '';
        $slider->url 	= isset($data['url']) ? $data['url'] : '';
        $slider->photo 	= isset($data['photo']) ? $data['photo'] : '';
        $slider->status_photo   = (isset($data['status_photo']) && $data['status_photo'] == 'on') ? 1 : 0;
        $slider->save();
        return $slider;
    }

    public static function updateData($id, $data = []) {
        $slider = \App\Models\Config::find($id);
        $slider->code 	= isset($data['code']) ? $data['code'] : '';
        $slider->name 	= isset($data['name']) ? $data['name'] : '';
        $slider->value 	= isset($data['ck-content']) ? $data['ck-content'] : '';
        $slider->url    = isset($data['url']) ? $data['url'] : '';
        $slider->photo 	= isset($data['photo']) ? $data['photo'] : '';
        $slider->status_photo   = (isset($data['status_photo']) && $data['status_photo'] == 'on') ? 1 : 0;
        $slider->save();
        return $slider;
    }
}
