<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    protected $table = 'contact';
    public static function addData($data = []) {
        $slider = new Contact();
       	$slider->fullname 	= isset($data['fullname']) ? $data['fullname'] : '';
        $slider->email 		= isset($data['email']) ? $data['email'] : '';
        $slider->phone 		= isset($data['phone']) ? $data['phone'] : '';
        $slider->content    = isset($data['content']) ? $data['content'] : '';
        $slider->course    = isset($data['course']) ? $data['course'] : '';
        $slider->info_full 	= isset($data['info_full']) ? $data['info_full'] : '';
        $slider->status 	= 0;
        $slider->save();
        return $slider;
    }

    public static function updateData($id, $data = []) {
        $slider = \App\Models\Contact::find($id);
        $slider->status = (isset($data['status']) && $data['status'] == 'on') ? 1 : 0;
        $slider->save();
        return $slider;
    }
}
