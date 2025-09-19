{{-- resources/views/logs/archived.blade.php --}}
@extends('layouts.app')

@section('title', 'Archived Activity Logs')

@section('content')
    <div class="container py-4">

        <div class="d-flex align-items-center justify-content-between mb-3">
            <h2 class="mb-0">
                Archived Activity Logs
                <span class="badge bg-secondary">{{ $logs->total() }}</span>
            </h2>

            <div class="d-flex gap-2">
                <a href="{{ route('logs.index') }}" class="btn btn-outline-light btn-sm">
                    <i class="bi bi-journal-text me-1"></i> Live logs
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('info'))
            <div class="alert alert-info">{{ session('info') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if ($logs->count() === 0)
            <div class="alert alert-info">No archived logs found.</div>
        @else
            <div class="table-responsive">
                <table class="table table-dark table-striped align-middle">
                    <thead>
                    <tr>
                        <th>Deleted At</th>
                        <th>Action</th>
                        <th>Message</th>
                        <th>User</th>
                        <th>Method</th>
                        <th>Path</th>
                        <th>Status</th>
                        <th style="width:160px;">Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($logs as $log)
                        <tr>
                            <td class="text-nowrap">{{ optional($log->deleted_at)->format('Y-m-d H:i') }}</td>
                            <td class="text-nowrap">{{ $log->action ?? '—' }}</td>
                            <td class="small">
                                {{ $log->message ? \Illuminate\Support\Str::limit($log->message, 120) : '—' }}
                            </td>
                            <td class="text-nowrap">
                                @if ($log->user_id)
                                    #{{ $log->user_id }} — {{ optional($log->user)->name ?? 'User' }}
                                @else
                                    Guest
                                @endif
                            </td>
                            <td class="text-nowrap">{{ $log->method ?? '—' }}</td>
                            <td class="text-nowrap">{{ $log->path ?? '—' }}</td>
                            <td class="text-nowrap">{{ $log->status ?? '—' }}</td>
                            <td>
                                <div class="d-flex gap-2">
                                    <form method="POST" action="{{ route('logs.restore', $log->id) }}">
                                        @csrf @method('PATCH')
                                        <button class="btn btn-success btn-sm" onclick="return confirm('Restore this log?')">
                                            <i class="bi bi-arrow-counterclockwise"></i>
                                        </button>
                                    </form>

                                    {{-- ✅ استخدم الاسم الصحيح المطابق للروت في web.php --}}
                                    <form method="POST" action="{{ route('logs.force', $log->id) }}">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-danger btn-sm" onclick="return confirm('Permanently delete this log?')">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $logs->links() }}
            </div>
        @endif
    </div>
@endsection
