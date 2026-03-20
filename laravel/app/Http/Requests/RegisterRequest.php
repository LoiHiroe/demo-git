<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users|regex:/^[a-zA-Z0-9_]+$/', 
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed', // Laravel checking password_confirmation
        ];
    }
    
    public function messages(): array
    {
        return [
            'username.regex' => 'Username không được chứa ký tự đặc biệt.',
            'password.confirmed' => 'Mật khẩu nhập lại (re-password) không khớp.',
            'email.unique' => 'Email này đã tồn tại trong hệ thống.',
            'username.unique' => 'Username này đã có người sử dụng.'
        ];
    }
}
