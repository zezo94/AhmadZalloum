
@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <h4 class="mb-3">Archived Users</h4>

        <div class="card shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                    <tr>
                        <th>#</th><th>Name</th><th>Email</th><th>Deleted at</th><th></th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($users as $u)
                        <tr>
                            <td>{{ $u->id }}</td>
                            <td>{{ $u->name }}</td>
                            <td>{{ $u->email }}</td>
                            <td>{{ $u->deleted_at }}</td>
                            <td class="text-end">
                                <form method="POST" action="{{ route('users.restore', $u) }}" class="d-inline">
                                    @csrf @method('PATCH')
                                    <button class="btn btn-sm btn-outline-primary">Restore</button>
                                </form>
                                @can('forceDelete', $u)
                                    <form method="POST" action="{{ route('users.force', $u) }}" class="d-inline ms-1"
                                          onsubmit="return confirm('Permanently delete? This cannot be undone!');">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger">Delete forever</button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center py-4 text-muted">No archived users.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-3">{{ $users->links() }}</div>
    </div>
@endsection
