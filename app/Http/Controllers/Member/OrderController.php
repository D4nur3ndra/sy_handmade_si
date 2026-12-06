<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\AuditLogService;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('items')
            ->where('customer_user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('member.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $this->authorize('view', $order);

        $order->load(['items', 'attachments', 'payments']);
        $whatsappUrl = OrderService::generateWhatsAppLink($order);

        return view('member.orders.show', compact('order', 'whatsappUrl'));
    }

    public function cancel(Request $request, Order $order)
    {
        $this->authorize('cancel', $order);

        $validated = $request->validate([
            'reason' => 'required|string|max:500',
        ]);

        $order->update([
            'status' => 'CANCELLED',
            'cancellation_reason' => 'Dibatalkan oleh Pelanggan: ' . $validated['reason'],
        ]);

        AuditLogService::log(
            Auth::id(),
            'member_cancel_order',
            'Order',
            $order->id,
            ['status' => 'PENDING_CONFIRMATION'],
            ['status' => 'CANCELLED', 'reason' => $validated['reason']]
        );

        return back()->with('success', 'Pesanan Anda telah dibatalkan.');
    }
}

