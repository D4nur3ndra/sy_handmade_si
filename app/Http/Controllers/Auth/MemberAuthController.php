<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AuditLogService;
use App\Services\PhotoStorageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class MemberAuthController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect()->route('member.dashboard');
        }
        return view('auth.member-login');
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

            if (!$user->is_active) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return back()->with('error', 'Akun Anda dinonaktifkan. Silakan hubungi customer service.');
            }

            // Redirect according to actual role
            RateLimiter::clear($throttleKey);
            $request->session()->regenerate();

            AuditLogService::log($user->id, 'member_login_success', 'User', $user->id, null, ['ip' => $request->ip()]);

            if ($user->isAdmin()) {
                return redirect()->route('admin.dashboard');
            } elseif ($user->isWorker()) {
                return redirect()->route('worker.dashboard');
            }

            return redirect()->intended(route('member.dashboard'));
        }

        RateLimiter::hit($throttleKey, 60);

        AuditLogService::log(null, 'failed_member_login', 'User', null, null, ['email' => $credentials['email'], 'ip' => $request->ip()]);

        return back()->withInput($request->only('email'))->with('error', 'Email atau kata sandi tidak cocok.');
    }

    public function showRegisterForm()
    {
        if (Auth::check()) {
            return redirect()->route('member.dashboard');
        }
        return view('auth.member-register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150|unique:users,email',
            'phone' => ['required', 'string', 'max:20', 'regex:/^(\+62|62|0)[0-9]{8,15}$/'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
            'photo' => 'nullable|file|mimes:jpg,jpeg,png|max:2048',
        ], [
            'email.unique' => 'Email ini sudah terdaftar. Silakan login.',
            'phone.regex' => 'Format nomor WhatsApp tidak valid.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'photo.mimes' => 'Format foto profil hanya boleh JPG, JPEG, atau PNG.',
            'photo.max' => 'Ukuran foto profil maksimal 2 MB.',
        ]);

        $user = User::create([
            'name' => trim($validated['name']),
            'email' => trim($validated['email']),
            'phone' => trim($validated['phone']),
            'password' => Hash::make($validated['password']),
            'role' => 'member', // Strictly member role
            'email_verified_at' => now(),
            'is_active' => true,
        ]);

        if ($request->hasFile('photo')) {
            try {
                PhotoStorageService::storeAvatar($user, $request->file('photo'));
            } catch (\Exception $e) {
                // Non-fatal if photo fails during registration
            }
        }

        Auth::login($user);
        $request->session()->regenerate();

        AuditLogService::log($user->id, 'member_registered', 'User', $user->id, null, ['email' => $user->email]);

        return redirect()->route('member.dashboard')->with('success', 'Selamat datang di SY Handmade! Akun Anda berhasil dibuat.');
    }
}

