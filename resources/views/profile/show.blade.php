@extends('layouts.app')

@section('content')
    <div class="container py-4">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="mb-0">My Profile</h4>
            <div class="d-flex gap-2">
                <a href="{{ route('profile.edit') }}" class="btn btn-outline-primary">
                    <i class="bi bi-pencil-square me-1"></i> Edit Profile
                </a>

            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body p-4">
                <div class="row g-4 align-items-start">
                    <div class="col-md-auto text-center">
                        {{-- Avatar --}}
                        @if(method_exists($user, 'getAvatarUrlAttribute'))
                            <img src="{{ $user->avatar_url }}" class="rounded-circle object-fit-cover" width="140" height="140" alt="avatar">
                        @else
                            <img src="{{ asset('assets/img/my-profile-img.jpg') }}" class="rounded-circle object-fit-cover" width="140" height="140" alt="avatar">
                        @endif
                    </div>

                    <div class="col">
                        <h5 class="mb-1">{{ $user->name }}</h5>
                        <div class="text-muted mb-3">{{ '@'.$user->username }}</div>

                        {{-- Badges --}}
                        @php
                            $role = strtoupper($user->role->value ?? (string)$user->role);
                            $statusVal = $user->profile_status->value ?? (string)$user->profile_status;
                            $statusClass = [
                              'active' => 'success',
                              'not_active' => 'warning',
                              'pinned' => 'info',
                              'blocked' => 'danger',
                            ][$statusVal] ?? 'secondary';
                        @endphp

                        <div class="mb-3">
                            <span class="badge bg-secondary me-1"><i class="bi bi-person-gear me-1"></i>{{ $role }}</span>
                            <span class="badge bg-{{ $statusClass }}"><i class="bi bi-activity me-1"></i>{{ str_replace('_',' ', $statusVal) }}</span>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="small text-muted">Email</div>
                                <div class="fw-semibold">{{ $user->email }}</div>
                            </div>
                            <div class="col-md-6">
                                <div class="small text-muted">Visitor #</div>
                                <div class="fw-semibold d-flex align-items-center gap-2">
                                    <span>{{ $user->vis_number }}</span>
                                    <button class="btn btn-light btn-sm border" type="button" onclick="navigator.clipboard?.writeText('{{ $user->vis_number }}')">
                                        <i class="bi bi-clipboard"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="small text-muted">Joined at</div>
                                <div class="fw-semibold">{{ $user->created_at?->format('Y-m-d H:i:s') }}</div>
                            </div>
                            <div class="col-md-6">
                                <div class="small text-muted">Last update</div>
                                <div class="fw-semibold">{{ $user->updated_at?->format('Y-m-d H:i:s') }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <hr class="my-4">

                {{-- Quick actions --}}

            </div>
        </div>

    </div>
@endsection
