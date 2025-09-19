@extends('layouts.app')

@section('content')
    <div class="col-lg-9 mx-auto">
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Edit User</span>
                <a class="btn btn-sm btn-outline-secondary" href="{{ route('users.show', $user) }}">Back</a>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('users.update', $user) }}" enctype="multipart/form-data">
                    @method('PUT')
                    @include('users._form', ['user' => $user])
                    <button class="btn btn-primary mt-3">Update</button>
                </form>
            </div>
        </div>
    </div>
@endsection
