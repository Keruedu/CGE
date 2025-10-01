<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;

class Cat_Post_Update_Request extends FormRequest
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
            'title' => 'required|unique:cat_post,title,'.$request->get('id'),
            'slug' => 'required|unique:cat_post,slug,'.$request->get('id'),
        ];
    }

    public function messages() {
        return [
            'title.required' => 'Bạn chưa nhập tiêu đề',
            'title.unique' => 'Tiêu đề bị trùng',
            'slug.required' => 'Bạn chưa nhập Slug',
            'slug.unique' => 'Slug bị trùng',
        ];
    }
}
