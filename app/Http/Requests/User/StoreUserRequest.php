<?php

namespace App\Http\Requests\User;

use App\Enums\ProfileStatus;
use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
// ... top of file unchanged
class StoreUserRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            // (نفس القواعد كما وضعتها سابقًا)
            'name'           => ['required','string','max:255'],
            'vis_number' => ['nullable','string','max:50','unique:users,vis_number'],
            'username'       => ['required','string','alpha_dash','max:50','unique:users,username'],
            'email'          => ['required','string','email','max:255','unique:users,email'],
            'password'       => ['required','confirmed','min:8'],
            'profile_pic'    => ['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],
            'role'           => ['required', \Illuminate\Validation\Rule::enum(\App\Enums\UserRole::class)],
            'profile_status' => ['required', \Illuminate\Validation\Rule::enum(\App\Enums\ProfileStatus::class)],
        ];
    }

    protected function rank(\App\Enums\UserRole $r): int
    {
        return match ($r) {
            \App\Enums\UserRole::SuperAdmin => 4,
            \App\Enums\UserRole::Admin      => 3,
            \App\Enums\UserRole::Manager    => 2,
            \App\Enums\UserRole::User       => 1,
        };
    }

    public function withValidator($validator)
    {
        $validator->after(function ($v) {
            $actor = $this->user();
            if (! $actor) return;

            $actorRole = $actor->role;
            $targetRoleValue = $this->input('role');

            try {
                $targetRole = \App\Enums\UserRole::from($targetRoleValue);
            } catch (\ValueError $e) {
                return; // already handled by rules
            }

            // SuperAdmin can assign any role
            if ($actorRole === \App\Enums\UserRole::SuperAdmin) return;

            // Admin cannot assign SuperAdmin or Admin
            if ($actorRole === \App\Enums\UserRole::Admin && $this->rank($targetRole) >= $this->rank($actorRole)) {
                $v->errors()->add('role', 'You cannot assign a role equal to or higher than yours.');
            }

            // Others cannot assign roles at all (policy ستمنع الإنشاء أصلاً)
        });
    }
}
