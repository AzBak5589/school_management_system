<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use PragmaRX\Google2FA\Google2FA;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use App\Models\User;

class TwoFactorController extends Controller
{
    protected $google2fa;

    public function __construct()
    {
        $this->google2fa = new Google2FA();
    }

    /**
     * Show 2FA setup page
     */
    public function setup()
    {
        $user = Auth::user();
        
        // If already enabled, redirect to appropriate dashboard
        if ($user->two_factor_enabled) {
            return $this->redirectToDashboard($user);
        }

        // Generate secret if not exists
        if (!$user->two_factor_secret) {
            $secret = $this->google2fa->generateSecretKey();
            $user->update(['two_factor_secret' => encrypt($secret)]);
        } else {
            $secret = decrypt($user->two_factor_secret);
        }

        // Generate QR code
        $qrCodeUrl = $this->google2fa->getQRCodeUrl(
            config('app.name'),
            $user->email,
            $secret
        );

        return view('auth.two-factor.setup', compact('qrCodeUrl', 'secret'));
    }

    /**
     * Verify and enable 2FA
     */
    public function verify(Request $request)
    {
        $request->validate([
            'code' => 'required|string|size:6',
        ]);

        $user = Auth::user();
        $secret = decrypt($user->two_factor_secret);

        if (!$this->google2fa->verifyKey($secret, $request->code)) {
            return back()->withErrors(['code' => 'Invalid verification code.']);
        }

        // Generate recovery codes
        $recoveryCodes = $this->createRecoveryCodes();

        $user->update([
            'two_factor_enabled' => true,
            'two_factor_confirmed_at' => now(),
            'two_factor_setup_at' => now(),
            'two_factor_recovery_codes' => $recoveryCodes,
        ]);

        return view('auth.two-factor.recovery-codes', compact('recoveryCodes'));
    }

    /**
     * Show 2FA challenge page
     */
    public function challenge()
    {
        return view('auth.two-factor.challenge');
    }

    /**
     * Verify 2FA code during login
     */
    public function verifyChallenge(Request $request)
    {
        $request->validate([
            'code' => 'required|string',
        ]);

        $user = Auth::user();
        
        if (!$user || !$user->two_factor_enabled) {
            return redirect()->route('login');
        }

        $secret = decrypt($user->two_factor_secret);
        $code = $request->code;

        // Check if it's a recovery code
        if (strlen($code) > 6) {
            return $this->verifyRecoveryCode($user, $code);
        }

        // Verify TOTP code
        if ($this->google2fa->verifyKey($secret, $code)) {
            session(['2fa_verified' => true]);
            return redirect()->intended($this->getDashboardRoute($user));
        }

        return back()->withErrors(['code' => 'Invalid verification code.']);
    }

    /**
     * Verify recovery code
     */
    protected function verifyRecoveryCode($user, $code)
    {
        $recoveryCodes = $user->two_factor_recovery_codes ?? [];
        
        if (in_array($code, $recoveryCodes)) {
            // Remove used recovery code
            $recoveryCodes = array_diff($recoveryCodes, [$code]);
            $user->update(['two_factor_recovery_codes' => $recoveryCodes]);
            
             session(['2fa_verified' => true]);
            return redirect()->intended($this->getDashboardRoute($user))
                ->with('warning', 'You used a recovery code. Please generate new recovery codes.');
        }

        return back()->withErrors(['code' => 'Invalid recovery code.']);
    }

    /**
     * Generate new recovery codes
     */
    public function generateRecoveryCodes()
    {
        $user = Auth::user();
        
        if (!$user->two_factor_enabled) {
            abort(403);
        }

        $recoveryCodes = $this->createRecoveryCodes();
        $user->update(['two_factor_recovery_codes' => $recoveryCodes]);

        return view('auth.two-factor.recovery-codes', compact('recoveryCodes'));
    }

    /**
     * Admin: Reset user's 2FA
     */
    public function adminReset(Request $request, $userId)
    {
        // Only admin can reset 2FA
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $request->validate([
            'password' => 'required|string',
            'reason' => 'required|string|max:500',
        ]);

        // Verify admin password
        if (!Hash::check($request->password, Auth::user()->password)) {
            return back()->withErrors(['password' => 'Invalid password.']);
        }

        $user = User::findOrFail($userId);

        // Log the reset action
        \Log::warning("2FA Reset by Admin", [
            'admin_id' => Auth::id(),
            'admin_email' => Auth::user()->email,
            'target_user_id' => $user->user_id,
            'target_user_email' => $user->email,
            'reason' => $request->reason,
            'timestamp' => now(),
        ]);

        // Reset 2FA
        $user->update([
            'two_factor_secret' => null,
            'two_factor_recovery_codes' => null,
            'two_factor_confirmed_at' => null,
            'two_factor_enabled' => false,
            'two_factor_setup_at' => null,
        ]);

        return redirect()->back()
            ->with('success', "2FA has been reset for {$user->email}. User will be required to set up 2FA on next login.");
    }

    /**
     * Admin: View 2FA management page
     */
    public function adminManage()
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $users = User::select('user_id', 'username', 'email', 'role', 'two_factor_enabled', 'two_factor_setup_at')
            ->orderBy('username')
            ->paginate(20);

        return view('admin.two-factor.manage', compact('users'));
    }

     /**
     * Create recovery codes
     */
    protected function createRecoveryCodes(): array
    {
        return collect(range(1, 8))->map(function () {
            return Str::random(10);
        })->toArray();
    }

    /**
     * Get dashboard route based on user role
     */
    protected function getDashboardRoute($user): string
    {
        return match($user->role) {
            'admin' => route('admin.dashboard'),
            'teacher' => route('teacher.dashboard'),
            'student' => route('student.dashboard'),
            default => route('profile.show')
        };
    }

    /**
     * Redirect to dashboard based on user role
     */
    protected function redirectToDashboard($user)
    {
        return redirect($this->getDashboardRoute($user));
    }
    /**
     * Disable 2FA (for user themselves)
     */
    public function disable(Request $request)
    {
        $request->validate([
            'password' => 'required|string',
            'code' => 'required|string|size:6',
        ]);

        $user = Auth::user();

        // Verify password
        if (!Hash::check($request->password, $user->password)) {
            return back()->withErrors(['password' => 'Invalid password.']);
        }

        // Verify 2FA code
        $secret = decrypt($user->two_factor_secret);
        if (!$this->google2fa->verifyKey($secret, $request->code)) {
            return back()->withErrors(['code' => 'Invalid verification code.']);
        }

        // Disable 2FA
        $user->update([
            'two_factor_secret' => null,
            'two_factor_recovery_codes' => null,
            'two_factor_confirmed_at' => null,
            'two_factor_enabled' => false,
            'two_factor_setup_at' => null,
        ]);

        return redirect()->route('profile.security')
            ->with('success', '2FA has been disabled. You will need to set it up again on your next login.');
    }
}
