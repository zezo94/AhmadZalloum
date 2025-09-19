<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'login'    => ['required','string','max:255'], // email or username
            'password' => ['required','string','min:8'],
            'device'   => ['sometimes','string','max:100'], // اسم الجهاز للتوكين
        ];
    }
}
