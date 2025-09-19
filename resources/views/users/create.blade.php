@extends('layouts.app')

@section('content')
    <div class="col-lg-9 mx-auto">
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Create User</span>
                <a class="btn btn-sm btn-outline-secondary" href="{{ route('users.index') }}">Back</a>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('users.store') }}" enctype="multipart/form-data">
                    @include('users._form')
                    <button class="btn btn-success mt-3">Save</button>
                </form>
            </div>
        </div>
    </div>
@endsection
