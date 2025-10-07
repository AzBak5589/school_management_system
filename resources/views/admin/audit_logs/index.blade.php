@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Audit Logs</h3>
</div>

<div class="card mb-3">
    <div class="card-body">
        <form class="row g-2" method="GET" action="{{ route('admin.audit-logs.index') }}">
            <div class="col-md-2">
                <input type="text" name="user_id" value="{{ request('user_id') }}" class="form-control" placeholder="User ID">
            </div>
            <div class="col-md-3">
                <input type="text" name="model_type" value="{{ request('model_type') }}" class="form-control" placeholder="Model Type (e.g. App\\Models\\Payment)">
            </div>
            <div class="col-md-2">
                <select name="action" class="form-select">
                    <option value="">Any Action</option>
                    @foreach(['created','updated','deleted','impersonation_started','impersonation_stopped'] as $a)
                        <option value="{{ $a }}" @selected(request('action')===$a)>{{ ucfirst($a) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <input type="date" name="from" value="{{ request('from') }}" class="form-control" placeholder="From">
            </div>
            <div class="col-md-2">
                <input type="date" name="to" value="{{ request('to') }}" class="form-control" placeholder="To">
            </div>
            <div class="col-md-1">
                <button class="btn btn-primary w-100" type="submit">Filter</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-striped mb-0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>When</th>
                    <th>User</th>
                    <th>Role</th>
                    <th>Action</th>
                    <th>Model</th>
                    <th>Model ID</th>
                    <th>Request</th>
                    <th>IP</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                    <tr>
                        <td><a href="{{ route('admin.audit-logs.show', $log->id) }}">{{ $log->id }}</a></td>
                        <td>{{ $log->created_at->format('Y-m-d H:i') }}</td>
                        <td>{{ $log->user_id ?? '—' }}</td>
                        <td>{{ $log->user_role ?? '—' }}</td>
                        <td><span class="badge bg-secondary">{{ $log->action }}</span></td>
                        <td class="text-break" style="max-width:250px">{{ $log->model_type }}</td>
                        <td>{{ $log->model_id }}</td>
                        <td class="text-break" style="max-width:160px">{{ $log->request_id }}</td>
                        <td class="text-break" style="max-width:160px">{{ $log->ip }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center py-4">No logs found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">
        {{ $logs->links() }}
    </div>
</div>
@endsection
