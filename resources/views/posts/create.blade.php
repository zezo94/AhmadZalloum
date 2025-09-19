@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <h4 class="mb-3">Create Post</h4>
        <form method="POST" action="{{ route('posts.store') }}" class="card shadow-sm">
            @csrf
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input name="title" value="{{ old('title') }}" class="form-control" required maxlength="200">
                </div>
                <div class="mb-3">
                    <label class="form-label">Body</label>
                    <textarea name="body" rows="8" class="form-control" required>{{ old('body') }}</textarea>
                </div>
                <button class="btn btn-primary">Create</button>
                <a href="{{ route('posts.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
@endsection
