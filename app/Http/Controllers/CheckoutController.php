<?php

namespace App\Http\Controllers;

use App\Models\BusinessSetting;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang belanja Anda masih kosong. Silakan pilih produk terlebih dahulu.');
        }

        $total = 0;
        foreach ($cart as $item) {
            $total += ($item['price'] * $item['quantity']);
        }

        $user = Auth::user();
        $businessPhone = BusinessSetting::get('business_phone', '085866824857');
        $businessAddress = BusinessSetting::get('business_address', 'Jl. Lamper Mijen No.334a, Lamper Tengah, Kec. Semarang Sel., Kota Semarang, Jawa Tengah 50248');
        $pickupInstructions = BusinessSetting::get('pickup_instructions', 'Pesanan diambil langsung di tempat produksi Bu Endang, Jl. Lamper Mijen No.334a, Semarang. Menerima Pesanan 24 Jam.');

        return view('frontend.checkout', compact('cart', 'total', 'user', 'businessPhone', 'businessAddress', 'pickupInstructions'));
    }

    public function process(Request $request)
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang belanja kosong.');
        }

        $validated = $request->validate([
            'customer_name' => 'required|string|max:100',
            'customer_phone' => ['required', 'string', 'regex:/^(\+62|62|0)[0-9]{8,15}$/'],
            'customer_email' => 'nullable|email|max:150',
            'requested_date' => 'required|date|after_or_equal:today',
            'pickup_time' => 'required|string|max:30',
            'notes' => 'nullable|string|max:1000',
        ], [
            'customer_phone.regex' => 'Format nomor WhatsApp tidak valid (contoh: 085866824857).',
            'requested_date.after_or_equal' => 'Tanggal kebutuhan tidak boleh di masa lalu.',
        ]);

        try {
            $userId = Auth::id();
            $result = OrderService::createOrder($validated, $cart, $userId);

            // Clear cart
            session()->forget('cart');

            // Store raw tracking token in session for guest view
            if ($result['raw_tracking_token']) {
                session()->put("tracking_token_{$result['order']->order_number}", $result['raw_tracking_token']);
            }

            return redirect()->route('checkout.success', [
                'orderNumber' => $result['order']->order_number,
                'token' => $result['raw_tracking_token'] ?? null,
            ]);
        } catch (\Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function success(string $orderNumber, Request $request)
    {
        $order = Order::with('items')->where('order_number', $orderNumber)->firstOrFail();

        // Check authorization: Admin or owner member or has matching tracking token
        $rawToken = $request->query('token') ?: session()->get("tracking_token_{$orderNumber}");
        $isAuthorized = false;

        if (Auth::check()) {
            if (Auth::user()->isAdmin() || Auth::id() === $order->customer_user_id) {
                $isAuthorized = true;
            }
        }

        if (!$isAuthorized && $rawToken && hash('sha256', $rawToken) === $order->guest_tracking_token_hash) {
            $isAuthorized = true;
        }

        if (!$isAuthorized) {
            abort(403, 'Akses tidak diizinkan. Gunakan link pelacakan resmi yang dikirimkan.');
        }

        $whatsappUrl = OrderService::generateWhatsAppLink($order);
        $businessPhone = BusinessSetting::get('business_phone', '085866824857');
        $businessAddress = BusinessSetting::get('business_address', 'Jl. Lamper Mijen No.334a, Lamper Tengah, Kec. Semarang Sel., Kota Semarang, Jawa Tengah 50248');
        $bankName = BusinessSetting::get('bank_name', 'BCA');
        $bankAccountNumber = BusinessSetting::get('bank_account_number', '2520972989');
        $bankAccountHolder = BusinessSetting::get('bank_account_holder', 'Endang Sri Yuliastuti');

        return view('frontend.order-success', compact(
            'order',
            'whatsappUrl',
            'rawToken',
            'businessPhone',
            'businessAddress',
            'bankName',
            'bankAccountNumber',
            'bankAccountHolder'
        ));
    }
}

