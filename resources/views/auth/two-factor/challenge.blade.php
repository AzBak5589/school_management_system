@extends('layouts.app')

@section('title', 'Two-Factor Authentication')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header text-center">
                    <h4 class="mb-0">
                        <i class="fas fa-shield-alt text-primary"></i>
                        Two-Factor Authentication
                    </h4>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        <p>Please enter the 6-digit code from your authenticator app to continue.</p>
                    </div>

                    <form method="POST" action="{{ route('two-factor.verify-challenge') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="code" class="form-label">Authentication Code</label>
                            <input type="text" 
                                   class="form-control form-control-lg text-center @error('code') is-invalid @enderror" 
                                   id="code" 
                                   name="code" 
                                   placeholder="000000"
                                   maxlength="10"
                                   autocomplete="off"
                                   autofocus
                                   required>
                            @error('code')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">
                                Enter your 6-digit code or a recovery code
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg w-100 mb-3">
                            <i class="fas fa-sign-in-alt"></i> Verify
                        </button>
                    </form>

                    <div class="text-center">
                        <hr>
                        <p class="small text-muted">
                            Lost access to your authenticator app?<br>
                            Use one of your recovery codes or contact your administrator.
                        </p>
                        
                        <a href="{{ route('logout') }}" 
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                           class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-sign-out-alt"></i> Sign Out
                        </a>
                        
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('code').addEventListener('input', function(e) {
    // Allow numbers and letters for recovery codes
    this.value = this.value.replace(/[^0-9a-zA-Z]/g, '');
    
    // Auto-submit when 6 digits entered (for TOTP codes)
    if (this.value.length === 6 && /^\d{6}$/.test(this.value)) {
        this.form.submit();
    }
});
</script>
@endsection
