<?php

namespace App\Http\Requests\Profile;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Hash;

class UpdatePasswordRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'current_password' => ['required','string'],
            'new_password'     => ['required','confirmed','min:8'],
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($v) {
            if (! Hash::check($this->input('current_password'), $this->user()->password)) {
                $v->errors()->add('current_password', 'Current password is incorrect.');
            }
        });
    }
}
