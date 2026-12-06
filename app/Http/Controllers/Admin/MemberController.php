<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'member')->withCount('orders');

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $members = $query->latest()->paginate(12)->withQueryString();

        return view('admin.members.index', compact('members'));
    }

    public function toggleStatus(User $user)
    {
        if (!$user->isMember()) {
            abort(404);
        }

        $user->update(['is_active' => !$user->is_active]);
        $statusText = $user->is_active ? 'diaktifkan' : 'dinonaktifkan';

        AuditLogService::log(Auth::id(), 'toggle_member_status', 'User', $user->id, null, ['is_active' => $user->is_active]);

        return back()->with('success', "Akun member '{$user->name}' berhasil {$statusText}.");
    }

    /**
     * Hapus akun member / pelanggan (Bu Endang)
     */
    public function destroy(User $user)
    {
        if (!$user->isMember()) {
            abort(404);
        }

        $name = $user->name;
        $email = $user->email;

        if ($user->avatar_path && file_exists(public_path($user->avatar_path))) {
            @unlink(public_path($user->avatar_path));
        }

        $user->delete();

        AuditLogService::log(
            Auth::id(),
            'delete_member_account',
            'User',
            $user->id,
            ['name' => $name, 'email' => $email],
            null
        );

        return back()->with('success', "Akun pelanggan '{$name}' ({$email}) berhasil dihapus dari sistem.");
    }
}

