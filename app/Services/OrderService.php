<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Snack;
use App\Models\BusinessSetting;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class OrderService
{
    /**
     * Create an order from cart items with strict server-side calculation and database transaction.
     */
    public static function createOrder(array $customerData, array $cartItems, ?int $userId = null): array
    {
        if (empty($cartItems)) {
            throw new \InvalidArgumentException('Keranjang belanja masih kosong.');
        }

        // Validate requested pickup date
        $requestedDate = Carbon::parse($customerData['requested_date']);
        if ($requestedDate->isPast() && !$requestedDate->isToday()) {
            throw new \InvalidArgumentException('Tanggal kebutuhan/pengambilan tidak boleh tanggal yang sudah lewat.');
        }

        // Generate unique order number: SYH-YYYYMMDD-XXXX
        $datePrefix = date('Ymd');
        $randomSuffix = strtoupper(Str::random(4));
        $orderNumber = "SYH-{$datePrefix}-{$randomSuffix}";

        // Ensure uniqueness
        while (Order::where('order_number', $orderNumber)->exists()) {
            $randomSuffix = strtoupper(Str::random(4));
            $orderNumber = "SYH-{$datePrefix}-{$randomSuffix}";
        }

        // Generate tracking token for guests
        $rawTrackingToken = null;
        $trackingTokenHash = null;
        if (!$userId) {
            $rawTrackingToken = Str::random(32);
            $trackingTokenHash = hash('sha256', $rawTrackingToken);
        }

        $calculatedTotal = 0;
        $orderItemsData = [];

        // Validate each item server-side
        foreach ($cartItems as $item) {
            $type = $item['type'] ?? 'handmade';
            $itemId = (int) ($item['id'] ?? 0);
            $quantity = max(1, (int) ($item['quantity'] ?? 1));

            if ($type === 'snack') {
                $snack = Snack::where('id', $itemId)->where('is_active', true)->first();
                if (!$snack) {
                    throw new \InvalidArgumentException("Snack dengan ID #{$itemId} tidak tersedia atau dinonaktifkan.");
                }
                if ($quantity < $snack->min_quantity) {
                    throw new \InvalidArgumentException("Pesanan '{$snack->name}' minimal berjumlah {$snack->min_quantity} porsi.");
                }

                $subtotal = $snack->estimated_price * $quantity;
                $calculatedTotal += $subtotal;

                $orderItemsData[] = [
                    'item_type' => 'snack',
                    'item_id' => $snack->id,
                    'item_name' => $snack->name,
                    'unit_price' => $snack->estimated_price,
                    'quantity' => $quantity,
                    'subtotal' => $subtotal,
                    'options' => $item['options'] ?? null,
                ];
            } else {
                $product = Product::where('id', $itemId)->where('is_active', true)->first();
                if (!$product) {
                    throw new \InvalidArgumentException("Produk handmade dengan ID #{$itemId} tidak tersedia atau dinonaktifkan.");
                }

                $subtotal = $product->estimated_price * $quantity;
                $calculatedTotal += $subtotal;

                $orderItemsData[] = [
                    'item_type' => 'handmade',
                    'item_id' => $product->id,
                    'item_name' => $product->name,
                    'unit_price' => $product->estimated_price,
                    'quantity' => $quantity,
                    'subtotal' => $subtotal,
                    'options' => [
                        'color' => $item['options']['color'] ?? null,
                        'size' => $item['options']['size'] ?? null,
                        'custom_request' => $item['options']['custom_request'] ?? null,
                    ],
                ];
            }
        }

        return DB::transaction(function () use (
            $orderNumber,
            $userId,
            $trackingTokenHash,
            $customerData,
            $requestedDate,
            $calculatedTotal,
            $orderItemsData,
            $rawTrackingToken
        ) {
            $order = Order::create([
                'order_number' => $orderNumber,
                'customer_user_id' => $userId,
                'guest_tracking_token_hash' => $trackingTokenHash,
                'customer_name' => trim($customerData['customer_name']),
                'customer_phone' => trim($customerData['customer_phone']),
                'customer_email' => !empty($customerData['customer_email']) ? trim($customerData['customer_email']) : null,
                'requested_date' => $requestedDate->format('Y-m-d'),
                'pickup_time' => $customerData['pickup_time'] ?? '10:00',
                'estimated_total' => $calculatedTotal,
                'status' => 'PENDING_CONFIRMATION',
                'notes' => $customerData['notes'] ?? null,
            ]);

            foreach ($orderItemsData as $itemData) {
                $itemData['order_id'] = $order->id;
                OrderItem::create($itemData);
            }

            // Create notification for Admin
            $admins = User::where('role', 'admin')->get();
            foreach ($admins as $admin) {
                Notification::create([
                    'user_id' => $admin->id,
                    'title' => 'Pesanan Baru Masuk!',
                    'message' => "Pesanan baru {$orderNumber} dari {$order->customer_name} senilai Rp " . number_format($calculatedTotal, 0, ',', '.'),
                    'type' => 'order',
                    'link' => route('admin.orders.show', $order->id),
                ]);
            }

            AuditLogService::log(
                $userId,
                'create_order',
                'Order',
                $order->id,
                null,
                [
                    'order_number' => $orderNumber,
                    'total' => $calculatedTotal,
                    'items_count' => count($orderItemsData),
                ]
            );

            $waLink = static::generateWhatsAppLink($order);

            return [
                'order' => $order,
                'raw_tracking_token' => $rawTrackingToken,
                'whatsapp_url' => $waLink,
            ];
        });
    }

    /**
     * Generate WhatsApp order confirmation URL.
     */
    public static function generateWhatsAppLink(Order $order): string
    {
        $bizPhone = BusinessSetting::get('business_phone', '6285866824857');
        // Clean phone number (remove +, spaces, dashes)
        $cleanPhone = preg_replace('/[^0-9]/', '', $bizPhone);
        if (str_starts_with($cleanPhone, '0')) {
            $cleanPhone = '62' . substr($cleanPhone, 1);
        }

        $itemsSummary = "";
        foreach ($order->items as $item) {
            $itemsSummary .= "- {$item->item_name} ({$item->quantity}x) : Rp " . number_format($item->subtotal, 0, ',', '.') . "\n";
            if (!empty($item->options['custom_request'])) {
                $itemsSummary .= "  *Catatan:* {$item->options['custom_request']}\n";
            }
        }

        $dpAmount = $order->estimated_total * 0.5;
        $message = "Halo Bu Endang (SY Handmade),\n\n"
            . "Saya ingin mengonfirmasi pesanan saya:\n"
            . "*No. Referensi Pesanan:* {$order->order_number}\n"
            . "*Nama:* {$order->customer_name}\n"
            . "*No. HP/WA:* {$order->customer_phone}\n"
            . "*Tgl Kebutuhan (Pickup):* " . Carbon::parse($order->requested_date)->translatedFormat('d F Y') . " (Jam {$order->pickup_time})\n\n"
            . "*Daftar Pesanan:*\n"
            . $itemsSummary . "\n"
            . "*Total Estimasi:* Rp " . number_format($order->estimated_total, 0, ',', '.') . "\n"
            . "*Wajib DP (50%):* Rp " . number_format($dpAmount, 0, ',', '.') . "\n\n"
            . ($order->notes ? "*Catatan Tambahan:* {$order->notes}\n\n" : "")
            . "Saya akan melampirkan foto bukti transfer pembayaran DP 50% melalui chat WhatsApp ini agar pesanan dapat segera diproses. Terima kasih Bu Endang!";

        return "https://api.whatsapp.com/send?phone={$cleanPhone}&text=" . urlencode($message);
    }
}

