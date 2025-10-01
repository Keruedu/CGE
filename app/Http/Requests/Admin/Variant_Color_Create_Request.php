<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class Variant_Color_Create_Request extends FormRequest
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
    public function rules() {
        return [
            'code' => 'required|unique:variant_color,code',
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
