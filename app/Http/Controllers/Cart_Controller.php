<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Cookie;
use Auth;
use Str;

class Cart_Controller extends Controller
{
    public function add_to_cart_product(Request $request){
        $id                 = $request->get('id');
        $id_variant         = $request->get('id_variant');
        $amount             = $request->get('amount');

        $item_product = ['id'=>$id,'id_variant'=>$id_variant,'amount'=>$amount];
        $array_cart_product = [];

        if(Auth::guard('web')->check()){
            // $id_user = Auth::guard('web')->id();
            // $this->check_user_add_to_cart($id_user);
            // $data_add_to_cart = \App\Models\Meta_User_Add_To_Cart::where('id_user',$id_user)->first()->add_to_cart;
            // if($data_add_to_cart !== null){
            //     $json_cart_product = $data_add_to_cart;
            //     $array_cart_product = json_decode($json_cart_product, 1);
            //     $check = 0;
            //     foreach ($array_cart_product as $key => $value) {
            //         if($value['id'] == $id && $value['variant_size'] == $variant_size && $value['variant_color'] == $variant_color){
            //             $check = 1;
            //             $array_cart_product[$key]['amount'] += $amount;
            //         }
            //     }
            //     if($check == 0){
            //         $array_cart_product[] = $item_product;
            //     }
            //     $json_cart_product = json_encode($array_cart_product);
            //     // Update
            //     $item = \App\Models\Meta_User_Add_To_Cart::where('id_user',$id_user)->first();
            //     $item->add_to_cart = $json_cart_product;
            //     $item->save();
            // }else{
            //     $array_cart_product[] = $item_product;
            //     $json_cart_product = json_encode($array_cart_product);
            //     // Update
            //     $item = \App\Models\Meta_User_Add_To_Cart::where('id_user',$id_user)->first();
            //     $item->add_to_cart = $json_cart_product;
            //     $item->save();
            // }
        }else{
            if(Cookie::get('cart_product') !== null){
                $json_cart_product = Cookie::get('cart_product');
                $array_cart_product = json_decode($json_cart_product, 1);
                $check = 0;
                foreach ($array_cart_product as $key => $value) {
                    if($value['id'] == $id && $value['id_variant'] == $id_variant){
                        $check = 1;
                        $array_cart_product[$key]['amount'] += $amount;
                    }
                }
                if($check == 0){
                    $array_cart_product[] = $item_product;
                }
                $json_cart_product = json_encode($array_cart_product);
                Cookie::queue('cart_product', $json_cart_product, 86400*30);
            }else{
                $array_cart_product[] = $item_product;
                $json_cart_product = json_encode($array_cart_product);
                Cookie::queue('cart_product', $json_cart_product, 86400*30);
            }
        }
        return true;
    }
    public function delete_cart_product(Request $request){
    	$id = $request->get('id');
        $id_variant = $request->get('id_variant');

        $array_cart_product = [];
        if(Auth::guard('web')->check()){

        }else{
            if(Cookie::get('cart_product') !== null){
                $json_cart_product = Cookie::get('cart_product');
                $array_cart_product = json_decode($json_cart_product, 1);
                foreach ($array_cart_product as $key => $value) {
                    if($value['id'] == $id && $value['id_variant'] == $id_variant){
                         unset($array_cart_product[$key]);
                    }
                }
                $array_cart_product = array_values($array_cart_product);
                $json_cart_product = json_encode($array_cart_product);
                Cookie::queue('cart_product', $json_cart_product, 86400*30);
            }
        }
        return true;
    }
    public function delete_all_cart_product(){
        if(Auth::guard('web')->check()){
            // $id_user = Auth::guard('web')->id();
            // $this->check_user_add_to_cart($id_user);
            // $data_add_to_cart = \App\Models\Meta_User_Add_To_Cart::where('id_user',$id_user)->first()->add_to_cart;
            // // Update
            // $item = \App\Models\Meta_User_Add_To_Cart::where('id_user',$id_user)->first();
            // $item->add_to_cart = NULL;
            // $item->save();
        }else{
            Cookie::queue('cart_product', '0', -1);
        }
    	return true;
    }
    public function edit_cart_product(Request $request){
    	$id                 = $request->get('id');
        $id_variant         = $request->get('id_variant');
        $amount             = $request->get('amount');

        $array_cart_product = [];
        if(Auth::guard('web')->check()){
            // $id_user = Auth::guard('web')->id();
            // $this->check_user_add_to_cart($id_user);
            // $data_add_to_cart = \App\Models\Meta_User_Add_To_Cart::where('id_user',$id_user)->first()->add_to_cart;

            // if($data_add_to_cart !== null){
            //     $json_cart_product = $data_add_to_cart;
            //     $array_cart_product = json_decode($json_cart_product, 1);
            //     foreach ($array_cart_product as $key => $value) {
            //         if($value['id'] == $id && $value['variant_size'] == $variant_size && $value['variant_color'] == $variant_color){
            //             $array_cart_product[$key]['amount'] = $amount;
            //         }
            //     }
            //     $json_cart_product = json_encode($array_cart_product);
            //     // Update
            //     $item = \App\Models\Meta_User_Add_To_Cart::where('id_user',$id_user)->first();
            //     $item->add_to_cart = $json_cart_product;
            //     $item->save();
            // }
        }else{
            if(Cookie::get('cart_product') !== null){
                $json_cart_product = Cookie::get('cart_product');
                $array_cart_product = json_decode($json_cart_product, 1);
                foreach ($array_cart_product as $key => $value) {
                    if($value['id'] == $id && $value['id_variant'] == $id_variant){
                        $array_cart_product[$key]['amount'] = $amount;
                    }
                }
                $json_cart_product = json_encode($array_cart_product);
                Cookie::queue('cart_product', $json_cart_product, 86400*30);
            }
        }
        return true;
    }
    public function order_cart_product(Request $request){
    	$array_cart_product = [];
        if(Auth::guard('web')->check()){
            
        }else{
            if(Cookie::get('cart_product') !== null){
                $json_cart_product = Cookie::get('cart_product');
                $array_cart_product = json_decode($json_cart_product, 1);

                $array_id       = [];
                $price_total    = 0;
                $code_bill      = date('Ymd') . '-' . Str::random(6);

                foreach ($array_cart_product as $key => $value) {
                    $id                 = $value['id'];
                    $id_variant         = $value['id_variant'];
                    $amount             = ($value['amount'] == null || $value['amount'] == '') ? 0 : $value['amount'];

                    if($id_variant == 0){
                        $row = \App\Models\Product::where("id", $id)->where("status", 1)->first();
                        if(!empty($row)){
                            $price = ($row->price == null || $row->price == '') ? 0 : $row->price;
                            $price_before = ($row->price_before == null || $row->price_before == '') ? 0 : $row->price_before;
                            $image = $row->image;
                            $title = $row->title;

                            $price_total += $price * $amount;

                            /*Save Bill Detail*/
                            $item                       = new \App\Models\Bill_Details;
                            $item->code_bill            = $code_bill;
                            $item->id_product           = $id;
                            $item->id_product_variant   = 0;
                            $item->quantity             = $amount;
                            $item->price                = $price;
                            $item->price_before         = $price_before;
                            $item->price_total          = $price * $amount;
                            $item->id_user              = 0;
                            $item->photo                = $row->image;
                            $item->title                = $row->title;
                            $item->variant              = NULL;

                            $item->save();
                        }
                    }else{
                        $row = \App\Models\Product::where("id", $id)->where("status", 1)->first();
                        $row_variant = \App\Models\Product_Variant::where("id", $id_variant)->where("status", 1)->first();
                        if(!empty($row) && !empty($row_variant)){

                            $price = ($row_variant->price == null || $row_variant->price == '') ? 0 : $row_variant->price;
                            $price_before = ($row_variant->price_before == null || $row_variant->price_before == '') ? 0 : $row_variant->price_before;
                            $image = $row->image;
                            $title = $row->title;
                            /*Format Variant*/
                            $key_variant = $row_variant->code_variant_key;
                            $value_variant = $row_variant->code_variant_value;

                            $arr_key_variant = explode("|",$key_variant);
                            $arr_value_variant = explode("|",$value_variant);

                            $data_variant = [];
                            $data_variant_name = [];

                            if(!empty($arr_key_variant)){
                                foreach($arr_key_variant as $key => $item){
                                    $data_variant[$arr_key_variant[$key]] = $arr_value_variant[$key];
                                    $data_variant_name[id_name__product_key_variant($arr_key_variant[$key])] = id_name__product_value_variant($arr_value_variant[$key]);
                                }
                            }

                            $price_total += $price * $amount;

                            /*Save Bill Detail*/
                            $item                       = new \App\Models\Bill_Details;
                            $item->code_bill            = $code_bill;
                            $item->id_product           = $id;
                            $item->id_product_variant   = $id_variant;
                            $item->quantity             = $amount;
                            $item->price                = $price;
                            $item->price_before         = $price_before;
                            $item->price_total          = $price * $amount;
                            $item->id_user              = 0;
                            $item->photo                = $row->image;
                            $item->title                = $row->title;
                            $item->variant              = json_encode($data_variant);
                            $item->variant_name         = json_encode($data_variant_name);

                            $item->save();
                        }
                    }

                }
                // Save Bill
                $item               = new \App\Models\Bills;
                $item->code         = $code_bill;
                $item->status       = 1;
                $item->fullname     = $request->get('fullname');
                $item->phone        = $request->get('phone');
                $item->address      = $request->get('address');
                $item->email        = $request->get('email');
                $item->total        = $price_total;
                $item->note         = $request->get('note');
                $item->date_order   = date("Y-m-d H:i:s");
                $item->save();
                Cookie::queue('cart_product', '0', -1);
            }
        }
        return true;
    }
    public function cart_product(Request $request){
        if(Auth::guard('web')->check()){
            $id_user = Auth::guard('web')->id();
            $this->check_user_add_to_cart($id_user);
            $data_add_to_cart = \App\Models\Meta_User_Add_To_Cart::where('id_user',$id_user)->first()->add_to_cart;
            if ($data_add_to_cart !== null) {
                $json_cart_product = $data_add_to_cart;
                $array_cart_product = json_decode($json_cart_product, 1);
                dd($array_cart_product);
            }
            else{
                dd('Không có sản phẩm trong giỏ hàng!');
            }
        }else{
            if (Cookie::get('cart_product') !== null) {
                $json_cart_product = Cookie::get('cart_product');
                $array_cart_product = json_decode($json_cart_product, 1);
                dd($array_cart_product);
            }
            else{
                dd('Không có sản phẩm trong giỏ hàng!');
            }
        }
    }
    public static function check_user_add_to_cart($id){
        $row = \App\Models\Meta_User_Add_To_Cart::where('id',$id)->first();
        if(empty($row)){
            $item = new \App\Models\Meta_User_Add_To_Cart;
            $item->id_user = $id;
            $item->save();
        }
        return true;
    }
}