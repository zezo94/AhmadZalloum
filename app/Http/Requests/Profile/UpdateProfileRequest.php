<?php

namespace App\Http\Requests\Profile;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $userId = $this->user()->id;

        return [
            'name'        => ['required','string','max:255'],
            'vis_number'  => ['required','string','max:50', Rule::unique('users','vis_number')->ignore($userId)],
            'username'    => ['required','string','alpha_dash','max:50', Rule::unique('users','username')->ignore($userId)],
            'email'       => ['required','string','email','max:255', Rule::unique('users','email')->ignore($userId)],
            'profile_pic' => ['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],
        ];
    }
}
