@extends('layouts.app')

@section('content')

    <div class="center-page">
        <div class="container" style="max-width: 820px;">

    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow-sm">
                <div class="card-header">Login</div>
                <div class="card-body">
                    <form method="POST" action="{{ url('/login') }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Email or Username</label>
                            <input type="text" name="login" value="{{ old('login') }}" class="form-control" autofocus required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>

                        <div class="form-check mb-3">
                            <input type="checkbox" name="remember" value="1" class="form-check-input" id="remember">
                            <label for="remember" class="form-check-label">Remember me</label>
                        </div>

                        <button class="btn btn-primary w-100" type="submit">Sign in</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    </div>
    </div>

@endsection
