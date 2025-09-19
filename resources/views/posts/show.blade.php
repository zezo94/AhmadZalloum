@extends('layouts.app')

@section('content')
    <div class="container py-4">

        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h4 class="mb-1">{{ $post->title }}</h4>
                        <div class="small text-muted">
                            by {{ $post->author?->name ?? '—' }} · {{ $post->created_at->diffForHumans() }}
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        @can('update', $post)
                            <a class="btn btn-sm btn-outline-primary" href="{{ route('posts.edit', $post) }}">
                                <i class="bi bi-pencil me-1"></i> Edit
                            </a>
                        @endcan
                        @can('delete', $post)
                            <form method="POST" action="{{ route('posts.destroy', $post) }}"
                                  onsubmit="return confirm('Send deletion request? It needs admin approval.');">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash me-1"></i> Request Delete
                                </button>
                            </form>
                        @endcan
                    </div>
                </div>

                <hr>
                <div class="fs-6" style="white-space:pre-wrap;">{{ $post->body }}</div>
            </div>
        </div>

        {{-- Comments --}}
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Comments ({{ $post->comments()->count() }})</span>
                @auth
                    <a href="#add-comment" class="btn btn-sm btn-outline-primary">Add Comment</a>
                @endauth
            </div>

            <div class="card-body">
                @forelse($post->comments as $c)
                    <div class="d-flex align-items-start mb-3">
                        <img src="{{ optional($c->user)->avatar_url ?? asset('assets/img/my-profile-img.jpg') }}"
                             class="rounded-circle me-2 object-fit-cover" width="36" height="36" alt="">
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <strong>{{ $c->user?->name ?? '—' }}</strong>
                                    <span class="text-muted small"> · {{ $c->created_at->diffForHumans() }}</span>
                                </div>
                                @can('update', $c)
                                    <div class="ms-2">
                                        <a href="{{ route('comments.edit', $c) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                                    </div>
                                @endcan
                            </div>
                            <div class="mt-1" style="white-space:pre-wrap;">{{ $c->body }}</div>
                            @can('delete', $c)
                                <form method="POST" action="{{ route('comments.destroy', $c) }}" class="mt-1"
                                      onsubmit="return confirm('Delete this comment?');">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            @endcan
                        </div>
                    </div>
                    <hr>
                @empty
                    <div class="text-muted">No comments yet.</div>
                @endforelse

                @auth
                    <form id="add-comment" method="POST" action="{{ route('posts.comments.store', $post) }}" class="mt-3">
                        @csrf
                        <div class="mb-2">
                            <label class="form-label">Add a comment</label>
                            <textarea name="body" rows="3" class="form-control" required>{{ old('body') }}</textarea>
                        </div>
                        <button class="btn btn-primary">Comment</button>
                    </form>
                @else
                    <div class="alert alert-info mt-3">Please login to comment.</div>
                @endauth
            </div>
        </div>

    </div>
@endsection
