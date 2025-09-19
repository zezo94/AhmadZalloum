@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <a href="{{ route('deletions.index') }}" class="btn btn-outline-secondary mb-3">Back</a>

        <div class="card shadow-sm">
            <div class="card-header">Request #{{ $dr->id }} — {{ $dr->status }}</div>
            <div class="card-body">
                <dl class="row">
                    <dt class="col-sm-3">Requester</dt><dd class="col-sm-9">{{ $dr->requester?->name }}</dd>
                    <dt class="col-sm-3">Subject</dt><dd class="col-sm-9">{{ $dr->subject_type }} #{{ $dr->subject_id }}</dd>
                    <dt class="col-sm-3">Reason</dt><dd class="col-sm-9">{{ $dr->reason ?? '-' }}</dd>
                    <dt class="col-sm-3">Message</dt><dd class="col-sm-9">{{ $dr->message ?? '-' }}</dd>
                </dl>

                @if($dr->status === 'pending')
                    <div class="d-flex gap-2">
                        <form method="POST" action="{{ route('deletions.approve', $dr) }}">
                            @csrf @method('PATCH')
                            <button class="btn btn-success"><i class="bi bi-check2 me-1"></i> Approve & Archive</button>
                        </form>
                        <form method="POST" action="{{ route('deletions.reject', $dr) }}">
                            @csrf @method('PATCH')
                            <button class="btn btn-outline-danger"><i class="bi bi-x me-1"></i> Reject</button>
                        </form>
                    </div>
                @else
                    <div class="alert alert-info mt-3 mb-0">
                        This request is already {{ $dr->status }}.
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
