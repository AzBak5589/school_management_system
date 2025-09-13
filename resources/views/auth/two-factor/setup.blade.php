@extends('layouts.app')

@section('title', 'Two-Factor Authentication Setup')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">
                        <i class="fas fa-shield-alt text-primary"></i>
                        Two-Factor Authentication Setup
                    </h4>
                    <small class="text-muted">Required for all users</small>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i>
                        <strong>Security Notice:</strong> Two-factor authentication is mandatory for all users. 
                        Please complete the setup to continue using the system.
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <h5>Step 1: Install Authenticator App</h5>
                            <p>Download and install one of these authenticator apps:</p>
                            <ul>
                                <li><strong>Google Authenticator</strong> (iOS/Android)</li>
                                <li><strong>Microsoft Authenticator</strong> (iOS/Android)</li>
                                <li><strong>Authy</strong> (iOS/Android/Desktop)</li>
                            </ul>

                            <h5 class="mt-4">Step 2: Scan QR Code</h5>
                            <p>Open your authenticator app and scan this QR code:</p>
                            <div class="text-center mb-3">
                                <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data={{ urlencode($qrCodeUrl) }}" 
                                     alt="2FA QR Code" class="img-fluid border">
                            </div>
                            
                            <div class="alert alert-secondary">
                                <strong>Can't scan?</strong> Manually enter this key:
                                <br><code>{{ $secret }}</code>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <h5>Step 3: Verify Setup</h5>
                            <p>Enter the 6-digit code from your authenticator app:</p>

                            <form method="POST" action="{{ route('two-factor.verify') }}">
                                @csrf
                                <div class="mb-3">
                                    <label for="code" class="form-label">Verification Code</label>
                                    <input type="text" 
                                           class="form-control form-control-lg text-center @error('code') is-invalid @enderror" 
                                           id="code" 
                                           name="code" 
                                           placeholder="000000"
                                           maxlength="6"
                                           pattern="[0-9]{6}"
                                           autocomplete="off"
                                           required>
                                    @error('code')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <button type="submit" class="btn btn-primary btn-lg w-100">
                                    <i class="fas fa-check"></i> Verify & Enable 2FA
                                </button>
                            </form>

                            <div class="mt-4">
                                <h6>Important Notes:</h6>
                                <ul class="small text-muted">
                                    <li>Keep your authenticator app secure</li>
                                    <li>You'll receive recovery codes after setup</li>
                                    <li>Store recovery codes in a safe place</li>
                                    <li>Contact admin if you lose access</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('code').addEventListener('input', function(e) {
    // Only allow numbers
    this.value = this.value.replace(/[^0-9]/g, '');
    
    // Auto-submit when 6 digits entered
    if (this.value.length === 6) {
        this.form.submit();
    }
});
</script>
@endsection
