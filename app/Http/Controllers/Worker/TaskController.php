<?php

namespace App\Http\Controllers\Worker;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\User;
use App\Models\WorkerTask;
use App\Models\WorkerTaskLog;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    public function index()
    {
        $workerId = Auth::id();
        $tasks = WorkerTask::with(['order', 'orderItem'])
            ->where('worker_id', $workerId)
            ->whereIn('status', ['ASSIGNED', 'IN_PROGRESS'])
            ->orderBy('deadline', 'asc')
            ->paginate(10);

        return view('worker.tasks.index', compact('tasks'));
    }

    public function show(WorkerTask $task)
    {
        $this->authorize('view', $task);

        $task->load(['order.items', 'orderItem', 'logs.user']);
        return view('worker.tasks.show', compact('task'));
    }

    public function updateProgress(Request $request, WorkerTask $task)
    {
        $this->authorize('update', $task);

        $validated = $request->validate([
            'progress_percent' => 'required|integer|min:0|max:100',
            'progress_notes' => 'required|string|max:500',
        ]);

        $newPercent = (int) $validated['progress_percent'];
        $newStatus = $task->status;

        if ($newPercent === 100) {
            $newStatus = 'COMPLETED';
            $task->completed_at = now();
        } elseif ($task->status === 'ASSIGNED' && $newPercent > 0) {
            $newStatus = 'IN_PROGRESS';
        }

        $task->update([
            'progress_percent' => $newPercent,
            'progress_notes' => trim($validated['progress_notes']),
            'status' => $newStatus,
        ]);

        WorkerTaskLog::create([
            'worker_task_id' => $task->id,
            'user_id' => Auth::id(),
            'action' => 'update_progress',
            'notes' => "Progress {$newPercent}%: {$validated['progress_notes']}",
        ]);

        // If completed, notify Admin
        if ($newStatus === 'COMPLETED') {
            $admins = User::where('role', 'admin')->get();
            foreach ($admins as $admin) {
                Notification::create([
                    'user_id' => $admin->id,
                    'title' => 'Tugas Produksi Telah Selesai!',
                    'message' => "Pekerja " . Auth::user()->name . " telah menyelesaikan tugas '{$task->title}' untuk pesanan {$task->order->order_number}.",
                    'type' => 'task_completed',
                    'link' => route('admin.orders.show', $task->order_id),
                ]);
            }
        }

        AuditLogService::log(
            Auth::id(),
            'worker_update_task_progress',
            'WorkerTask',
            $task->id,
            null,
            ['progress_percent' => $newPercent, 'status' => $newStatus]
        );

        return back()->with('success', 'Progres pengerjaan tugas berhasil diperbarui.');
    }

    public function history()
    {
        $workerId = Auth::id();
        $tasks = WorkerTask::with(['order', 'orderItem'])
            ->where('worker_id', $workerId)
            ->where('status', 'COMPLETED')
            ->orderBy('completed_at', 'desc')
            ->paginate(12);

        return view('worker.tasks.history', compact('tasks'));
    }
}

