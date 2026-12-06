<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (!Auth::check()) {
            if (in_array('admin', $roles, true)) {
                return redirect()->guest(route('admin.login'))->with('error', 'Silakan login sebagai Admin terlebih dahulu.');
            }
            if (in_array('worker', $roles, true)) {
                return redirect()->guest(route('worker.login'))->with('error', 'Silakan login sebagai Worker terlebih dahulu.');
            }
            return redirect()->guest(route('member.login'))->with('error', 'Silakan login sebagai Member terlebih dahulu.');
        }

        $user = Auth::user();

        if (!$user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('home')->with('error', 'Akun Anda dinonaktifkan oleh Administrator.');
        }

        if (!in_array($user->role, $roles, true)) {
            abort(403, 'Akses Ditolak: Anda tidak memiliki wewenang untuk membuka halaman ini.');
        }

        return $next($request);
    }
}

