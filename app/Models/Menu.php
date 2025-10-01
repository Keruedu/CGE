<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $table = 'menu';
    public static function addData($data = []) {
        $slider = new Menu();
        $slider->sort 			= isset($data['sort']) ? $data['sort'] : 1;
        $slider->parent 		= isset($data['parent']) ? $data['parent'] : 0;
        $slider->name 			= isset($data['name']) ? $data['name'] : '';
        $slider->url 			= isset($data['url']) ? $data['url'] : '';
        $slider->type_url		= isset($data['type_url']) ? $data['type_url'] : '';
        $slider->attr_target 	= isset($data['attr_target']) ? $data['attr_target'] : '';
        $slider->status 		= (isset($data['status']) && $data['status'] == 'on') ? 1 : 0;
        $slider->save();
        return $slider;
    }
    public static function updateData($id, $data = []) {
        $slider = \App\Models\Menu::find($id);
        $slider->sort 			= isset($data['sort']) ? $data['sort'] : 1;
        $slider->parent 		= isset($data['parent']) ? $data['parent'] : 0;
        $slider->name 			= isset($data['name']) ? $data['name'] : '';
        $slider->url 			= isset($data['url']) ? $data['url'] : '';
        $slider->type_url		= isset($data['type_url']) ? $data['type_url'] : '';
        $slider->attr_target 	= isset($data['attr_target']) ? $data['attr_target'] : '';
        $slider->status 		= (isset($data['status']) && $data['status'] == 'on') ? 1 : 0;
        $slider->save();
        return $slider;
    }
    public static function store_update($id, $set_active){
    	$item = self::findOrFail($id);
    	$item->set_active = $set_active;
    	$item->save();
    	return true;
    }
    public static function update_sort($id, $param){
    	$item = self::findOrFail($id);
    	$item->sort = $param;
    	$item->save();
    	return true;
    }
}
