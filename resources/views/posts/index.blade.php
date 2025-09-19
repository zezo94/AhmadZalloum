@extends('layouts.app')

@section('content')
    <div class="container py-4">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="mb-0">Posts</h4>
            @auth
                <a href="{{ route('posts.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-lg me-1"></i> New Post
                </a>
            @endauth
        </div>

        <div class="row g-3">
            @forelse($posts as $post)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title mb-1">{{ $post->title }}</h5>
                            <div class="small text-muted mb-2">
                                by {{ $post->author?->name ?? '—' }} · {{ $post->created_at->diffForHumans() }}
                            </div>
                            <p class="card-text text-truncate" style="-webkit-line-clamp:3;display:-webkit-box;-webkit-box-orient:vertical;overflow:hidden;">
                                {{ strip_tags(Str::limit($post->body, 220)) }}
                            </p>
                            <div class="mt-auto pt-2">
                                <a class="btn btn-sm btn-outline-primary" href="{{ route('posts.show', $post) }}">Open</a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info">No posts yet.</div>
                </div>
            @endforelse
        </div>

        <div class="mt-3">{{ $posts->links() }}</div>
    </div>
@endsection
