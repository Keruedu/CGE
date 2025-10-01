<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Courses;
use Illuminate\Http\Request;
use App\Http\Requests\Admin\Contact_Create_Request;
use App\Http\Requests\Admin\Contact_Update_Request;
use \App\Models\Contact;
use Auth;

class Contact_Controller extends Controller
{
    protected $view_index               = 'admin.page.contact.index';
    protected $view_create              = 'admin.page.contact.create';
    protected $view_edit                = 'admin.page.contact.edit';
    protected $route_index              = 'admin.contact.index';
    protected $route_back               = 'admin.contact.index';
    protected $route_edit             	= 'admin.contact.edit';
    protected $route_update             = 'admin.contact.update';
    protected $route_delete             = 'admin.contact.delete';
    protected $text_update_successfully	= 'Cập nhật thành công!';
    protected $text_update_fail			= 'Cập nhật thất bại!';
    protected $text_delete_successfully	= 'Xóa thành công!';
    protected $text_delete_fail			= 'Xóa thất bại!';
    protected $text_no_data 			= 'Dữ liệu không tồn tại!';
    protected $table                    = 'contact';

    public function __construct() {
        $this->middleware('auth:admin');
    }

    public function index(Request $request) {
        $data = \DB::table($this->table);
        if($request->get('status') !== null){
            $data = $data->where('status', $request->get('status'));
        }
        $data = $data->orderBy('id','desc')->get()->toArray();
        $courses = Courses::all();
        return view($this->view_index,[
            'route_index'               => $this->route_index,
        	'route_edit'				=> $this->route_edit,
        	'route_delete'				=> $this->route_delete,
            'data'                      => $data,
            'courses'                   => $courses
        ]);
    }

    public function edit_data($id) {
        $row = Contact::find($id);
        if (!is_null($row)) {
            return view($this->view_edit, [
            	'row' 			=> $row,
            	'route_update'	=>$this->route_update,
            	'route_index'	=> $this->route_index,
            ]);
        } else {
            return redirect()->back()->with('fail', $this->text_no_data);
        }
    }

    public function update_data(Contact_Update_Request $request, $id) {
    	try {
            $data = $request->all();
            $rs = Contact::updateData($id, $data);
            return redirect()->back()->with('success', $this->text_update_successfully);
        } catch (Exception $ex) {
            return redirect()->back()->with('fail', $this->text_update_fail);
        }
    }

    public function delete_data($id) {
        try {
            $item = Contact::find($id);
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
}
