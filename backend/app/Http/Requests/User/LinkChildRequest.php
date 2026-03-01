<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;

class LinkChildRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'student_email' => ['required', 'email', 'exists:users,email'],
            'relationship' => ['sometimes', 'string', 'in:father,mother,guardian,other'],
        ];
    }

    public function messages(): array
    {
        return [
            'student_email.exists' => __('لم يتم العثور على طالب بهذا البريد الإلكتروني'),
        ];
    }
}
