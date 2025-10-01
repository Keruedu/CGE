<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User extends Model
{
	protected $table = 'users';
    public static function addData($data = []) {
        $slider = new User();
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
        $slider = \App\Models\User::find($id);
        $slider->name      = isset($data['name']) ? $data['name'] : '';
        $slider->email     = isset($data['email']) ? $data['email'] : '';
        $slider->password  = isset($data['password']) ? $data['password'] : '';
        $slider->phone     = isset($data['phone']) ? $data['phone'] : '';
        $slider->address   = isset($data['address']) ? $data['address'] : '';
        $slider->status    = (isset($data['status']) && $data['status'] == 'on') ? 1 : 0;
        if(isset($data['balance'])){
            if($data['balance'] != 0 && $data['balance'] != null){
                $balance_current   = $slider->balance;
                $slider->balance   = $balance_current + $data['balance'];
            }
        }
        $slider->save();
        return $slider;
    }
}
