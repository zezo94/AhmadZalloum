@extends('layouts.app  ')

@section('content')
    <div class="container py-4">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h4 class="mb-1">Welcome, {{ $me->name }}</h4>
                @php
                    $roleVal   = $me->role->value ?? (string)$me->role;
                    $statusVal = $me->profile_status->value ?? (string)$me->profile_status;
                    $statusClass = ['active'=>'success','not_active'=>'warning','pinned'=>'info','blocked'=>'danger'][$statusVal] ?? 'secondary';
                @endphp
                <div class="d-inline-flex gap-2">
                    <span class="badge bg-secondary"><i class="bi bi-person-gear me-1"></i>{{ strtoupper($roleVal) }}</span>
                    <span class="badge bg-{{ $statusClass }}"><i class="bi bi-activity me-1"></i>{{ str_replace('_',' ', $statusVal) }}</span>
                </div>
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('posts.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-lg me-1"></i> New Post
                </a>
                <a href="{{ route('profile.show') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-person me-1"></i> My Profile
                </a>
            </div>
        </div>

        {{-- Cards row --}}
        <div class="row g-3">
            {{-- My Posts --}}
            <div class="col-sm-6 col-lg-3">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <div class="text-muted small">My Posts</div>
                                <div class="fs-4 fw-bold">{{ $myPostsCount }}</div>
                            </div>
                            <i class="bi bi-card-text fs-3 text-muted"></i>
                        </div>
                        <a href="{{ route('posts.index') }}" class="btn btn-sm btn-outline-primary mt-3">Open Posts</a>
                    </div>
                </div>
            </div>

            {{-- My Comments --}}
            <div class="col-sm-6 col-lg-3">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <div class="text-muted small">My Comments</div>
                                <div class="fs-4 fw-bold">{{ $myCommentsCount }}</div>
                            </div>
                            <i class="bi bi-chat-left-text fs-3 text-muted"></i>
                        </div>
                        <a href="{{ route('posts.index') }}" class="btn btn-sm btn-outline-primary mt-3">Browse Posts</a>
                    </div>
                </div>
            </div>

            {{-- Users (Admin/SuperAdmin) --}}
            @if($canManageUsers)
                <div class="col-sm-6 col-lg-3">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <div class="text-muted small">Users</div>
                                    <div class="fs-4 fw-bold">{{ $usersCount }}</div>
                                </div>
                                <i class="bi bi-people fs-3 text-muted"></i>
                            </div>
                            <a href="{{ route('users.index') }}" class="btn btn-sm btn-outline-dark mt-3">Manage Users</a>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Pending Deletions (Admin/SuperAdmin) --}}
            @if($canSeeDeletions)
                <div class="col-sm-6 col-lg-3">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <div class="text-muted small">Pending Requests</div>
                                    <div class="fs-4 fw-bold">{{ $pendingDeletionsCnt }}</div>
                                </div>
                                <i class="bi bi-hourglass-split fs-3 text-muted"></i>
                            </div>
                            <a href="{{ route('deletions.index') }}" class="btn btn-sm btn-outline-warning mt-3">Review Requests</a>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Archived Posts (Admin/SuperAdmin) --}}
            @if($canSeeDeletions)
                <div class="col-sm-6 col-lg-3">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <div class="text-muted small">Archived Posts</div>
                                    <div class="fs-4 fw-bold">{{ $archivedPostsCount }}</div>
                                </div>
                                <i class="bi bi-archive fs-3 text-muted"></i>
                            </div>
                            {{-- لو عندك صفحة أرشيف للبوستات خصص راوتها؛ مؤقتًا نوجه لـ posts.index --}}
                            <a href="{{ route('posts.index') }}" class="btn btn-sm btn-outline-secondary mt-3">Open Posts</a>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Logs (Super Admin فقط) --}}
            @if($canSeeLogs)
                <div class="col-sm-6 col-lg-3">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <div class="text-muted small">Activity Logs</div>
                                    <div class="fs-4 fw-bold">{{ $logsCount }}</div>
                                </div>
                                <i class="bi bi-journal-text fs-3 text-muted"></i>
                            </div>
                            <a href="{{ route('logs.index') }}" class="btn btn-sm btn-outline-secondary mt-3">Open Logs</a>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        {{-- Latest items --}}
        <div class="row g-3 mt-3">
            <div class="col-lg-6">
                <div class="card shadow-sm h-100">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span>Latest My Posts</span>
                        <a href="{{ route('posts.index') }}" class="btn btn-sm btn-outline-primary">All</a>
                    </div>
                    <div class="card-body">
                        @forelse($latestMyPosts as $p)
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div>
                                    <a href="{{ route('posts.show', $p) }}" class="fw-semibold">{{ $p->title }}</a>
                                    <div class="small text-muted">{{ $p->created_at->diffForHumans() }}</div>
                                </div>
                                <div class="ms-2">
                                    <a class="btn btn-sm btn-outline-secondary" href="{{ route('posts.edit', $p) }}">Edit</a>
                                </div>
                            </div>
                            <hr>
                        @empty
                            <div class="text-muted">No posts yet.</div>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card shadow-sm h-100">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span>Latest My Comments</span>
                        <a href="{{ route('posts.index') }}" class="btn btn-sm btn-outline-primary">Browse Posts</a>
                    </div>
                    <div class="card-body">
                        @forelse($latestMyComments as $c)
                            <div class="mb-2">
                                <div class="small text-muted">on <a href="{{ route('posts.show', $c->post_id) }}">{{ $c->post?->title ?? 'Post' }}</a> · {{ $c->created_at->diffForHumans() }}</div>
                                <div style="white-space:pre-wrap;">{{ \Illuminate\Support\Str::limit($c->body, 200) }}</div>
                                <div class="mt-1">
                                    <a href="{{ route('comments.edit', $c) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                                </div>
                            </div>
                            <hr>
                        @empty
                            <div class="text-muted">No comments yet.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection
