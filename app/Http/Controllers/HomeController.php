<?php

namespace App\Http\Controllers;

use App\Models\Courses;
use App\Models\Meta;
use Illuminate\Http\Request;
use \App\Models\Contact;
use Cookie;
use Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Str;
use View;
use File;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        // $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function test_form(){
        return view('user.test-form');
    }
    public function trang_chu(){
        /*Banner Slider*/
        $list_banner_slider = \App\Models\Images::where("type", "banner-slider")->where("status",1)->orderBy("sort")->get()->toArray();
        $data_banner_slider = [];
        if(!empty($list_banner_slider)){
            foreach ($list_banner_slider as $value) {
                $data_banner_slider[] = [
                    "photo" => asset($value["photo"]),
                    "url" => $value["url"]
                ];
            }
        }
        /*Video Clip*/
        $list_video_clip = \App\Models\Images::where("type", "video-clip")->where("status",1)->orderBy("sort")->get()->toArray();
        $data_video_clip = [];
        if(!empty($list_video_clip)){
            foreach ($list_video_clip as $value) {
                $data_video_clip[] = [
                    "photo" => asset($value["photo"]),
                    "url" => $value["url"],
                    "title" => $value["title"],
                    "description" => $value["description"],
                    "content" => $value["content"],
                ];
            }
        }

        /*List Image*/
        $list_images_folder = [];
        foreach(File::glob(public_path('/uploads/ck/images/home_moitruong').'/*') as $path){
           $list_images_folder[] = str_replace(public_path(), '', $path);
        }
        // blog list
        $row = \App\Models\Cat_Post::where("slug", 'blog')->where("status",1)->first();
        $list_post = \App\Models\Post::where("id_cat", $row->id)->where("status",1);
        $list_post = $list_post->where("lang", Session::get('lang') ?? 'vi')->orderBy("created_at","desc")->get()->take(4);
        $data_post = [];
        if(!empty($list_post)){
            foreach ($list_post as $key => $value) {
                $data_post[$key] = [
                    "id" => $value['id'],
                    "title" => $value['title'],
                    "description" => $value['description'],
                    "photo" => $value['photo'] != null ? asset($value['photo']) : "",
                    "url" => asset($row->slug."/".$value["slug"].".html"),
                    "date" => date("d-m-Y H:i:s", strtotime($value['created_at']))
                ];
            }
        }
        $cources = Courses::all();
        $data = [
            "data_banner_slider"=>$data_banner_slider,
            "data_video_clip"=>$data_video_clip,
            "list_images_folder"=>array_reverse($list_images_folder),
            "blog_list" => $data_post,
            'courses' => $cources,
            'meta' => Meta::where('meta_id','trang_chu')->first()
        ];
        if(isset($_GET['json'])){
            return $data;
        }
        return view('web.page.trang_chu', ["data"=>$data]);
    }
    public function ve_chung_toi(){
        $data = [
            'meta' => Meta::where('meta_id','ve_chung_toi')->first()
        ];
        return view('web.page.ve_chung_toi', ["data"=>$data]);
    }
    public function tieng_trung_nguoi_lon(){
        $cources = Courses::all();
        $data = [
            'courses' => $cources,
            'meta' => Meta::where('meta_id','tieng_trung_nguoi_lon')->first()
        ];
        return view('web.page.tieng_trung_nguoi_lon',["data"=>$data]);
    }
    public function tieng_trung_tre_em(){
        $cources = Courses::all();
        $data = [
            'courses' => $cources,            
            'meta' => Meta::where('meta_id','tieng_trung_tre_em')->first()

        ];
        return view('web.page.tieng_trung_tre_em',["data"=>$data]);
    }
    public function moi_truong_hoc_tap(){
        /*Video Clip*/
        $list_video_clip = \App\Models\Images::where("type", "video-clip")->where("status",1)->orderBy("sort")->get()->toArray();
        $data_video_clip = [];
        if(!empty($list_video_clip)){
            foreach ($list_video_clip as $value) {
                $data_video_clip[] = [
                    "photo" => asset($value["photo"]),
                    "url" => $value["url"],
                    "title" => $value["title"],
                    "description" => $value["description"],
                    "content" => $value["content"],

                ];
            }
        }
        /*List Image*/
        $list_images_folder = [];
        foreach(File::glob(public_path('/uploads/ck/images/page_moitruong').'/*') as $path){
           $list_images_folder[] = str_replace(public_path(), '', $path);
        }
        $data = [
            "data_video_clip"=>$data_video_clip,
            "list_images_folder"=> array_reverse($list_images_folder),
            'meta' => Meta::where('meta_id','moi_truong_hoc_tap')->first()

        ];
        if(isset($_GET['json'])){
            return $data;
        }
        return view('web.page.moi_truong_hoc_tap', ["data"=>$data]);
    }
    public function lich_hoc(){
        // blog list
        $row = \App\Models\Cat_Post::where("slug", 'lich-hoc')->where("status",1)->first();
        $data_post = [];
        if (!empty($row)) {
            $list_post = \App\Models\Post::where("id_cat", $row->id)->where("status",1);
            $list_post = $list_post->where("lang", Session::get('lang') ?? 'vi')->orderBy("created_at","desc")->get()->take(4);
            if(!empty($list_post)){
                foreach ($list_post as $key => $value) {
                    $data_post[$key] = [
                        "id" => $value['id'],
                        "title" => $value['title'],
                        "description" => $value['description'],
                        "photo" => $value['photo'] != null ? asset($value['photo']) : "",
                        "url" => asset($row->slug."/".$value["slug"].".html"),
                        "date" => date("d-m-Y H:i:s", strtotime($value['created_at']))
                    ];
                }
            }
        }

        $data = [
            'courses' => Courses::all(),
            'blog_list' => $data_post,            
            'meta' => Meta::where('meta_id','lich_hoc')->first()

        ];
        return view('web.page.lich_hoc', ["data"=>$data]);
    }
    public function dang_ky_nhan_tu_van(){
        $data = [
            'meta' => Meta::where('meta_id','tu_van_khoa_hoc')->first()

        ];
        return view('web.page.dang_ky_nhan_tu_van', ["data"=>$data]);
    }
    public function lien_he(){
        $data = [
            'courses' => Courses::all(),
            'meta' => Meta::where('meta_id','lien_he')->first()

        ];
        return view('web.page.lien_he',["data"=>$data]);
    }

    public function home(){
        /*Banner Slider*/
        $list_banner_slider = \App\Models\Images::where("type", "banner-slider")->where("status",1)->orderBy("sort")->get()->toArray();
        $data_banner_slider = [];
        if(!empty($list_banner_slider)){
            foreach ($list_banner_slider as $value) {
                $data_banner_slider[] = [
                    "photo" => asset($value["photo"]),
                    "url" => $value["url"]
                ];
            }
        }
        /*Trang chủ: Danh mục sản phẩm*/
        $list_danhmucsanpham = \App\Models\Images::where("type", "home-danhmucsanpham")->where("status",1)->orderBy("sort")->get()->toArray();
        $data_danhmucsanpham = [];
        if(!empty($list_danhmucsanpham)){
            foreach ($list_danhmucsanpham as $value) {
                $data_danhmucsanpham[] = [
                    "photo" => asset($value["photo"]),
                    "content" => $value["content"],
                    "url" => $value["url"]
                ];
            }
        }
        /*Trang chủ: Chi tiết sản phẩm*/
        $list_chitietsanpham = \App\Models\Images::where("type", "home-chitietsanpham")->where("status",1)->orderBy("sort")->get()->toArray();
        $data_chitietsanpham = [];
        if(!empty($list_chitietsanpham)){
            foreach ($list_chitietsanpham as $value) {
                $data_chitietsanpham[] = [
                    "content" => $value["content"],
                    "photo" => asset($value["photo"]),
                    "url" => $value["url"]
                ];
            }
        }
        /*Trang chủ: Đối tác*/
        $list_doitac = \App\Models\Images::where("type", "home-doitac")->where("status",1)->orderBy("sort")->get()->toArray();
        $data_doitac = [];
        if(!empty($list_doitac)){
            foreach ($list_doitac as $value) {
                $data_doitac[] = [
                    "photo" => asset($value["photo"]),
                    "url" => $value["url"]
                ];
            }
        }

        /*Sản phẩm ưa thích*/
        $list_sp_uathich = \App\Models\Product::where("status",1)->where("sp_uathich",1)->get()->toArray();
        $data_sp_uathich = [];
        if(!empty($list_sp_uathich)){
            foreach ($list_sp_uathich as $key => $value) {
                $row_cat = \App\Models\Cat_Product::where("id", $value["id_cat"])->where("status",1)->first();
                if(empty($row_cat)){
                    continue;
                }
                if($value["type"] == 1){
                    $data_sp_uathich[$key] = [
                        "id" => $value['id'],
                        "title" => $value['title'],
                        "title_cat" => $row_cat->title,
                        "description" => $value['description'],
                        "photo" => $value['image'] != null ? asset($value['image']) : "",
                        "url" => asset($row_cat->slug."/".$value["slug"]),
                        "type" => 1,
                        "price"=>$value["price"],
                        "price_min"=>$value["price"],
                        "price_max"=>$value["price"],
                        "price_before"=>$value["price_before"],
                    ];
                }else{
                    $price_min = \App\Models\Product_Variant::where("id_sanpham_nhom", $value["id"])->where("status",1)->min("price");
                    $price_max = \App\Models\Product_Variant::where("id_sanpham_nhom", $value["id"])->where("status",1)->max("price");
                    $data_sp_uathich[$key] = [
                        "id" => $value['id'],
                        "title" => $value['title'],
                        "title_cat" => $row_cat->title,
                        "description" => $value['description'],
                        "photo" => $value['image'] != null ? asset($value['image']) : "",
                        "url" => asset($row_cat->slug."/".$value["slug"]),
                        "type" => 2,
                        "price"=>$value["price"],
                        "price_min"=>$price_min,
                        "price_max"=>$price_max,
                        "price_before"=>$value["price_before"]
                    ];
                }
            }
        }

        /*Sản phẩm: Tab*/
        $list_cat_product_tab = \App\Models\Cat_Product::select("id", "title","slug")->where("status_home",1)->where("status",1)->orderBy("sort")->get()->toArray();
        $data_cat_product_tab = [];
        if(!empty($list_cat_product_tab)){
            foreach ($list_cat_product_tab as $value) {
                $id_cat = $value["id"];
                $title_cat = $value["title"];
                $slug_cat = $value["slug"];

                $list_product_tab = \App\Models\Product::where("id_cat", $id_cat)->where("status", 1)->get()->toArray();
                $data_product_tab = [];
                if(!empty($list_product_tab)){
                    foreach ($list_product_tab as $key => $pro) {
                        if($pro["type"] == 1){
                            $data_product_tab[$key] = [
                                "id" => $pro['id'],
                                "title" => $pro['title'],
                                "title_cat" => $title_cat,
                                "description" => $pro['description'],
                                "photo" => $pro['image'] != null ? asset($pro['image']) : "",
                                "url" => asset($slug_cat."/".$pro["slug"]),
                                "type" => 1,
                                "price"=>$pro["price"],
                                "price_min"=>$pro["price"],
                                "price_max"=>$pro["price"],
                                "price_before"=>$pro["price_before"]
                            ];
                        }else{
                            $price_min = \App\Models\Product_Variant::where("id_sanpham_nhom", $pro["id"])->where("status",1)->min("price");
                            $price_max = \App\Models\Product_Variant::where("id_sanpham_nhom", $pro["id"])->where("status",1)->max("price");
                            $data_product_tab[$key] = [
                                "id" => $pro['id'],
                                "title" => $pro['title'],
                                "title_cat" => $title_cat,
                                "description" => $pro['description'],
                                "photo" => $pro['image'] != null ? asset($pro['image']) : "",
                                "url" => asset($slug_cat."/".$pro["slug"]),
                                "type" => 2,
                                "price"=>$pro["price"],
                                "price_min"=>$price_min,
                                "price_max"=>$price_max,
                                "price_before"=>$pro["price_before"]
                            ];
                        }
                    }
                }



                $data_cat_product_tab[] = [
                    "product_cat"=> [
                        "id_cat"=>$id_cat,
                        "title_cat"=>$title_cat
                    ],
                    "product" => $data_product_tab,
                ];
            }
        }

        $data = [
            "data_banner_slider"=>$data_banner_slider,
            "data_danhmucsanpham"=>$data_danhmucsanpham,
            "data_chitietsanpham"=>$data_chitietsanpham,
            "data_sp_uathich"=>$data_sp_uathich,
            "data_doitac"=>$data_doitac,
            "data_cat_product_tab"=>$data_cat_product_tab
        ];
        if(isset($_GET['json'])){
            return $data;
        }
        return view('web.page.home',["data"=>$data]);
    }
    public function contact(){
        /*Thông tin liên hệ*/
        $list_contact_info = \App\Models\Images::where("type", "contact-info")->where("status",1)->orderBy("sort")->get()->toArray();
        $data_contact_info = [];
        if(!empty($list_contact_info)){
            foreach ($list_contact_info as $value) {
                $data_contact_info[] = [
                    "content" => $value["content"],
                    "photo" => asset($value["photo"]),
                ];
            }
        }
        $data = [
            "data_contact_info"=>$data_contact_info
        ];
        if(isset($_GET['json'])){
            return $data;
        }
        return view('web.page.contact',['data'=>$data]);
    }
    public function submit_contact(Request $request){
        $data = $request->all();
        // if($data['fullname'] == ''){
        //     return redirect()->back()->with('fail', 'Bạn chưa nhập họ tên');
        // }
        // if($data['email'] == ''){
        //     return redirect()->back()->with('fail', 'Bạn chưa nhập Email');
        // }
        // if($data['phone'] == ''){
        //     return redirect()->back()->with('fail', 'Bạn chưa nhập Điện thoại');
        // }
        // if($data['content'] == ''){
        //     return redirect()->back()->with('fail', 'Bạn chưa nhập Nội dung');
        // }

        $html = "";
        $html .= '<table class="table">';
        $html .= '<tbody>';
        if(!empty($data)){
            foreach ($data as $key => $value) {
                switch ($key) {
                    case 'fullname':
                        $name = "Họ tên";
                        break;
                    case 'birthday':
                        $name = "Năm sinh";
                        break;
                    case 'gender':
                        $name = "Giới tính";
                        break;
                    case 'nickname':
                        $name = "Nickname";
                        break;
                    case 'school':
                        $name = "Tên các trường/ trung tâm/ cơ sở giáo dục bé đang theo học";
                        break;
                    case 'parent':
                        $name = "Họ và tên ba/mẹ";
                        break;
                    case 'course':
                        $name = "Khoá học";
                        break;
                    case 'phone':
                        $name = "Số điện thoại";
                        break;
                    case 'email':
                        $name = "Email";
                        break;
                    case 'content':
                        $name = "Nội dung cần tư vấn";
                        break;
                    default:
                        $name = "";
                        break;
                }
                $html .=  '<tr>';
                $html .=  '<td>'.$name.'</td>';
                $html .=  '<td>'.$value.'</td>';
                $html .=  '</tr>';
            }
        }
        $html .= '</tbody>';
        $html .= '</table>';
        $data['info_full'] = $html;
        Contact::addData($data);
        return redirect()->back()->with('success', 'Gửi thông tin thành công');
    }
    public function save_contact(Request $request){
        $data = $request->all();
        $html = "";
        $html .= '<table class="table">';
        $html .= '<tbody>';
        if(!empty($data)){
            foreach ($data as $key => $value) {
                switch ($key) {
                    case 'fullname':
                        $name = "Họ tên";
                        break;
                    case 'birthday':
                        $name = "Năm sinh";
                        break;
                    case 'gender':
                        $name = "Giới tính";
                        break;
                    case 'nickname':
                        $name = "Nickname";
                        break;
                    case 'school':
                        $name = "Tên các trường/ trung tâm/ cơ sở giáo dục bé đang theo học";
                        break;
                    case 'parent':
                        $name = "Họ và tên ba/mẹ";
                        break;
                    case 'phone':
                        $name = "Số điện thoại";
                        break;
                    case 'course':
                        $name = "Khoá học";
                        break;
                    case 'email':
                        $name = "Email";
                        break;
                    case 'content':
                        $name = "Nội dung cần tư vấn";
                        break;
                    case 'message':
                        $name = "Nội dung cần tư vấn";
                        break;
                    default:
                        $name = "";
                        break;
                }
                $html .=  '<tr>';
                $html .=  '<td>'.$name.'</td>';
                $html .=  '<td>'.$value.'</td>';
                $html .=  '</tr>';
            }
        }
        $html .= '</tbody>';
        $html .= '</table>';
        $data['info_full'] = $html;
        Contact::addData($data);
        return true;
    }
    public function page_detail($slug){
        $row = \App\Models\Page::where("slug", $slug)->where("status",1)->first();

        if(empty($row)){
            abort(404);
        }
        $detail_post = [
            "id" => $row->id,
            "title" => $row->title,
            "keyword" => $row->keyword,
            "description" => $row->description,
            "meta_description" => $row->meta_description,
            "content" => $row->content,
            "time" => date("d-m-Y H:i:s",strtotime($row->created_at))
        ];
        $breadcrumb = [
            ["title"=>"Trang chủ","link"=>asset("/")],
            ["title"=>$row->title,"link"=>null]
        ];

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
        $data = [
            "detail_post" => $detail_post,
            "breadcrumb" => $breadcrumb,
            "data_cat" => $data_cat
        ];
        if(isset($_GET['json'])){
            return $data;
        }
        return view('web.page.page-detail',["data"=>$data]);
    }
    public function post_all($slug_cat_post){
        $row = \App\Models\Cat_Post::where("slug", $slug_cat_post)->where("status",1)->first();
        if(empty($row)){
            abort(404);
        }
        $detail_cat_post = [
            "id" => $row->id,
            "title" => $row->title,
            "keyword" => $row->keyword,
            "description" => $row->description,
            "meta_description" => $row->meta_description,
            "content" => $row->content
        ];
        $list_post = \App\Models\Post::where("id_cat", $row->id)->where("status",1);
        if(Session::has('lang')){
            $_session_lang = Session::get('lang');
            $list_post = $list_post->where("lang", $_session_lang);
        }else{
            $list_post = $list_post->where('lang',"vi");
        }
        $list_post = $list_post->orderBy("created_at","desc")->paginate(9);
        /*Video Clip*/
        $list_video_clip = \App\Models\Images::where("type", "video-clip")->where("status",1)->orderBy("sort")->get();
        $data_video_clip = [];
        if(!empty($list_video_clip)){
            foreach ($list_video_clip as $value) {
                $data_video_clip[] = [
                    "photo" => asset($value["photo"]),
                    "url" => $value["url"],
                    "title" => $value["title"],
                    "description" => $value["description"],
                    "content" => $value["content"],
                ];
            }
        }
        $data_post = [];
        if(!empty($list_post)){
            foreach ($list_post as $key => $value) {
                $data_post[$key] = [
                    "id" => $value['id'],
                    "title" => $value['title'],
                    "description" => $value['description'],
                    "photo" => $value['photo'] != null ? asset($value['photo']) : "",
                    "url" => asset($row->slug."/".$value["slug"].".html"),
                    "date" => date("d-m-Y", strtotime($value['created_at']))
                ];
            }
        }
        $breadcrumb = [
            ["title"=>"Trang chủ","link"=>asset("/")],
            ["title"=>$row->title,"link"=>null]
        ];
        $data = [
            "detail_cat_post" => $detail_cat_post,
            "data_post" => $data_post,
            "list_post"=>$list_post,
            "breadcrumb" => $breadcrumb,
            'courses' => Courses::all(),
            "list_video_clip" =>$list_video_clip

        ];
        if(isset($_GET['json'])){
            dd($data);
        }
        return view('web.page.post',['data'=>$data]);
    }
    public function post_detail($slug_cat_post, $slug){
        $row_cat = \App\Models\Cat_Post::where("slug", $slug_cat_post)->where("status",1)->first();
        if(empty($row_cat)){
            abort(404);
        }
        $detail_cat_post = [
            "id" => $row_cat->id,
            "title" => $row_cat->title,
            "keyword" => $row_cat->keyword,
            "description" => $row_cat->description,
            "meta_description" => $row_cat->meta_description,
            "content" => $row_cat->content,
        ];

        $row_post = \App\Models\Post::where("slug", $slug)->where("id_cat", $row_cat->id)->first();
        if(empty($row_post)){
            abort(404);
        }
        $detail_post = [
            "id" => $row_post->id,
            "title" => $row_post->title,
            "keyword" => $row_post->keyword,
            "description" => $row_post->description,
            "meta_description" => $row_post->meta_description,
            "content" => $row_post->content,
            "time" => date("d-m-Y H:i:s",strtotime($row_post->created_at))
        ];
        $breadcrumb = [
            ["title"=>"Trang chủ","link"=>asset("/")],
            ["title"=>$row_cat->title,"link"=>asset($row_cat->slug.".html")],
            ["title"=>$row_post->title,"link"=>null],
        ];
        /*Tin tức liên quan*/
        $row_post_relative = \App\Models\Post::where("id_cat", $row_cat->id)->where("id","<>",$row_post->id)->get()->toArray();
        $data_post_relative = [];
        if(!empty($row_post_relative)){
            foreach ($row_post_relative as $key => $value) {
                $data_post_relative[$key] = [
                    "id" => $value['id'],
                    "title" => $value['title'],
                    "description" => $value['description'],
                    "photo" => $value['photo'] != null ? asset($value['photo']) : "",
                    "url" => asset($row_cat->slug."/".$value["slug"].".html")
                ];
            }
        }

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

        $data = [
            "detail_post" => $detail_post,
            "detail_cat_post" => $detail_cat_post,
            "data_post_relative" => $data_post_relative,
            "breadcrumb" => $breadcrumb,
            "data_cat" => $data_cat
        ];

        if(isset($_GET['json'])){
            return $data;
        }
        return view('web.page.post-detail',['data'=>$data]);
    }
}
