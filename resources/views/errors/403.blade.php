@extends('layouts.app')

@section('title', 'Access Denied')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow-lg border-0">
                <div class="card-body text-center py-5">
                    <!-- Error Icon -->
                    <div class="mb-4">
                        <i class="fas fa-shield-alt text-danger" style="font-size: 4rem;"></i>
                    </div>
                    
                    <!-- Error Title -->
                    <h1 class="display-4 text-danger mb-3">403</h1>
                    <h2 class="h4 text-dark mb-4">Access Denied</h2>
                    
                    <!-- Error Message -->
                    <div class="alert alert-danger border-0 shadow-sm mb-4">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>You are not authorized to access this resource.</strong>
                        <br>
                        <small class="text-muted mt-2 d-block">
                            This could be because you don't have the required permissions or you're trying to access a resource that doesn't belong to you.
                        </small>
                    </div>
                    
                    <!-- Helpful Information -->
                    <div class="mb-4">
                        <p class="text-muted">
                            If you believe this is an error, please contact your system administrator or try one of the options below:
                        </p>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center">
                        <a href="javascript:history.back()" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Go Back
                        </a>
                        
                        @if(auth()->check())
                            @if(auth()->user()->role === 'admin')
                                <a href="{{ route('admin.dashboard') }}" class="btn btn-primary">
                                    <i class="fas fa-home me-2"></i>Admin Dashboard
                                </a>
                            @elseif(auth()->user()->role === 'teacher')
                                <a href="{{ route('teacher.dashboard') }}" class="btn btn-primary">
                                    <i class="fas fa-home me-2"></i>Teacher Dashboard
                                </a>
                            @elseif(auth()->user()->role === 'student')
                                <a href="{{ route('student.dashboard') }}" class="btn btn-primary">
                                    <i class="fas fa-home me-2"></i>Student Dashboard
                                </a>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="btn btn-primary">
                                <i class="fas fa-sign-in-alt me-2"></i>Login
                            </a>
                        @endif
                        
                        <a href="{{ route('profile.show') }}" class="btn btn-outline-info">
                            <i class="fas fa-user me-2"></i>My Profile
                        </a>
                    </div>
                    
                    <!-- Additional Help -->
                    <div class="mt-5 pt-4 border-top">
                        <p class="text-muted small mb-2">
                            <i class="fas fa-info-circle me-1"></i>
                            Need help? Contact your system administrator
                        </p>
                        <p class="text-muted small">
                            Error Code: 403 | {{ now()->format('Y-m-d H:i:s') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.card {
    border-radius: 15px;
}

.btn {
    border-radius: 8px;
    padding: 10px 20px;
    font-weight: 500;
}

.alert {
    border-radius: 10px;
}

.gap-3 {
    gap: 1rem !important;
}

@media (max-width: 576px) {
    .display-4 {
        font-size: 3rem;
    }
    
    .d-flex.flex-column.flex-sm-row {
        flex-direction: column !important;
    }
    
    .btn {
        margin-bottom: 0.5rem;
    }
}
</style>
@endsection
