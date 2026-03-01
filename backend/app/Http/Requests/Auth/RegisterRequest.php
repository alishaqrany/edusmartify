<?php

namespace App\Http\Requests\Auth;

use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $allowedRoles = [
            UserRole::Student->value,
            UserRole::Teacher->value,
            UserRole::Parent->value,
        ];

        return [
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:20'],
            'password' => ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()],
            'role' => ['sometimes', 'string', 'in:' . implode(',', $allowedRoles)],
            'locale' => ['sometimes', 'string', 'in:ar,en'],
            'timezone' => ['sometimes', 'string', 'max:50'],
            'device_name' => ['sometimes', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'first_name.required' => __('validation.required', ['attribute' => 'الاسم الأول']),
            'last_name.required' => __('validation.required', ['attribute' => 'اسم العائلة']),
            'email.required' => __('validation.required', ['attribute' => 'البريد الإلكتروني']),
            'email.unique' => __('validation.unique', ['attribute' => 'البريد الإلكتروني']),
            'password.required' => __('validation.required', ['attribute' => 'كلمة المرور']),
            'password.confirmed' => __('validation.confirmed', ['attribute' => 'كلمة المرور']),
        ];
    }
}
