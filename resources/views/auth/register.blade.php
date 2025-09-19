@extends('layouts.app')

@section('content')

    <div class="center-page">
        <div class="container" style="max-width: 820px;">

        <div class="row justify-content-center">
        <div class="col-lg-7 col-md-8">
            <div class="card shadow-sm">
                <div class="card-header">Register</div>
                <div class="card-body">
                    <form method="POST" action="{{ url('/register') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="row g-3">
                            <div class="mb-3">
                                <label class="form-label">Full name</label>
                                <input type="text" name="name" value="{{ old('name') }}" class="form-control" required>
                            </div>


                            <div class="mb-3">
                                <label class="form-label">Username</label>
                                <input type="text" name="username" value="{{ old('username') }}" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Email address</label>
                                <input type="email" name="email" value="{{ old('email') }}" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label for="phone" class="form-label">Phone (optional)</label>
                                <input id="phone" type="text" name="phone" value="{{ old('phone') }}"
                                       class="form-control @error('phone') is-invalid @enderror" placeholder="+9627XXXXXXXX">
                                @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>


                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Confirm password</label>
                                <input type="password" name="password_confirmation" class="form-control" required>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label">Profile picture (optional)</label>
                                <input type="file" name="profile_pic" class="form-control">
                            </div>
                        </div>
                        <br>

                        <button class="btn btn-success mt-3 w-100" type="submit">Create account</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
        </div>
    </div>
@endsection
