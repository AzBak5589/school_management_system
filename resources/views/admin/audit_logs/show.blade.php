@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Audit Log #{{ $log->id }}</h3>
    <a href="{{ route('admin.audit-logs.index') }}" class="btn btn-outline-secondary btn-sm">Back</a>
</div>

<div class="row g-3">
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-header">Meta</div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-5">When</dt>
                    <dd class="col-7">{{ $log->created_at->format('Y-m-d H:i:s') }}</dd>

                    <dt class="col-5">User ID</dt>
                    <dd class="col-7">{{ $log->user_id ?? '—' }}</dd>

                    <dt class="col-5">Role</dt>
                    <dd class="col-7">{{ $log->user_role ?? '—' }}</dd>

                    <dt class="col-5">Action</dt>
                    <dd class="col-7"><span class="badge bg-secondary">{{ $log->action }}</span></dd>

                    <dt class="col-5">Model</dt>
                    <dd class="col-7 text-break">{{ $log->model_type }}</dd>

                    <dt class="col-5">Model ID</dt>
                    <dd class="col-7">{{ $log->model_id }}</dd>

                    <dt class="col-5">Request ID</dt>
                    <dd class="col-7 text-break">{{ $log->request_id }}</dd>

                    <dt class="col-5">IP</dt>
                    <dd class="col-7 text-break">{{ $log->ip }}</dd>

                    <dt class="col-5">User Agent</dt>
                    <dd class="col-7 text-break">{{ $log->user_agent }}</dd>
                </dl>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-header">Before</div>
            <div class="card-body">
                <pre class="mb-0"><code class="language-json">{{ json_encode($log->before, JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES) }}</code></pre>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-header">After</div>
            <div class="card-body">
                <pre class="mb-0"><code class="language-json">{{ json_encode($log->after, JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES) }}</code></pre>
            </div>
        </div>
    </div>
</div>
@endsection
