@extends('layouts.app')

@section('title', '2FA Management')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-shield-alt"></i>
                        Two-Factor Authentication Management
                    </h3>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="card bg-primary text-white">
                                <div class="card-body">
                                    <h4>{{ $users->where('two_factor_enabled', true)->count() }}</h4>
                                    <p class="mb-0">Users with 2FA Enabled</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-warning text-white">
                                <div class="card-body">
                                    <h4>{{ $users->where('two_factor_enabled', false)->count() }}</h4>
                                    <p class="mb-0">Users without 2FA</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-info text-white">
                                <div class="card-body">
                                    <h4>{{ $users->total() }}</h4>
                                    <p class="mb-0">Total Users</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-success text-white">
                                <div class="card-body">
                                    <h4>{{ $users->where('two_factor_enabled', true)->count() > 0 ? number_format(($users->where('two_factor_enabled', true)->count() / $users->total()) * 100, 1) : 0 }}%</h4>
                                    <p class="mb-0">2FA Adoption Rate</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>User</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>2FA Status</th>
                                    <th>Setup Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($users as $user)
                                    <tr>
                                        <td>{{ $user->username }}</td>
                                        <td>{{ $user->email }}</td>
                                        <td>
                                            <span class="badge badge-{{ $user->role === 'admin' ? 'danger' : ($user->role === 'teacher' ? 'primary' : 'secondary') }}">
                                                {{ ucfirst($user->role) }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($user->two_factor_enabled)
                                                <span class="badge badge-success">
                                                    <i class="fas fa-check"></i> Enabled
                                                </span>
                                            @else
                                                <span class="badge badge-warning">
                                                    <i class="fas fa-times"></i> Not Setup
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            {{ $user->two_factor_setup_at ? $user->two_factor_setup_at->format('M d, Y H:i') : 'N/A' }}
                                        </td>
                                        <td>
                                            @if($user->two_factor_enabled)
                                                <button type="button" 
                                                        class="btn btn-danger btn-sm" 
                                                        data-toggle="modal" 
                                                        data-target="#resetModal{{ $user->user_id }}">
                                                    <i class="fas fa-undo"></i> Reset 2FA
                                                </button>
                                            @else
                                                <span class="text-muted">No action needed</span>
                                            @endif
                                        </td>
                                    </tr>

                                    <!-- Reset Modal -->
                                    @if($user->two_factor_enabled)
                                        <div class="modal fade" id="resetModal{{ $user->user_id }}" tabindex="-1">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Reset 2FA for {{ $user->username }}</h5>
                                                        <button type="button" class="close" data-dismiss="modal">
                                                            <span>&times;</span>
                                                        </button>
                                                    </div>
                                                    <form method="POST" action="{{ route('admin.two-factor.reset', $user->user_id) }}">
                                                        @csrf
                                                        <div class="modal-body">
                                                            <div class="alert alert-warning">
                                                                <i class="fas fa-exclamation-triangle"></i>
                                                                <strong>Warning:</strong> This will disable 2FA for {{ $user->username }} ({{ $user->email }}). 
                                                                The user will be required to set up 2FA again on their next login.
                                                            </div>

                                                            <div class="mb-3">
                                                                <label for="password{{ $user->user_id }}" class="form-label">Your Admin Password</label>
                                                                <input type="password" 
                                                                       class="form-control" 
                                                                       id="password{{ $user->user_id }}" 
                                                                       name="password" 
                                                                       required>
                                                            </div>

                                                            <div class="mb-3">
                                                                <label for="reason{{ $user->user_id }}" class="form-label">Reason for Reset</label>
                                                                <textarea class="form-control" 
                                                                          id="reason{{ $user->user_id }}" 
                                                                          name="reason" 
                                                                          rows="3" 
                                                                          placeholder="e.g., User lost access to authenticator app"
                                                                          required></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                                            <button type="submit" class="btn btn-danger">
                                                                <i class="fas fa-undo"></i> Reset 2FA
                                                            </button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    {{ $users->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
