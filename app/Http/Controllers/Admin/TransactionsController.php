<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
// use App\Http\Requests\Admin\Transactions_Create_Request;
// use App\Http\Requests\Admin\Transactions_Update_Request;
use App\Http\Controllers\Admin\HomeController;
use \App\Models\Transactions;
use Image;
use File;
use Auth;
use Str;

class TransactionsController extends Controller
{
    protected $view_index               = 'admin.page.transactions.index';
    protected $view_create              = 'admin.page.transactions.create';
    protected $view_edit                = 'admin.page.transactions.edit';
    protected $route_index              = 'admin.transactions.index';
    protected $route_back               = 'admin.transactions.index';
    protected $route_create             = 'admin.transactions.create';
    protected $route_store              = 'admin.transactions.store';
    protected $route_edit               = 'admin.transactions.edit';
    protected $route_update             = 'admin.transactions.update';
    protected $route_delete             = 'admin.transactions.delete';
    protected $route_update_status_ajax = 'admin.transactions.ajax_update_status';
    protected $route_update_sort_ajax   = 'admin.transactions.ajax_update_sort';
    protected $dir_upload               = 'uploads/transactions/';
    protected $text_create_successfully = 'Tạo mới thành công!';
    protected $text_create_fail         = 'Tạo mới thất bại!';
    protected $text_update_successfully = 'Cập nhật thành công!';
    protected $text_update_fail         = 'Cập nhật thất bại!';
    protected $text_delete_successfully = 'Xóa thành công!';
    protected $text_delete_fail         = 'Xóa thất bại!';
    protected $text_no_data             = 'Dữ liệu không tồn tại!';
    protected $table                    = 'transactions';

    public function __construct() {
        $this->middleware('auth:admin');
    }

    public function index(Request $request) {
        $data = \App\Models\Transactions::where('id','>',0);
        if($request->get('status') !== null){
            $data = $data->where('status', $request->get('status'));
        }
        if($request->get('proccess') !== null){
            $data = $data->where('proccess', $request->get('proccess'));
        }
        $data = $data->orderBy('id','desc')->get()->toArray();
        return view($this->view_index,[
            'route_index'               => $this->route_index,
            'route_create'              => $this->route_create,
            'route_edit'                => $this->route_edit,
            'route_delete'              => $this->route_delete,
            // 'route_update_sort_ajax'    =>$this->route_update_sort_ajax,
            // 'route_update_status_ajax'  => $this->route_update_status_ajax,
            'data'                      => $data,
        ]);
    }

    public function create_data() {
        return view($this->view_create, [
            'route_store'   => $this->route_store,
            'route_index'   => $this->route_index
        ]);
    }

    public function store_data(Request $request) {
        try {
            $data = $request->all();
            $email_user = $data['email_user'];
            $row_user = \App\Models\User::where('email', $email_user)->first();
            if(!empty($row_user)){
                $data['id_user'] = $row_user->id;
            }else{
                return redirect()->back()->with('fail', "User không tồn tại");
            }
            $rs = \App\Models\Transactions::addData($data);
            return redirect()->back()->with('success', $this->text_create_successfully);
        } catch (Exception $ex) {
            return redirect()->back()->with('fail', $this->text_create_fail);
        }
    }

    public function edit_data($id) {
        $row = Transactions::find($id);
        if (!is_null($row)) {
            return view($this->view_edit, [
                'row'                   => $row,
                'route_update'          => $this->route_update,
                'route_index'           => $this->route_index
            ]);
        } else {
            return redirect()->back()->with('fail', $this->text_no_data);
        }
    }

    public function update_data(Request $request, $id) {
        try {
            $data = $request->all();
            $rs = Transactions::updateData($id, $data);
            return redirect()->back()->with('success', $this->text_update_successfully);
        } catch (Exception $ex) {
            return redirect()->back()->with('fail', $this->text_update_fail);
        }
    }

    public function delete_data($id) {
        try {
            $item = Transactions::find($id);
            if (!is_null($item)) {
                $item->delete();
                return redirect()->back()->with('success', $this->text_delete_successfully);
            } else {
                return redirect()->back()->with('danger', $this->text_delete_fail);
            }
        } catch (Exception $ex) {
            return redirect()->back()->with('danger', $this->text_delete_fail);
        }
    }

    // public function ajax_update_status($id) {
    //     try {
    //         $item = Transactions::find($id);
    //         if ($item->status == 1) {
    //             $item->status = 0;
    //             $item->save();
    //         } else {
    //             $item->status = 1;
    //             $item->save();
    //         }
    //         return ['status'=>'true','message'=>$this->text_update_successfully];
    //     } catch (Exception $ex) {
    //         return ['status'=>'false','message'=>$this->text_update_fail];
    //     }
    // }
    // public function ajax_update_sort(Request $request, $id) {
    //     try {
    //         $item = \App\Models\Transactions::find($id);
    //         $item->sort = $request->get('sort');
    //         $item->save();
    //         return ['status'=>'true','message'=>$this->text_update_successfully];
    //     } catch (Exception $ex) {
    //         return ['status'=>'false','message'=>$this->text_update_fail];
    //     }
    // }
}
