@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <h4 class="mb-3">Deletion Requests</h4>

        <form class="row g-2 mb-3">
            <div class="col-auto">
                <select name="status" class="form-select" onchange="this.form.submit()">
                    @foreach(['pending','approved','rejected'] as $s)
                        <option value="{{ $s }}" @selected($status==$s)>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
            </div>
        </form>

        <div class="card shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                    <tr>
                        <th>#</th><th>When</th><th>Requester</th><th>Subject</th><th>Status</th><th></th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($items as $dr)
                        <tr>
                            <td>{{ $dr->id }}</td>
                            <td class="text-nowrap">{{ $dr->created_at }}</td>
                            <td>{{ $dr->requester?->name }}</td>
                            <td>{{ class_basename($dr->subject_type) }} #{{ $dr->subject_id }}</td>
                            <td><span class="badge bg-{{ $dr->status === 'pending' ? 'warning' : ($dr->status === 'approved' ? 'success' : 'secondary') }}">{{ $dr->status }}</span></td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-outline-primary" href="{{ route('deletions.show', $dr) }}">Open</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center py-4 text-muted">No requests.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-3">{{ $items->links() }}</div>
    </div>
@endsection
