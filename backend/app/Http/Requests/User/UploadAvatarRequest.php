<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;

class UploadAvatarRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'avatar' => ['required', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'avatar.required' => __('يرجى اختيار صورة'),
            'avatar.image' => __('الملف يجب أن يكون صورة'),
            'avatar.max' => __('حجم الصورة يجب ألا يتجاوز 2 ميجابايت'),
        ];
    }
}
