<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Services\AccountingService;
use App\Services\AuditLogService;
use App\Services\DatabaseErrorLogService;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::with(['order', 'receiver', 'journalEntry']);

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('payment_number', 'like', "%{$search}%")
                  ->orWhere('reference_number', 'like', "%{$search}%")
                  ->orWhereHas('order', function ($oq) use ($search) {
                      $oq->where('order_number', 'like', "%{$search}%")
                         ->orWhere('customer_name', 'like', "%{$search}%");
                  });
            });
        }

        $payments = $query->latest('payment_date')->paginate(12)->withQueryString();
        $totalPaid = (float) Payment::sum('amount');
        $ordersPendingPayment = Order::whereNotIn('status', ['COMPLETED', 'CANCELLED'])->get();

        return view('admin.payments.index', compact('payments', 'totalPaid', 'ordersPendingPayment'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_id' => 'required|exists:orders,id',
            'amount' => 'required|numeric|min:1',
            'payment_date' => 'required|date',
            'payment_method' => 'required|in:transfer,cash',
            'reference_number' => 'nullable|string|max:100',
            'notes' => 'nullable|string|max:500',
        ]);

        $order = Order::findOrFail($validated['order_id']);

        try {
            $payment = AccountingService::recordPayment(
                $order,
                (float) $validated['amount'],
                $validated['payment_date'],
                $validated['payment_method'],
                $validated['reference_number'] ?? null,
                $validated['notes'] ?? null,
                Auth::id()
            );

            return back()->with('success', "Pembayaran senilai Rp " . number_format($payment->amount, 0, ',', '.') . " berhasil dicatat dan jurnal akuntansi telah dibuat otomatis.");
        } catch (QueryException $e) {
            DatabaseErrorLogService::logQueryException($e);
            return back()->withInput()->with('error', DatabaseErrorLogService::formatUserMessage($e));
        } catch (\Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    /**
     * Hapus data pembayaran masuk (Bu Endang)
     */
    public function destroy(Payment $payment)
    {
        $paymentNumber = $payment->payment_number;
        $amount = (float) $payment->amount;

        try {
            DB::transaction(function () use ($payment, $paymentNumber, $amount) {
                // Hapus jurnal umum jika terhubung
                if ($payment->journalEntry) {
                    $payment->journalEntry->lines()->delete();
                    $payment->journalEntry->delete();
                }

                $payment->delete();

                AuditLogService::log(
                    Auth::id(),
                    'delete_payment',
                    'Payment',
                    $payment->id,
                    ['payment_number' => $paymentNumber, 'amount' => $amount],
                    null
                );
            });

            return back()->with('success', "Data pembayaran {$paymentNumber} sebesar Rp " . number_format($amount, 0, ',', '.') . " berhasil dihapus dari sistem.");
        } catch (QueryException $e) {
            DatabaseErrorLogService::logQueryException($e);
            return back()->with('error', DatabaseErrorLogService::formatUserMessage($e, 'Gagal menghapus pembayaran karena kendala integritas database.'));
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus pembayaran: ' . $e->getMessage());
        }
    }
}

