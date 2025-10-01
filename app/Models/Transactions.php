<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Auth;

class Transactions extends Model
{
    protected $table = 'transactions';
    public static function addData($data = []) {
        $slider = new Transactions();
        if(isset($data['value'])){$slider->value  = $data['value'];}
        if(isset($data['content'])){$slider->content  = $data['content'];}
        if(isset($data['description'])){$slider->description  = $data['description'];}
        if(isset($data['id_theme'])){$slider->id_theme  = $data['id_theme'];}
        if(isset($data['created_at'])){$slider->created_at  = $data['created_at'];}
        if(isset($data['status'])){$slider->status  = $data['status'];}
        if(isset($data['proccess'])){$slider->proccess  = $data['proccess'];}
        if(isset($data['note'])){$slider->note  = $data['note'];}
        if(isset($data['id_user'])){$slider->id_user = $data['id_user'];}
        $slider->save();
        return $slider;
    }

    public static function updateData($id, $data = []) {
        $slider = \App\Models\Transactions::find($id);
        if(isset($data['value'])){$slider->value  = $data['value'];}
        if(isset($data['content'])){$slider->content  = $data['content'];}
        if(isset($data['description'])){$slider->description  = $data['description'];}
        if(isset($data['id_theme'])){$slider->id_theme  = $data['id_theme'];}
        if(isset($data['created_at'])){$slider->created_at  = $data['created_at'];}
        if(isset($data['status'])){$slider->status  = $data['status'];}
        if(isset($data['proccess'])){$slider->proccess  = $data['proccess'];}
        if(isset($data['id_user'])){$slider->id_user = $data['id_user'];}
        if(isset($data['note'])){$slider->note  = $data['note'];}
        if(isset($data['status'])){$slider->status  = $data['status'];}
        $slider->save();
        return $slider;
    }
}

