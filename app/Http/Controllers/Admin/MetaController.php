<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Meta_Update_Request;
use Illuminate\Http\Request;
use App\Models\Meta;

class MetaController extends Controller
{
    //
    public function index() {
        $meta = Meta::all();
        return view('admin.page.meta.index', ['meta' => $meta]);
    }
    public function edit($id) {
        $meta = Meta::find($id);
        return view('admin.page.meta.edit', ['meta' => $meta]);
    }
    public function update(Request $request, $id) {
        try {
            $meta = Meta::find($id);
            $meta->meta_description = $request->get('meta_description');
            $meta->meta_keywords = $request->get('meta_keywords');
            $meta->save();
            return redirect()->back()->with('success', "Cập nhật thành công");
        }catch (\Exception $e) {
            return redirect()->back()->with('fail', "Cập nhật thất bại");
        }
        
    }
}
