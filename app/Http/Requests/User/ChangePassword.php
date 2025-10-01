<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;

class ChangePassword extends FormRequest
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
            'old_password' => 'required',
            'new_password' => 'required|min:8',
            'confirm_new_password' => 'same:new_password',
        ];
    }

    public function messages() {
        return [
            'old_password.required' => 'Bạn chưa nhập Mật khẩu cũ',
            'new_password.required' => 'Bạn chưa nhập Mật khẩu mới',
            'new_password.min' => 'Mật khẩu ít nhất 8 ký tự',
            'confirm_new_password.same' => 'Mật khẩu không khớp',
        ];
    }
}
