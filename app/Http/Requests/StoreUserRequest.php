<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
    return [
        'name'     => 'required|string|max:255',
        'email'    => 'required|email|unique:users,email',
        'password' => 'required|min:8'
    ];

    }

    public function messages()
    {
        return [
            'name.required'     => 'الاسم مطلوب',
            'email.required'    => 'البريد الالكتروني مطلوب',
            'email.email'       => 'البريد الالكتروني غير صحيح',
            'email.unique'      => 'البريد الالكتروني موجود بالفعل',
            'password.required' => 'كلمة المرور مطلوبة',
            'password.min'      => 'كلمة المرور يجب ان تكون اقل من 8 احرف'
        ];
    }
}
