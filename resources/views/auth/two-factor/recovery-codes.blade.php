@extends('layouts.app')

@section('title', 'Recovery Codes')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">
                        <i class="fas fa-key text-success"></i>
                        Two-Factor Authentication Enabled
                    </h4>
                </div>
                <div class="card-body">
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i>
                        <strong>Success!</strong> Two-factor authentication has been enabled for your account.
                    </div>

                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle"></i>
                        <strong>Important:</strong> Save these recovery codes in a secure location. 
                        You can use them to access your account if you lose your authenticator device.
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <h5>Your Recovery Codes</h5>
                            <div class="card bg-light">
                                <div class="card-body">
                                    <div class="row">
                                        @foreach($recoveryCodes as $index => $code)
                                            <div class="col-6 mb-2">
                                                <code class="d-block p-2 bg-white border rounded">{{ $code }}</code>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mt-3">
                                <button onclick="printCodes()" class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-print"></i> Print Codes
                                </button>
                                <button onclick="downloadCodes()" class="btn btn-outline-secondary btn-sm">
                                    <i class="fas fa-download"></i> Download
                                </button>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <h5>Important Information</h5>
                            <ul>
                                <li><strong>Each code can only be used once</strong></li>
                                <li>Store these codes in a secure password manager</li>
                                <li>Don't share these codes with anyone</li>
                                <li>You can generate new codes anytime from your profile</li>
                                <li>Contact your administrator if you lose access</li>
                            </ul>

                            <div class="mt-4">
                                <h6>Next Steps:</h6>
                                <ol>
                                    <li>Save these recovery codes securely</li>
                                    <li>Test your authenticator app</li>
                                    <li>Continue to your dashboard</li>
                                </ol>
                            </div>
                        </div>
                    </div>

                    <div class="text-center mt-4">
                        @php
                            $dashboardRoute = match(auth()->user()->role) {
                                'admin' => 'admin.dashboard',
                                'teacher' => 'teacher.dashboard', 
                                'student' => 'student.dashboard',
                                default => 'profile.show'
                            };
                        @endphp
                        <a href="{{ route($dashboardRoute) }}" class="btn btn-primary btn-lg">
                            <i class="fas fa-arrow-right"></i> Continue to Dashboard
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function printCodes() {
    const codes = @json($recoveryCodes);
    const printWindow = window.open('', '_blank');
    printWindow.document.write(`
        <html>
        <head>
            <title>2FA Recovery Codes</title>
            <style>
                body { font-family: Arial, sans-serif; padding: 20px; }
                .header { text-align: center; margin-bottom: 30px; }
                .codes { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
                .code { background: #f8f9fa; padding: 10px; border: 1px solid #ddd; font-family: monospace; }
                .warning { background: #fff3cd; border: 1px solid #ffeaa7; padding: 15px; margin: 20px 0; }
            </style>
        </head>
        <body>
            <div class="header">
                <h2>Two-Factor Authentication Recovery Codes</h2>
                <p>Account: ${window.location.hostname}</p>
                <p>Generated: ${new Date().toLocaleString()}</p>
            </div>
            <div class="warning">
                <strong>IMPORTANT:</strong> Keep these codes secure and private. Each code can only be used once.
            </div>
            <div class="codes">
                ${codes.map(code => `<div class="code">${code}</div>`).join('')}
            </div>
        </body>
        </html>
    `);
    printWindow.document.close();
    printWindow.print();
}

function downloadCodes() {
    const codes = @json($recoveryCodes);
    const content = `Two-Factor Authentication Recovery Codes\n` +
                   `Generated: ${new Date().toLocaleString()}\n` +
                   `Account: ${window.location.hostname}\n\n` +
                   `IMPORTANT: Keep these codes secure and private. Each code can only be used once.\n\n` +
                   codes.join('\n');
    
    const blob = new Blob([content], { type: 'text/plain' });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = '2fa-recovery-codes.txt';
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    window.URL.revokeObjectURL(url);
}
</script>
@endsection
