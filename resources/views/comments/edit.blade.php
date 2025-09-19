@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <h5 class="mb-3">Edit Comment</h5>
        <form method="POST" action="{{ route('comments.update', $comment) }}" class="card shadow-sm">
            @csrf @method('PUT')
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Comment</label>
                    <textarea name="body" rows="5" class="form-control" required>{{ old('body', $comment->body) }}</textarea>
                </div>
                <button class="btn btn-primary">Save</button>
                <a href="{{ route('posts.show', $comment->post_id) }}" class="btn btn-outline-secondary">Back</a>
            </div>
        </form>
    </div>
@endsection
