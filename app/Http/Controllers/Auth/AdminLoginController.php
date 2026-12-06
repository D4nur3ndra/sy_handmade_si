<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AdminLoginController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check()) {
            if (Auth::user()->isAdmin()) {
                return redirect()->route('admin.dashboard');
            }
            Auth::logout();
        }
        return view('auth.admin-login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $throttleKey = Str::transliterate(Str::lower($credentials['email']) . '|' . $request->ip());

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            return back()->with('error', "Terlalu banyak percobaan login. Coba lagi dalam {$seconds} detik.");
        }

        if (Auth::attempt(['email' => $credentials['email'], 'password' => $credentials['password']], $request->boolean('remember'))) {
            $user = Auth::user();

            if (!$user->isAdmin() || !$user->is_active) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                RateLimiter::hit($throttleKey, 60);

                AuditLogService::log(
                    $user->id,
                    'failed_admin_login_role_mismatch',
                    'User',
                    $user->id,
                    null,
                    ['ip' => $request->ip(), 'reason' => 'Non-admin or inactive attempted admin login']
                );

                return back()->with('error', 'Kredensial tidak valid atau akun tidak memiliki hak akses Administrator.');
            }

            RateLimiter::clear($throttleKey);
            $request->session()->regenerate();

            AuditLogService::log(
                $user->id,
                'admin_login_success',
                'User',
                $user->id,
                null,
                ['ip' => $request->ip()]
            );

            return redirect()->intended(route('admin.dashboard'));
        }

        RateLimiter::hit($throttleKey, 60);

        AuditLogService::log(
            null,
            'failed_admin_login',
            'User',
            null,
            null,
            ['email' => $credentials['email'], 'ip' => $request->ip()]
        );

        return back()->withInput($request->only('email'))->with('error', 'Email atau password yang Anda masukkan salah.');
    }
}

