<?php

namespace App\Http\ViewComposers;

use Illuminate\View\View;
use Illuminate\Http\Request;
use Auth;
use Cookie;

class IndexComposer {
    /**
     * The system repository implementation.
     *
     * @var NewletterRepository
     */
    //protected $newletter;

    /**
     * Create a new profile composer.
     * @return void
     */
    public function __construct(Request $request) {
        
    }

    /**
     * 
     * @param View $view
     */
    public function compose(View $view) {
        // $this->update_cart_product();
    	// Admin
    	if(Auth::guard('admin')->check()){
            $id_admin = Auth::guard('admin')->id();
            $row_admin = \App\Models\Admin::find($id_admin)->toArray();
            $view->with('row_admin', $row_admin);
        }
    	//End Admin

        // Get lang
        $current_lang = \Config::get('app.locale');
        $view->with('current_lang', $current_lang);

        // Get config
        $data_config = \App\Models\Config::all();
        $config_key = [];
        foreach ($data_config as $value) {
            $config_key[$value->code]['value'] = $value->value;
            $config_key[$value->code]['url'] = $value->url;
            if($value['status_photo'] == 1){
                $config_key[$value->code]['photo'] = $value->photo;
            }
        }
        $view->with('config_key', $config_key);

        // Menu
        $html_menu = '';
        $data_menu = \App\Models\Menu::where('parent',0)->where('status',1)->orderBy('sort')->get()->toArray();
        if(!empty($data_menu)){
            $html_menu .= '<ul>';
            foreach ($data_menu as $menu_1){
                $href = '';
                switch ($menu_1['type_url']) {
                    case 'no-select':
                        $href = "#";
                        break;
                    case 'cat-post':
                        $href = route('web.post_all',['alias_cat_post'=>$menu_1['url']]);
                        break;
                    case 'post':
                        $href = route('web.post_detail',['alias'=>$menu_1['url']]);
                        break;
                    case 'page':
                        $href = route('web.page_detail',['alias'=>$menu_1['url']]);
                        break;
                    case 'other':
                        $href = $menu_1['url'];
                        break;
                    default:
                        $href = "#";
                        break;
                }

                $html_menu .= '<li>';
                $html_menu .= '<a href="'.$href.'">'.$menu_1['name'].'</a>';

                $data_menu_2 = \App\Models\Menu::where('parent',$menu_1['id'])->where('status',1)->orderBy('sort')->get()->toArray();
                if(!empty($data_menu_2)){
                    $html_menu .= '<ul>';
                    foreach ($data_menu_2 as $menu_2) {
                        $href = '';
                        switch ($menu_2['type_url']) {
                            case 'no-select':
                                $href = "#";
                                break;
                            case 'cat-post':
                                $href = route('web.post_all',['alias_cat_post'=>$menu_2['url']]);
                                break;
                            case 'post':
                                $href = route('web.post_detail',['alias'=>$menu_2['url']]);
                                break;
                            case 'page':
                                $href = route('web.page_detail',['alias'=>$menu_2['url']]);
                                break;
                            case 'other':
                                $href = $menu_2['url'];
                                break;
                            default:
                                $href = "#";
                                break;
                        }

                        $html_menu .= '<li>';
                        $html_menu .= '<a href="'.$href.'">'.$menu_2['name'].'</a>';
                        $html_menu .= '</li>';
                    }
                    $html_menu .= '</ul>';
                }
                $html_menu .= '</li>';
            }
            $html_menu .= '</ul>';
        }
        $view->with('html_menu', $html_menu);

        /*Header: Đặc điểm*/
        $slider_dacdiem = \App\Models\Images::where("type","header-dac-diem")->where("status", 1)->orderBy("sort")->get()->toArray();
        $view->with('slider_dacdiem', $slider_dacdiem);

        /*Tin tức mới nhất*/
        $news_latest = \App\Models\Post::select("id","title","slug","photo","id_cat")->where("status", 1)->limit(5)->orderBy("id","desc")->get()->toArray();
        $data_post = [];
        if(!empty($news_latest)){
            foreach ($news_latest as $key => $value) {
                $row_cat_post = \App\Models\Cat_Post::where("id", $value["id_cat"])->where("status",1)->first();
                if(empty($row_cat_post)){
                    continue;
                }
                $data_post[$key] = [
                    "id" => $value['id'],
                    "title" => $value['title'],
                    "photo" => $value['photo'] != null ? asset($value['photo']) : "",
                    "url" => asset($row_cat_post->slug."/".$value["slug"].".html")
                ];
            }
        }
        $view->with('footer_data_post', $data_post);

        /*Danh mục sản phẩm*/
        $row_cat = \App\Models\Cat_Product::where("parent",0)->where("status",1)->get()->toArray();
        $data_cat = [];
        if(!empty($row_cat)){
            $sum_pro = 0;
            foreach ($row_cat as $key => $value) {
                $sum_pro = 0;
                $row_cat_child = \App\Models\Cat_Product::where("parent",$value['id'])->where("status",1)->get()->toArray();
                $data_cat_child = [];
                if(!empty($row_cat_child)){
                    foreach ($row_cat_child as $key_child => $value_child) {
                        $count_pro = \App\Models\Product::where("id_cat", $value_child["id"])->where("status",1)->count();
                        $data_cat_child[] = [
                            "id"=> $value_child["id"],
                            "title"=> $value_child["title"],
                            "url"=> asset($value_child["slug"]),
                            "count" => $count_pro
                        ];
                        $sum_pro += $count_pro;
                    }
                }else{
                    $count_pro = \App\Models\Product::where("id_cat", $value['id'])->where("status",1)->count();
                    $sum_pro += $count_pro;
                }
                $data_cat[] = [
                    "id"=> $value["id"],
                    "title"=> $value["title"],
                    "url"=> asset($value["slug"]),
                    "count" => $sum_pro,
                    "child" => $data_cat_child
                ];
            }
        }
        $view->with('view_data_cat', $data_cat);
    }
}
