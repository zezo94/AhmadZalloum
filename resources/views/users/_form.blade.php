@php
    use App\Enums\UserRole;
    use App\Enums\ProfileStatus;
@endphp

@csrf

<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Full name</label>
        <input type="text" name="name" value="{{ old('name', $user->name ?? '') }}" class="form-control" required>
    </div>

    @php
        $current = auth()->user();
        $canEditEmp = $current && method_exists($current, 'isSuperAdmin') ? $current->isSuperAdmin() : false;
    @endphp

    <div class="col-md-6">
        <label class="form-label">Visitor number</label>

        @if($canEditEmp)
            <input type="text"
                   name="vis_number"
                   value="{{ old('vis_number', $user->vis_number ?? '') }}"
                   class="form-control">
            <div class="form-text">Leave empty to auto-generate starting from 20.</div>
        @else
            <input type="text"
                   value="{{ old('vis_number', $user->vis_number ?? 'Will be auto-assigned') }}"
                   class="form-control"
                   readonly>
            <div class="form-text">Auto-assigned. Only Super Admin can edit.</div>
        @endif
    </div>

    <div class="col-md-6">
        <label class="form-label">Username</label>
        <input type="text" name="username" value="{{ old('username', $user->username ?? '') }}" class="form-control" required>
    </div>

    <div class="col-md-6">
        <label class="form-label">Email address</label>
        <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}" class="form-control" required>
    </div>

    <div class="col-md-6">
        <label class="form-label">{{ isset($user) ? 'New password (optional)' : 'Password' }}</label>
        <input type="password" name="password" class="form-control" {{ isset($user) ? '' : 'required' }}>
    </div>

    <div class="col-md-6">
        <label class="form-label">Confirm password</label>
        <input type="password" name="password_confirmation" class="form-control" {{ isset($user) ? '' : 'required' }}>
    </div>

    <div class="col-md-6">
        <label class="form-label">Role</label>

        @php
            $roles = \App\Enums\UserRole::cases();
            $isSuperAdmin = auth()->user()?->role === \App\Enums\UserRole::SuperAdmin;
        @endphp

        <select name="role" class="form-select">
            @foreach ($roles as $r)
                @if ($isSuperAdmin || $r !== \App\Enums\UserRole::SuperAdmin)
                    <option value="{{ $r->value }}" @selected(old('role',$user->role->value ?? $user->role) == $r->value)>
                        {{ $r->name }}
                    </option>
                @endif
            @endforeach
        </select>
{{--        <select name="role" class="form-select" required>--}}
{{--            @foreach(UserRole::cases() as $role)--}}
{{--                <option value="{{ $role->value }}"--}}
{{--                    @selected(old('role', isset($user)? $user->role->value : '') === $role->value)>--}}
{{--                    {{ strtoupper($role->value) }}--}}
{{--                </option>--}}
{{--            @endforeach--}}
{{--        </select>--}}
    </div>

    <div class="col-md-6">
        <label class="form-label">Profile status</label>
        <select name="profile_status" class="form-select" required>
            @foreach(ProfileStatus::cases() as $st)
                <option value="{{ $st->value }}"
                    @selected(old('profile_status', isset($user)? $user->profile_status->value : '') === $st->value)>
                    {{ str_replace('_',' ', $st->value) }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-12">
        <label class="form-label">Profile picture</label>
        <input type="file" name="profile_pic" class="form-control">
        @isset($user->profile_pic)
            <div class="mt-2">
                <img src="{{ asset('storage/'.$user->profile_pic) }}" class="img-thumbnail" style="max-width: 140px;">
            </div>
        @endisset
    </div>
</div>
