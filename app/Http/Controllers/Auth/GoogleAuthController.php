<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class GoogleAuthController extends Controller
{
    public function redirect()
    {
        if (!config('services.google.client_id')) {
            return redirect()->route('member.login')->with('error', 'Integrasi Google Login belum dikonfigurasi di server.');
        }

        return Socialite::driver('google')->redirect();
    }

    public function callback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Exception $e) {
            return redirect()->route('member.login')->with('error', 'Gagal melakukan otentikasi dengan Google: ' . $e->getMessage());
        }

        $email = $googleUser->getEmail();
        $googleId = $googleUser->getId();

        $user = User::where('google_id', $googleId)->orWhere('email', $email)->first();

        if ($user) {
            // If user exists, update google_id if not set
            if (!$user->google_id) {
                $user->update(['google_id' => $googleId]);
            }

            if (!$user->is_active) {
                return redirect()->route('member.login')->with('error', 'Akun Anda dinonaktifkan.');
            }

            Auth::login($user);
            request()->session()->regenerate();

            AuditLogService::log($user->id, 'google_login_success', 'User', $user->id);

            if ($user->isAdmin()) {
                return redirect()->route('admin.dashboard');
            } elseif ($user->isWorker()) {
                return redirect()->route('worker.dashboard');
            }

            return redirect()->route('member.dashboard');
        }

        // Create new member user strictly as 'member'
        $newUser = User::create([
            'name' => $googleUser->getName() ?: 'Member SY',
            'email' => $email,
            'google_id' => $googleId,
            'password' => Hash::make(Str::random(24)),
            'role' => 'member', // Strictly member
            'email_verified_at' => now(),
            'is_active' => true,
        ]);

        Auth::login($newUser);
        request()->session()->regenerate();

        AuditLogService::log($newUser->id, 'google_register_success', 'User', $newUser->id);

        return redirect()->route('member.dashboard')->with('success', 'Akun berhasil terhubung dengan Google!');
    }
}

