<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RegisterUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'        => ['required','string','max:255'],
            'vis_number'  => ['required','string','max:50','unique:users,vis_number'],
            'username'    => ['required','string','alpha_dash','max:50','unique:users,username'],
            'email'       => ['required','string','email','max:255','unique:users,email'],
            'password'    => ['required','confirmed','min:8'],
            'profile_pic' => ['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'vis_number.unique' => 'Visitor number is already taken.',
            'username.unique'   => 'Username is already taken.',
            'email.unique'      => 'Email is already taken.',
            'password.confirmed'=> 'Passwords do not match.',
        ];
    }

}
