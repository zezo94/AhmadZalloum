<?php

namespace App\Http\Requests\User;

use App\Enums\ProfileStatus;
use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
// ... top of file unchanged
class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $user = $this->route('user');

        return [
            // (نفس القواعد كما وضعتها سابقًا)
            'name'           => ['required','string','max:255'],
            'vis_number'     => ['required','string','max:50', \Illuminate\Validation\Rule::unique('users','vis_number')->ignore($user->id)],
            'username'       => ['required','string','alpha_dash','max:50', \Illuminate\Validation\Rule::unique('users','username')->ignore($user->id)],
            'email'          => ['required','string','email','max:255', \Illuminate\Validation\Rule::unique('users','email')->ignore($user->id)],
            'password'       => ['nullable','confirmed','min:8'],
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
            $target = $this->route('user');

            if (! $actor || ! $target) return;

            $actorRole = $actor->role;
            $targetNewRoleValue = $this->input('role');

            try {
                $targetNewRole = \App\Enums\UserRole::from($targetNewRoleValue);
            } catch (\ValueError $e) {
                return; // handled by rules
            }

            // لو بيحدّث نفسه، مسموح يغيّر بياناته لكن:
            if ($actor->id === $target->id) {
                // لا يسمح يرفع نفسه إلى دور أعلى (إلا SuperAdmin دائمًا)
                if ($actorRole !== \App\Enums\UserRole::SuperAdmin && $this->rank($targetNewRole) > $this->rank($actorRole)) {
                    $v->errors()->add('role', 'You cannot promote yourself.');
                }
                return;
            }

            // لو مش سوبر أدمن وطلب تعديل vis_number على قيمة مختلفة → ارفض
            if ($actor->role !== \App\Enums\UserRole::SuperAdmin) {
                $incoming = $this->input('vis_number');
                if ($incoming !== $target->vis_number) {
                    $v->errors()->add('vis_number', 'Only Super Admin can edit the Visitor number.');
                }
            }


            // SuperAdmin حر
            if ($actorRole === \App\Enums\UserRole::SuperAdmin) return;

            // Admin لا يعطي دور أعلى/مساوي لدوره
            if ($actorRole === \App\Enums\UserRole::Admin && $this->rank($targetNewRole) >= $this->rank($actorRole)) {
                $v->errors()->add('role', 'You cannot assign a role equal to or higher than yours.');
            }
        });
    }
}
