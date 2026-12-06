<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use App\Models\WorkerTask;
use App\Models\WorkerTaskLog;
use App\Services\AuditLogService;
use App\Services\DatabaseErrorLogService;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['customer', 'items', 'payments']);

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%")
                  ->orWhere('customer_phone', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('date')) {
            $query->whereDate('requested_date', $request->date);
        }

        $orders = $query->latest()->paginate(12)->withQueryString();

        $statusCounts = [
            'all' => Order::count(),
            'PENDING_CONFIRMATION' => Order::where('status', 'PENDING_CONFIRMATION')->count(),
            'WAITING_CUSTOMER_APPROVAL' => Order::where('status', 'WAITING_CUSTOMER_APPROVAL')->count(),
            'CONFIRMED' => Order::where('status', 'CONFIRMED')->count(),
            'IN_PRODUCTION' => Order::where('status', 'IN_PRODUCTION')->count(),
            'READY_FOR_PICKUP' => Order::where('status', 'READY_FOR_PICKUP')->count(),
            'COMPLETED' => Order::where('status', 'COMPLETED')->count(),
            'CANCELLED' => Order::where('status', 'CANCELLED')->count(),
        ];

        return view('admin.orders.index', compact('orders', 'statusCounts'));
    }

    public function cancelled(Request $request)
    {
        $query = Order::with(['customer', 'items', 'payments'])->where('status', 'CANCELLED');

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%")
                  ->orWhere('customer_phone', 'like', "%{$search}%")
                  ->orWhere('cancellation_reason', 'like', "%{$search}%");
            });
        }

        $orders = $query->latest('updated_at')->paginate(12)->withQueryString();
        $cancelledCount = Order::where('status', 'CANCELLED')->count();

        return view('admin.orders.cancelled', compact('orders', 'cancelledCount'));
    }

    public function show(Order $order)
    {
        $order->load(['customer', 'items.tasks.worker', 'attachments', 'payments.receiver', 'tasks.worker']);
        $workers = User::where('role', 'worker')->where('is_active', true)->get();

        return view('admin.orders.show', compact('order', 'workers'));
    }

    public function updatePricing(Request $request, Order $order)
    {
        $validated = $request->validate([
            'final_total' => 'required|numeric|min:0',
            'approved_date' => 'required|date',
        ]);

        $old = [
            'final_total' => $order->final_total,
            'approved_date' => $order->approved_date,
        ];

        try {
            $order->update([
                'final_total' => $validated['final_total'],
                'approved_date' => $validated['approved_date'],
                'status' => 'WAITING_CUSTOMER_APPROVAL',
            ]);
        } catch (QueryException $e) {
            DatabaseErrorLogService::logQueryException($e);
            return back()->withInput()->with('error', DatabaseErrorLogService::formatUserMessage($e));
        }

        if ($order->customer_user_id) {
            Notification::create([
                'user_id' => $order->customer_user_id,
                'title' => 'Konfirmasi Harga & Jadwal Pesanan',
                'message' => "Bu Endang telah mengonfirmasi total harga Rp " . number_format($order->final_total, 0, ',', '.') . " untuk pesanan {$order->order_number}.",
                'type' => 'order_price_confirmed',
                'link' => route('member.orders.show', $order->id),
            ]);
        }

        AuditLogService::log(Auth::id(), 'update_order_pricing', 'Order', $order->id, $old, $validated);

        return back()->with('success', 'Harga final dan tanggal jadwal pengambilan berhasil dikonfirmasi.');
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:PENDING_CONFIRMATION,WAITING_CUSTOMER_APPROVAL,CONFIRMED,IN_PRODUCTION,READY_FOR_PICKUP,COMPLETED,CANCELLED',
            'notes' => 'nullable|string|max:500',
            'status_notes' => 'nullable|string|max:500',
        ]);

        $oldStatus = $order->status;
        $updatePayload = [
            'status' => $validated['status'],
        ];

        if ($validated['status'] === 'CANCELLED' && empty($order->cancellation_reason)) {
            $note = trim((string) ($validated['status_notes'] ?? $validated['notes'] ?? ''));
            $updatePayload['cancellation_reason'] = $note !== '' ? $note : 'Dibatalkan melalui panel status Administrator.';
        }

        try {
            $order->update($updatePayload);
        } catch (QueryException $e) {
            DatabaseErrorLogService::logQueryException($e);
            return back()->withInput()->with('error', DatabaseErrorLogService::formatUserMessage($e));
        }

        if ($order->customer_user_id) {
            Notification::create([
                'user_id' => $order->customer_user_id,
                'title' => 'Update Status Pesanan ' . $order->order_number,
                'message' => "Status pesanan Anda kini telah diperbarui menjadi: " . $order->status_label,
                'type' => 'order_status',
                'link' => route('member.orders.show', $order->id),
            ]);
        }

        AuditLogService::log(
            Auth::id(),
            'update_order_status',
            'Order',
            $order->id,
            ['status' => $oldStatus],
            ['status' => $validated['status']]
        );

        return back()->with('success', "Status pesanan berhasil diubah menjadi: {$order->status_label}.");
    }

    public function cancel(Request $request, Order $order)
    {
        $reason = $request->input('cancellation_reason') ?: $request->input('cancel_reason');
        if (empty($reason) || strlen(trim($reason)) < 3) {
            return back()->withErrors(['cancellation_reason' => 'Wajib memberikan alasan pembatalan pesanan yang jelas.']);
        }

        $oldStatus = $order->status;
        $order->update([
            'status' => 'CANCELLED',
            'cancellation_reason' => trim($reason),
        ]);

        if ($order->customer_user_id) {
            Notification::create([
                'user_id' => $order->customer_user_id,
                'title' => 'Pesanan Dibatalkan',
                'message' => "Pesanan {$order->order_number} telah dibatalkan. Alasan: {$reason}",
                'type' => 'order_cancelled',
                'link' => route('member.orders.show', $order->id),
            ]);
        }

        AuditLogService::log(
            Auth::id(),
            'cancel_order',
            'Order',
            $order->id,
            ['status' => $oldStatus],
            ['status' => 'CANCELLED', 'reason' => $reason]
        );

        return back()->with('success', 'Pesanan berhasil dibatalkan dan otomatis masuk ke Riwayat Batal (History).');
    }

    public function destroy(Order $order)
    {
        $orderNumber = $order->order_number;
        $orderId = $order->id;

        DB::transaction(function () use ($order) {
            foreach ($order->attachments as $att) {
                if ($att->file_path && file_exists(public_path($att->file_path))) {
                    @unlink(public_path($att->file_path));
                }
            }
            $order->attachments()->delete();

            foreach ($order->payments as $payment) {
                if ($payment->proof_path && file_exists(public_path($payment->proof_path))) {
                    @unlink(public_path($payment->proof_path));
                }
            }
            $order->payments()->delete();

            $order->items()->delete();
            $order->tasks()->delete();
            $order->delete();
        });

        AuditLogService::log(
            Auth::id(),
            'delete_order_from_database',
            'Order',
            $orderId,
            null,
            ['order_number' => $orderNumber]
        );

        return back()->with('success', "Pesanan '{$orderNumber}' telah berhasil dihapus permanen dari database.");
    }

    public function assignTask(Request $request, Order $order)
    {
        $validated = $request->validate([
            'worker_id' => 'required|exists:users,id',
            'order_item_id' => 'nullable|exists:order_items,id',
            'title' => 'required|string|max:150',
            'description' => 'nullable|string',
            'quantity' => 'required|integer|min:1',
            'deadline' => 'required|date',
        ]);

        $task = DB::transaction(function () use ($order, $validated) {
            $task = WorkerTask::create([
                'worker_id' => $validated['worker_id'],
                'order_id' => $order->id,
                'order_item_id' => $validated['order_item_id'] ?? null,
                'title' => trim($validated['title']),
                'description' => $validated['description'] ?? null,
                'quantity' => $validated['quantity'],
                'start_date' => now()->format('Y-m-d'),
                'deadline' => Carbon::parse($validated['deadline']),
                'status' => 'ASSIGNED',
                'progress_percent' => 0,
            ]);

            WorkerTaskLog::create([
                'worker_task_id' => $task->id,
                'user_id' => Auth::id(),
                'action' => 'assigned_by_admin',
                'notes' => "Tugas '{$task->title}' diberikan oleh Bu Endang dengan tenggat waktu {$task->deadline->translatedFormat('d M Y H:i')}",
            ]);

            // Notify Worker
            Notification::create([
                'user_id' => $validated['worker_id'],
                'title' => 'Tugas Produksi Baru Ditugaskan!',
                'message' => "Anda mendapat tugas baru: {$task->title} ({$task->quantity} pcs) untuk pesanan {$order->order_number}.",
                'type' => 'new_task',
                'link' => route('worker.tasks.show', $task->id),
            ]);

            // Advance order to IN_PRODUCTION if currently confirmed
            if ($order->status === 'CONFIRMED') {
                $order->update(['status' => 'IN_PRODUCTION']);
            }

            AuditLogService::log(Auth::id(), 'assign_worker_task', 'WorkerTask', $task->id, null, ['title' => $task->title]);

            return $task;
        });

        return back()->with('success', "Tugas berhasil dibagikan kepada pekerja.");
    }
}

