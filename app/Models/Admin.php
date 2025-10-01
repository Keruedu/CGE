<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    protected $table = 'admins';
    public static function addData($data = []) {
        $slider = new Admin();
        $slider->name      = isset($data['name']) ? $data['name'] : '';
        $slider->email     = isset($data['email']) ? $data['email'] : '';
        $slider->password  = isset($data['password']) ? $data['password'] : '';
        $slider->phone     = isset($data['phone']) ? $data['phone'] : '';
        $slider->address   = isset($data['address']) ? $data['address'] : '';
        $slider->status    = (isset($data['status']) && $data['status'] == 'on') ? 1 : 0;
        $slider->save();
        return $slider;
    }

    public static function updateData($id, $data = []) {
        $slider = \App\Models\Admin::find($id);
        $slider->name      = isset($data['name']) ? $data['name'] : '';
        $slider->email     = isset($data['email']) ? $data['email'] : '';
        $slider->password  = isset($data['password']) ? $data['password'] : '';
        $slider->phone     = isset($data['phone']) ? $data['phone'] : '';
        $slider->address   = isset($data['address']) ? $data['address'] : '';
        $slider->status    = (isset($data['status']) && $data['status'] == 'on') ? 1 : 0;
        $slider->save();
        return $slider;
    }
}
