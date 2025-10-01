<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bills extends Model
{
    protected $table = 'bills';
    public static function updateData($id, $data = []) {
        $slider = \App\Models\Bills::find($id);
        $slider->status = isset($data['status']) ? $data['status'] : 0;
        $slider->save();
        return $slider;
    }
}
