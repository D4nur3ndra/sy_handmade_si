<?php

namespace App\Http\Controllers;

use App\Models\BusinessSetting;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderTrackingController extends Controller
{
    public function index()
    {
        return view('frontend.track-order');
    }

    public function track(Request $request)
    {
        $validated = $request->validate([
            'order_number' => 'required|string',
            'phone' => 'nullable|string',
        ]);

        $orderNumber = trim($validated['order_number']);
        $order = Order::where('order_number', $orderNumber)->first();

        if (!$order) {
            return back()->withInput()->with('error', 'Pesanan dengan nomor referensi tersebut tidak ditemukan. Mohon periksa kembali.');
        }

        if (!empty($validated['phone'])) {
            $cleanInputPhone = preg_replace('/[^0-9]/', '', $validated['phone']);
            $cleanOrderPhone = preg_replace('/[^0-9]/', '', $order->customer_phone);
            if ($cleanInputPhone && $cleanInputPhone !== $cleanOrderPhone) {
                return back()->withInput()->with('error', 'Nomor WhatsApp tidak sesuai dengan data pemesan nomor referensi ini.');
            }
        }

        session()->put("tracking_token_{$orderNumber}", 'authorized');

        return redirect()->route('order.track.show', ['orderNumber' => $orderNumber]);
    }

    public function show(string $orderNumber, Request $request)
    {
        $order = Order::with(['items'])->where('order_number', $orderNumber)->firstOrFail();

        $whatsappUrl = OrderService::generateWhatsAppLink($order);
        $bankName = BusinessSetting::get('bank_name', 'BCA');
        $bankAccountNumber = BusinessSetting::get('bank_account_number', '2520972989');
        $bankAccountHolder = BusinessSetting::get('bank_account_holder', 'Endang Sri Yuliastuti');

        return view('frontend.order-detail', compact('order', 'whatsappUrl', 'bankName', 'bankAccountNumber', 'bankAccountHolder'));
    }
}
