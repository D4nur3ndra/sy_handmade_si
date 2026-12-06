<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Snack;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $total = 0;

        foreach ($cart as $key => &$item) {
            $total += ($item['price'] * $item['quantity']);
        }

        return view('frontend.cart', compact('cart', 'total'));
    }

    public function add(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|in:handmade,snack',
            'id' => 'required|integer',
            'quantity' => 'required|integer|min:1',
            'color' => 'nullable|string|max:100',
            'size' => 'nullable|string|max:100',
            'custom_request' => 'nullable|string|max:500',
        ]);

        $type = $validated['type'];
        $id = $validated['id'];
        $quantity = (int) $validated['quantity'];

        if ($type === 'snack') {
            $snack = Snack::where('id', $id)->where('is_active', true)->firstOrFail();
            if ($quantity < $snack->min_quantity) {
                return back()->with('error', "Pesanan snack {$snack->name} minimal {$snack->min_quantity} pcs.");
            }

            $cartKey = "snack_{$id}";
            $cart = session()->get('cart', []);

            $cart[$cartKey] = [
                'type' => 'snack',
                'id' => $snack->id,
                'name' => $snack->name,
                'price' => (float) $snack->estimated_price,
                'min_quantity' => $snack->min_quantity,
                'quantity' => $quantity,
                'photo_url' => $snack->photo_url,
                'options' => [
                    'custom_request' => $validated['custom_request'] ?? null,
                ],
            ];

            session()->put('cart', $cart);
            return redirect()->route('cart.index')->with('success', "Snack '{$snack->name}' ({$quantity} pcs) berhasil ditambahkan ke keranjang.");
        } else {
            $product = Product::where('id', $id)->where('is_active', true)->firstOrFail();

            // Unique key for variation combination
            $cartKey = "handmade_{$id}_" . md5(($validated['color'] ?? '') . ($validated['size'] ?? ''));
            $cart = session()->get('cart', []);

            $cart[$cartKey] = [
                'type' => 'handmade',
                'id' => $product->id,
                'name' => $product->name,
                'price' => (float) $product->estimated_price,
                'min_quantity' => 1,
                'quantity' => $quantity,
                'photo_url' => $product->photo_url,
                'options' => [
                    'color' => $validated['color'] ?? null,
                    'size' => $validated['size'] ?? null,
                    'custom_request' => $validated['custom_request'] ?? null,
                ],
            ];

            session()->put('cart', $cart);
            return redirect()->route('cart.index')->with('success', "Produk '{$product->name}' berhasil ditambahkan ke keranjang.");
        }
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'cart_key' => 'required|string',
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = session()->get('cart', []);
        $key = $validated['cart_key'];

        if (isset($cart[$key])) {
            $minQty = $cart[$key]['min_quantity'] ?? 1;
            if ($validated['quantity'] < $minQty) {
                return back()->with('error', "Minimal jumlah pesanan untuk {$cart[$key]['name']} adalah {$minQty} pcs.");
            }

            $cart[$key]['quantity'] = (int) $validated['quantity'];
            session()->put('cart', $cart);
            return back()->with('success', 'Jumlah pesanan berhasil diperbarui.');
        }

        return back()->with('error', 'Item tidak ditemukan di keranjang.');
    }

    public function remove(Request $request)
    {
        $validated = $request->validate([
            'cart_key' => 'required|string',
        ]);

        $cart = session()->get('cart', []);
        $key = $validated['cart_key'];

        if (isset($cart[$key])) {
            unset($cart[$key]);
            session()->put('cart', $cart);
            return back()->with('success', 'Item berhasil dihapus dari keranjang.');
        }

        return back()->with('error', 'Item tidak ditemukan.');
    }
}

