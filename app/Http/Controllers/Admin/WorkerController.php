<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class WorkerController extends Controller
{
    public function index()
    {
        $workers = User::where('role', 'worker')
            ->latest()
            ->paginate(10);

        return view('admin.workers.index', compact('workers'));
    }

    public function create()
    {
        return view('admin.workers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150|unique:users,email',
            'phone' => ['required', 'string', 'max:20', 'regex:/^(\+62|62|0)[0-9]{8,15}$/'],
            'password' => ['required', Password::min(8)->letters()->numbers()],
        ], [
            'email.unique' => 'Email ini sudah terdaftar di sistem.',
            'phone.regex' => 'Format nomor WhatsApp tidak valid.',
        ]);

        $worker = User::create([
            'name' => trim($validated['name']),
            'email' => trim($validated['email']),
            'phone' => trim($validated['phone']),
            'password' => Hash::make($validated['password']),
            'role' => 'worker',
            'email_verified_at' => now(),
            'is_active' => true,
        ]);

        AuditLogService::log(Auth::id(), 'create_worker', 'User', $worker->id, null, ['name' => $worker->name, 'email' => $worker->email]);

        return redirect()->route('admin.workers.index')->with('success', "Akun pekerja '{$worker->name}' berhasil dibuat.");
    }

    public function edit(User $worker)
    {
        if (!$worker->isWorker()) {
            abort(404);
        }
        return view('admin.workers.edit', compact('worker'));
    }

    public function update(Request $request, User $worker)
    {
        if (!$worker->isWorker()) {
            abort(404);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => ['required', 'email', 'max:150', Rule::unique('users')->ignore($worker->id)],
            'phone' => ['required', 'string', 'max:20', 'regex:/^(\+62|62|0)[0-9]{8,15}$/'],
            'password' => ['nullable', Password::min(8)->letters()->numbers()],
        ]);

        $updateData = [
            'name' => trim($validated['name']),
            'email' => trim($validated['email']),
            'phone' => trim($validated['phone']),
        ];

        if (!empty($validated['password'])) {
            $updateData['password'] = Hash::make($validated['password']);
        }

        $old = ['name' => $worker->name, 'email' => $worker->email, 'phone' => $worker->phone];
        $worker->update($updateData);

        AuditLogService::log(Auth::id(), 'update_worker', 'User', $worker->id, $old, $updateData);

        return redirect()->route('admin.workers.index')->with('success', "Data pekerja '{$worker->name}' berhasil diperbarui.");
    }

    public function toggleStatus(User $worker)
    {
        if (!$worker->isWorker()) {
            abort(404);
        }

        $worker->update(['is_active' => !$worker->is_active]);
        $statusText = $worker->is_active ? 'diaktifkan' : 'dinonaktifkan';

        AuditLogService::log(Auth::id(), 'toggle_worker_status', 'User', $worker->id, null, ['is_active' => $worker->is_active]);

        return back()->with('success', "Akun pekerja '{$worker->name}' berhasil {$statusText}.");
    }

    /**
     * Hapus akun pekerja / worker (Bu Endang)
     */
    public function destroy(User $worker)
    {
        if (!$worker->isWorker()) {
            abort(404);
        }

        $name = $worker->name;
        $email = $worker->email;

        if ($worker->avatar_path && file_exists(public_path($worker->avatar_path))) {
            @unlink(public_path($worker->avatar_path));
        }

        $worker->delete();

        AuditLogService::log(
            Auth::id(),
            'delete_worker_account',
            'User',
            $worker->id,
            ['name' => $name, 'email' => $email],
            null
        );

        return redirect()->route('admin.workers.index')->with('success', "Akun pekerja '{$name}' ({$email}) berhasil dihapus oleh Bu Endang.");
    }
}

