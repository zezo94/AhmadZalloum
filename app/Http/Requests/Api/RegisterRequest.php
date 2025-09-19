<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Enums\ProfileStatus;
use App\Enums\UserRole;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name'        => ['required','string','max:255'],
            'vis_number'  => ['required','string','max:50','unique:users,vis_number'],
            'username'    => ['required','string','alpha_dash','max:50','unique:users,username'],
            'email'       => ['required','string','email','max:255','unique:users,email'],
            'password'    => ['required','confirmed','min:8'],
            'profile_pic' => ['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],

            // اختياري: لو حابب تسمح يرسلها، وإلا هنثبتها داخل الكنترولر
            'role'           => ['sometimes', Rule::enum(UserRole::class)],
            'profile_status' => ['sometimes', Rule::enum(ProfileStatus::class)],
        ];
    }
}
