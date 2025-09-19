@extends('layouts.app')

@section('content')
    <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Users</h4>

        <form class="row g-2 align-items-end" method="GET" action="{{ route('users.index') }}">
            <div class="col-auto">
                <input type="text" name="q" value="{{ $q }}" class="form-control" placeholder="Search name, email, username, emp#">
            </div>
            <div class="col-auto">
                <select name="role" class="form-select">
                    <option value="">Any role</option>
                    @foreach(\App\Enums\UserRole::cases() as $r)
                        <option value="{{ $r->value }}" @selected($role === $r->value)>{{ strtoupper($r->value) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto">
                <select name="status" class="form-select">
                    <option value="">Any status</option>
                    @foreach(\App\Enums\ProfileStatus::cases() as $s)
                        <option value="{{ $s->value }}" @selected($status === $s->value)>{{ str_replace('_',' ', $s->value) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto">
                <select name="sort" class="form-select">
                    @foreach(['id'=>'ID','name'=>'Name','email'=>'Email','created_at'=>'Created'] as $k=>$label)
                        <option value="{{ $k }}" @selected($sort===$k)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto">
                <select name="dir" class="form-select">
                    <option value="desc" @selected($dir==='desc')>DESC</option>
                    <option value="asc"  @selected($dir==='asc')>ASC</option>
                </select>
            </div>
            <div class="col-auto">
                <select name="per_page" class="form-select">
                    @foreach([10,25,50,100] as $n)
                        <option value="{{ $n }}" @selected($perPage===$n)>{{ $n }}/page</option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto">
                <button class="btn btn-outline-secondary">Apply</button>
            </div>
            <div class="col-auto">
                <a href="{{ route('users.index') }}" class="btn btn-outline-dark">Reset</a>
            </div>
        </form>

        @can('create', App\Models\User::class)
            <a href="{{ route('users.create') }}" class="btn btn-primary">Add User</a>
        @endcan
    </div>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>User</th>
                    <th>Emp #</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
                </thead>
                <tbody>
                @forelse($users as $u)
                    <tr>
                        <td>{{ $u->id }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <x-avatar :user="$u" size="sm" />
                                <div class="lh-sm">
                                    <a href="{{ route('users.show', $u) }}" class="fw-semibold text-decoration-none">{{ $u->name }}</a>
                                    <div class="text-muted small">{{ '@'.$u->username }}</div>
                                </div>
                            </div>
                        </td>
                        <td>{{ $u->vis_number }}</td>
                        <td>{{ $u->email }}</td>
                        <td>
                            <span class="badge bg-secondary">{{ strtoupper($u->role->value) }}</span>
                        </td>
                        <td>
                            @php
                                $map = [
                                    'active' => 'success',
                                    'not_active' => 'warning',
                                    'pinned' => 'info',
                                    'blocked' => 'danger',
                                ];
                                $cls = $map[$u->profile_status->value] ?? 'secondary';
                            @endphp
                            <span class="badge bg-{{ $cls }}">{{ str_replace('_',' ', $u->profile_status->value) }}</span>
                        </td>
                        <td class="text-end">
                            @can('view', $u)
                                <a class="btn btn-sm btn-outline-secondary" href="{{ route('users.show', $u) }}">View</a>
                            @endcan
                            @can('update', $u)
                                <a class="btn btn-sm btn-outline-primary" href="{{ route('users.edit', $u) }}">Edit</a>
                            @endcan
                                @can('delete', $u)
                                    <form method="POST" action="{{ route('users.destroy', $u) }}" class="d-inline" onsubmit="return confirm('Delete this user?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger">Delete</button>
                                    </form>
                                @endcan

                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">
                            No users found matching your filters.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $users->links() }}
    </div>
@endsection
