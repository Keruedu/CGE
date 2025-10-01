<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Meta_Size_Product extends Model
{
    protected $table = 'meta_size_product';
    public static function add_data($row_data){
    	$row = new Meta_Size_Product();
    	$row->sort = $row_data['data_add_sort'];
    	$row->id_product = $row_data['id_child'];
    	$row->code_size = $row_data['data_add_size'];
    	$row->stock = $row_data['data_add_stock'];
    	$row->status = $row_data['data_add_status'];
    	$row->save();
    }
}
