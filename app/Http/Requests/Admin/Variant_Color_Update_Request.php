<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;

class Variant_Color_Update_Request extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(Request $request) {
        return [
            'code' => 'required|unique:variant_color,code,'.$request->get('id'),
            'name' => 'required',
        ];
    }

    public function messages() {
        return [
            'code.required' => 'Bạn chưa nhập mã code',
            'name.required' => 'Bạn chưa nhập Tên',
            'code.unique' => 'Mã code bị trùng',
        ];
    }
}
