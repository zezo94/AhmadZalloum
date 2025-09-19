@extends('layouts.app')

@section('content')
    <div class="col-lg-9 mx-auto">
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>User #{{ $user->id }}</span>
                <div>
                    @can('update', $user)
                        <a class="btn btn-sm btn-outline-primary" href="{{ route('users.edit', $user) }}">Edit</a>
                    @endcan
                    <a class="btn btn-sm btn-outline-secondary" href="{{ route('users.index') }}">Back</a>
                </div>
            </div>
            <div class="card-body">
                <div class="d-flex align-items-start gap-3">
                    @if($user->profile_pic)
                        <img src="{{ asset('storage/'.$user->profile_pic) }}" class="img-thumbnail" style="max-width: 140px;">
                    @endif
                    <div>
                        <h5 class="mb-1">{{ $user->name }}</h5>
                        <p class="mb-1"><strong>Username:</strong> {{ $user->username }}</p>
                        <p class="mb-1"><strong>Email:</strong> {{ $user->email }}</p>
                        <p class="mb-1"><strong>Emp #:</strong> {{ $user->vis_number }}</p>
                        <p class="mb-1"><strong>Role:</strong> {{ strtoupper($user->role->value) }}</p>
                        <p class="mb-1"><strong>Status:</strong> {{ str_replace('_',' ', $user->profile_status->value) }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
