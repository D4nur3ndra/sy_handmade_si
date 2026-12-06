<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\User;
use App\Models\WorkerTask;
use App\Models\WorkerTaskLog;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WorkerTaskController extends Controller
{
    public function index(Request $request)
    {
        $query = WorkerTask::with(['worker', 'order', 'orderItem']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('worker_id')) {
            $query->where('worker_id', $request->worker_id);
        }

        $tasks = $query->latest('deadline')->paginate(12)->withQueryString();
        $workers = User::where('role', 'worker')->where('is_active', true)->get();

        return view('admin.tasks.index', compact('tasks', 'workers'));
    }

    public function show(WorkerTask $task)
    {
        $task->load(['worker', 'order.items', 'orderItem', 'logs.user']);
        $workers = User::where('role', 'worker')->where('is_active', true)->get();

        return view('admin.tasks.show', compact('task', 'workers'));
    }

    public function reassign(Request $request, WorkerTask $task)
    {
        $validated = $request->validate([
            'worker_id' => 'required|exists:users,id',
            'notes' => 'nullable|string|max:500',
        ]);

        $oldWorkerId = $task->worker_id;
        $newWorker = User::findOrFail($validated['worker_id']);

        $task->update([
            'worker_id' => $newWorker->id,
        ]);

        WorkerTaskLog::create([
            'worker_task_id' => $task->id,
            'user_id' => Auth::id(),
            'action' => 'reassigned',
            'notes' => "Tugas dialihkan ke {$newWorker->name}. " . ($validated['notes'] ?? ''),
        ]);

        Notification::create([
            'user_id' => $newWorker->id,
            'title' => 'Tugas Dialihkan kepada Anda',
            'message' => "Tugas '{$task->title}' kini dialihkan ke Anda oleh Bu Endang.",
            'type' => 'task_assigned',
            'link' => route('worker.tasks.show', $task->id),
        ]);

        AuditLogService::log(
            Auth::id(),
            'reassign_worker_task',
            'WorkerTask',
            $task->id,
            ['old_worker_id' => $oldWorkerId],
            ['new_worker_id' => $newWorker->id]
        );

        return back()->with('success', "Tugas berhasil dialihkan kepada {$newWorker->name}.");
    }
}

