<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GiatriThuoctinh extends Model
{
    protected $table = 'sanpham_giatri_thuoctinh';

    public static function addData($data = []) {
        $slider = new GiatriThuoctinh();
        $slider->code 			= isset($data['code']) ? $data['code'] : "";
        $slider->name 			= isset($data['name']) ? $data['name'] : "";
        $slider->sort 			= isset($data['sort']) ? $data['sort'] : 1;
        $slider->status 		= (isset($data['status']) && $data['status'] == 'on') ? 1 : 0;
        $slider->save();
        return $slider;
    }

    public static function updateData($id, $data = []) {
        $slider = \App\Models\GiatriThuoctinh::find($id);
        $slider->name 			= isset($data['name']) ? $data['name'] : "";
        $slider->sort 			= isset($data['sort']) ? $data['sort'] : 1;
        $slider->status 		= (isset($data['status']) && $data['status'] == 'on') ? 1 : 0;
        $slider->save();
        return $slider;
    }
}
