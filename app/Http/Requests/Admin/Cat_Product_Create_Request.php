<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;

class Cat_Product_Create_Request extends FormRequest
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
            'title' => 'required',
            'slug' => 'required|unique:sanpham_danhmuc,slug',
        ];
    }

    public function messages() {
        return [
            'title.required' => 'Bạn chưa nhập tiêu đề',
            'slug.required' => 'Bạn chưa nhập slug',
            // 'title.unique' => 'Tiêu đề bị trùng',
            'slug.unique' => 'Slug bị trùng',
        ];
    }
}
