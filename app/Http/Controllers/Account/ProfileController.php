<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use DB;
use App\Http\Requests\Admin\Product_Create_Request;
use App\Http\Controllers\Admin\HomeController;
use Image;
use File;
use Str;

class ProfileController extends Controller
{
    public function __construct() {
        $this->middleware('auth');
    }
    public function index(){
    	return view('account.page.profile');
    }
    public function coin(){
        $data = DB::table('transactions')->where('id_user',Auth::user()->id)->where('status', 1)->get();
    	return view('account.page.coin',['data'=>$data]);
    }
    public function transactions(){
        $data = DB::table('transactions')->where('id_user',Auth::user()->id)->get();
    	return view('account.page.transactions',['data'=>$data]);
    }
    public function themes(){
        $id_user = Auth::user(0)->id;
        $data_product = DB::table('product')->where('user',$id_user)->get();

        $html_cat_product = "";
        $data_cat_product = \App\Models\Cat_Product::where('parent',0)->orderBy('sort')->get()->toArray();
        foreach ($data_cat_product as $value) {
            $html_cat_product .= '<div class="checkbox">';
            $html_cat_product .= '<label>';
            $html_cat_product .= '<input type="radio" name="arr_cat[]" value="'.$value['id'].'"> '.$value['title'];
            $html_cat_product .= '</label>';
            $html_cat_product .= '</div>';

            $id = $value['id'];
            $data_cat_product_child = \App\Models\Cat_Product::where('parent',$id)->orderBy('sort')->get()->toArray();
            foreach ($data_cat_product_child as $value_child) {
                $html_cat_product .= '<div class="checkbox">';
                $html_cat_product .= '<label>';
                $html_cat_product .= '<input type="radio" name="arr_cat[]" value="'.$value_child['id'].'"> |-- '.$value_child['title'];
                $html_cat_product .= '</label>';
                $html_cat_product .= '</div>';
            }
        }

    	return view('account.page.themes',['data_product'=>$data_product,'html_cat_product'=> $html_cat_product,]);
    }
    public function themes_post(Product_Create_Request $request){
        try {
            $data = $request->all();
            // Check unique
            $check_unique = HomeController::check_unique($data['title'],$data['slug']);
            if($check_unique[0] == false){
                return redirect()->route($this->route_index)->with('fail',$check_unique[1]);
            }
            $dir_upload = "uploads/product/".Auth::user()->id."/";
            if ($request->hasFile('photo')) {
                $file = $request->file('photo');
                $name_random = time() . Str::random(12);
                $filename = $name_random . '.' . $file->getClientOriginalExtension();
                $path = $dir_upload . $filename;
                if (!File::exists($dir_upload)) {
                    File::makeDirectory($dir_upload, $mode = 0777, true, true);
                }
                Image::make($file)->save($path);
                $data['photo'] = $path;
            }else{
                $data['photo'] = 'style/admin/img/image_placeholder.jpg';
            }
            $rs = \App\Models\Product::addData_user($data);
            $row = \App\Models\Product::where('slug',$data['slug'])->first();
            // Meta Product
            if(!empty($data['arr_cat'])){
                \App\Models\Meta_Cat_Product::where('id_product', $row->id)->delete();
                foreach ($data['arr_cat'] as $value) {
                    \App\Models\Meta_Cat_Product::addData($value, $row->id);
                }
            }
            $text = "";
            $text .= "<code>" . "<br>";
            $text .= "-----User Upload Theme-----" . "<br>";
            $text .= "User " . Auth::user()->email . " vừa Upload Theme " . $data['title'];
            $text .= "</code>";
            log_trans($text);
            return redirect()->back()->with('success', "Upload thành công. Theme của bạn đang chờ duyệt");
        } catch (Exception $ex) {
            return redirect()->back()->with('fail', "Lỗi");
        }
    }
    public function themes_delete($id){
        $row = DB::table('product')->where('user',Auth::user()->id)->where('id',$id)->first();
        if(empty($row)){abort(404);}
        DB::table('product')->where('user',Auth::user()->id)->where('id',$id)->delete();

        $text = "";
        $text .= "<code>" . "<br>";
        $text .= "-----User Delete Theme-----" . "<br>";
        $text .= "User " . Auth::user()->email . " vừa Delete Theme " . $row->title;
        $text .= "</code>";
        log_trans($text);

        return redirect()->back()->with('success', "Xóa Theme Thành công!");
    }
    public function download(){
        $data = DB::table('transactions')->where('id_user',Auth::user()->id)->where('status', 3)->get();
    	return view('account.page.download',['data'=>$data]);
    }
    public function widthdraw(){
        $data = DB::table('transactions')->where('id_user',Auth::user()->id)->where('status', 2)->get();
    	return view('account.page.widthdraw',['data'=>$data]);
    }
    public function request_widthdraw(Request $request){
        $data= $request->all();
        $gate = $data['gate'];
        $value = $data['value'];
        DB::table('transactions')->insert([
            'value'=>$value,
            'content'=>"Rút qua ". $gate,
            'status'=>2,
            'proccess'=>2,
            'id_user'=>Auth::user()->id,
            'created_at'=>date('Y-m-d H:i:s')
        ]);
        $text = "";
        $text .= "<code>" . "<br>";
        $text .= "-----User yêu cầu Rút tiền-----" . "<br>";
        $text .= "Số dư trước giao dịch: " . number_format(Auth::user()->balance) . "<br>";
        $text .= "User " . Auth::user()->email . " vừa yêu cầu rút  " . number_format($data['value']) . " qua " . $gate = $data['gate'];
        $text .= "</code>";
        log_trans($text);
        return redirect()->back()->with('success','Đã gửi yêu cầu rút tiền.');
    }
    public function post_buy_theme(Request $request){
        $data = $request->all();
        // Tạo giao dịch
        DB::table('transactions')->insert([
            'value'=>$data['price'],
            'content'=>'Mua Theme',
            'description'=>$data['title'],
            'id_theme'=>$data['id_theme'],
            'created_at'=>date('Y-m-d H:i:s'),
            'updated_at'=>date('Y-m-d H:i:s'),
            'status'=>3,
            'id_user'=>Auth::user()->id,
            'note'=>'',
        ]);
        //Trừ tiền
        $so_du_hien_tai = Auth::user()->balance;
        $gia_theme = $data['price'];
        $so_du = $so_du_hien_tai - $gia_theme;
        \DB::table('users')->where('id', Auth::user()->id)->update(['balance'=>$so_du]);
        //Lưu log
        $text = "<code>" . "<br>";
        $text .= "-----Mua Theme-----" . "<br>";
        $text .= "User mua: " . Auth::user()->email . "<br>";
        $text .= "Tên Theme: " . $data['title'] . "<br>";
        $text .= "ID Theme: " . $data['id_theme'] . "<br>";
        $text .= "Số dư trước giao dịch: " .number_format(Auth::user()->balance) . "<br>";
        $text .= "Giá Theme: " . number_format($data['price']) . "<br>";
        $text .= "Số dư: " . number_format($so_du);
        $text .= "</code>";
        log_trans($text);
        return redirect()->route('account.download');
    }
}