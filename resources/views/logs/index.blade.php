@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <h4 class="mb-3">Activity Logs</h4>

        <div class="d-flex flex-wrap gap-2 mb-3">
            <a href="{{ route('logs.archived') }}" class="btn btn-outline-secondary">
                <i class="bi bi-archive me-1"></i> Archived
            </a>

            <form method="POST" action="{{ route('logs.archive.older') }}" class="d-flex align-items-center gap-2">
                @csrf
                <div class="input-group">
                    <span class="input-group-text">Archive older than</span>
                    <input type="number" min="1" name="days" class="form-control" value="30" style="max-width:120px">
                    <span class="input-group-text">days</span>
                </div>
                <button class="btn btn-outline-warning">Run</button>
            </form>
        </div>

        <form class="row g-2 mb-3" method="GET" action="{{ route('logs.index') }}">
            <div class="col-auto"><input name="q" value="{{ $q ?? '' }}" class="form-control" placeholder="Search path/message"></div>
            <div class="col-auto"><input name="user_id" value="{{ $userId ?? '' }}" class="form-control" placeholder="User ID"></div>
            <div class="col-auto">
                <select name="action" class="form-select">
                    <option value="">Any action</option>
                    @foreach(['request','login','logout','login_failed','registered','user_created','user_updated','user_deleted'] as $a)
                        <option value="{{ $a }}" @selected(($action ?? '')===$a)>{{ $a }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto">
                <select name="method" class="form-select">
                    <option value="">Any method</option>
                    @foreach(['GET','POST','PUT','PATCH','DELETE'] as $m)
                        <option value="{{ $m }}" @selected(($method ?? '')===$m)>{{ $m }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto"><input name="status" value="{{ $status ?? '' }}" class="form-control" placeholder="HTTP status"></div>
            <div class="col-auto">
                <select name="is_api" class="form-select">
                    <option value="">Web+API</option>
                    <option value="1" @selected(($isApi ?? '')==='1' || ($isApi ?? null)===1)>API only</option>
                    <option value="0" @selected(($isApi ?? '')==='0' || ($isApi ?? null)===0)>Web only</option>
                </select>
            </div>
            <div class="col-auto">
                <button class="btn btn-outline-secondary">Apply</button>
                <a href="{{ route('logs.index') }}" class="btn btn-outline-dark">Reset</a>
            </div>
        </form>

        <div class="card shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                    <tr>
                        <th>#</th><th>Time</th><th>User</th><th>Action</th><th>Path</th><th>Method</th><th>Status</th><th>ms</th><th></th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($logs as $log)
                        <tr>
                            <td>{{ $log->id }}</td>
                            <td class="text-nowrap">{{ $log->created_at }}</td>
                            <td>{{ $log->user?->name ?? 'Guest' }}</td>
                            <td><span class="badge bg-secondary">{{ $log->action ?? 'request' }}</span></td>
                            <td class="text-truncate" style="max-width:260px" title="{{ $log->path }}">{{ $log->path }}</td>
                            <td>{{ $log->method }}</td>
                            <td>{{ $log->status }}</td>
                            <td>{{ $log->latency_ms }}</td>
                            <td class="text-end">
                                <a href="{{ route('logs.show', $log) }}" class="btn btn-sm btn-outline-primary">View</a>
                                <form method="POST" action="{{ route('logs.archive.one', $log) }}" class="d-inline">
                                    @csrf @method('PATCH')
                                    <button class="btn btn-sm btn-outline-warning">Archive</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="9" class="text-center py-4 text-muted">No logs.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-3">{{ $logs->links() }}</div>
    </div>
@endsection
