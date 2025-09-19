@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <a href="{{ url()->previous() }}" class="btn btn-outline-secondary mb-3">Back</a>

        <div class="card shadow-sm">
            <div class="card-header">Log #{{ $log->id }}</div>
            <div class="card-body">
                <dl class="row">
                    <dt class="col-sm-3">Time        :</dt><dd class="col-sm-9">{{ $log->created_at }}</dd>
                    <dt class="col-sm-3">User        :</dt><dd class="col-sm-9">{{ $log->user?->name ?? 'Guest' }}</dd>
                    <dt class="col-sm-3">Session     :</dt><dd class="col-sm-9">{{ $log->session_id }}</dd>
                    <dt class="col-sm-3">Action      :</dt><dd class="col-sm-9">{{ $log->action }}</dd>
                    <dt class="col-sm-3">Path        :</dt><dd class="col-sm-9">{{ $log->path }}</dd>
                    <dt class="col-sm-3">Route       :</dt><dd class="col-sm-9">{{ $log->route_name }}</dd>
                    <dt class="col-sm-3">Method      :</dt><dd class="col-sm-9">{{ $log->method }}</dd>
                    <dt class="col-sm-3">Status      :</dt><dd class="col-sm-9">{{ $log->status }}</dd>
                    <dt class="col-sm-3">Latency     :</dt><dd class="col-sm-9">{{ $log->latency_ms }} ms</dd>
                    <dt class="col-sm-3">IP          :</dt><dd class="col-sm-9">{{ $log->ip }}</dd>
                    <dt class="col-sm-3">User Agent  :</dt><dd class="col-sm-9"><small class="text-muted">{{ $log->user_agent }}</small></dd>
                    <dt class="col-sm-3">Referer     :</dt><dd class="col-sm-9">{{ $log->referer }}</dd>
                    <dt class="col-sm-3">Token       :</dt><dd class="col-sm-9">{{ $log->token_name }} #{{ $log->token_id }}</dd>
                    <dt class="col-sm-3">Subject     :</dt><dd class="col-sm-9">{{ $log->subject_type }} #{{ $log->subject_id }}</dd>
                    <dt class="col-sm-3">Message     :</dt><dd class="col-sm-9">{{ $log->message }}</dd>
                    <dt class="col-sm-3">Properties  :</dt>
                    <dd class="col-sm-9">
                        <pre class="mb-0">{{ json_encode($log->properties, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
                    </dd>
                </dl>
            </div>
        </div>
    </div>
@endsection
