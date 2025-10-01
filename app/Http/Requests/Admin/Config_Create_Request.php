<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;

class Config_Create_Request extends FormRequest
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
            'code' => 'required|unique:config,code',
            'name' => 'required|unique:config,name',
        ];
    }

    public function messages() {
        return [
            'code.required' => 'Bạn chưa nhập Code',
            'name.required' => 'Bạn chưa nhập Tên',
            'code.unique' => 'Code đề bị trùng',
            'name.unique' => 'Name bị trùng',
        ];
    }
}
