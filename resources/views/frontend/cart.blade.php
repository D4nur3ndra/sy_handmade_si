@extends('layouts.frontend')

@section('title', 'Keranjang Belanja - SY Handmade')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="mb-8">
        <h1 class="font-heading font-extrabold text-2xl sm:text-3xl text-brand-navy">Keranjang Pesanan Anda</h1>
        <p class="text-xs sm:text-sm text-brand-secondary mt-1">Periksa kembali item kerajinan rajut dan pilihan snack sebelum melanjutkan ke form checkout.</p>
    </div>

    @if(empty($cart))
        <div class="bg-white rounded-3xl border border-brand-border p-12 text-center shadow-xs max-w-lg mx-auto">
            <div class="w-16 h-16 rounded-full bg-brand-iceblue text-brand-ocean flex items-center justify-center mx-auto mb-4">
                <i data-lucide="shopping-bag" class="w-8 h-8"></i>
            </div>
            <h2 class="font-heading font-bold text-lg text-brand-navy mb-2">Keranjang Belanja Masih Kosong</h2>
            <p class="text-xs text-brand-secondary mb-6 leading-relaxed">
                Anda belum memilih produk rajut handmade atau snack catering. Yuk, jelajahi katalog dan pilih produk favorit Anda!
            </p>
            <div class="flex flex-wrap justify-center gap-3">
                <a href="{{ route('catalog.handmade') }}" class="px-5 py-2.5 rounded-full bg-brand-ocean text-white font-bold text-xs hover:bg-brand-navy transition-all">
                    Katalog Rajut
                </a>
                <a href="{{ route('catalog.snack') }}" class="px-5 py-2.5 rounded-full bg-amber-500 text-white font-bold text-xs hover:bg-amber-600 transition-all">
                    Menu Snack Catering
                </a>
            </div>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <!-- Items Table/Card List -->
            <div class="lg:col-span-8 space-y-4">
                @foreach($cart as $key => $item)
                    <div class="bg-white rounded-2xl border border-brand-border p-4 sm:p-5 shadow-xs flex flex-col sm:flex-row gap-4 items-center justify-between">
                        <div class="flex items-center gap-4 w-full sm:w-auto">
                            <img src="{{ $item['photo_url'] }}" alt="{{ $item['name'] }}" class="w-20 h-20 rounded-xl object-cover bg-brand-iceblue shrink-0">
                            <div class="min-w-0 flex-1">
                                <span class="inline-block px-2 py-0.5 rounded-full text-[10px] font-bold {{ $item['type'] === 'snack' ? 'bg-amber-100 text-amber-800' : 'bg-brand-iceblue text-brand-ocean' }} mb-1">
                                    {{ $item['type'] === 'snack' ? 'Snack Catering' : 'Handmade Rajut' }}
                                </span>
                                <h3 class="font-heading font-bold text-sm text-brand-navy truncate">{{ $item['name'] }}</h3>
                                <p class="text-xs text-brand-ocean font-bold">
                                    @if($item['price'] > 0)
                                        Rp {{ number_format($item['price'], 0, ',', '.') }}
                                        @if($item['type'] === 'snack') <span class="text-[10px] text-gray-400 font-normal">/ pcs</span> @endif
                                    @else
                                        <span class="text-amber-700 bg-amber-50 px-2 py-0.5 rounded border border-amber-200 text-[11px] font-bold">Konfirmasi via WA</span>
                                    @endif
                                </p>

                                <!-- Custom Options Preview -->
                                @if(!empty($item['options']['color']) || !empty($item['options']['size']) || !empty($item['options']['custom_request']))
                                    <div class="mt-1 text-[11px] text-slate-500 space-y-0.5">
                                        @if(!empty($item['options']['color']))
                                            <span class="inline-block mr-2">• Warna: {{ $item['options']['color'] }}</span>
                                        @endif
                                        @if(!empty($item['options']['size']))
                                            <span class="inline-block mr-2">• Ukuran: {{ $item['options']['size'] }}</span>
                                        @endif
                                        @if(!empty($item['options']['custom_request']))
                                            <p class="italic text-[10px] text-slate-400 truncate max-w-xs">Catatan: "{{ $item['options']['custom_request'] }}"</p>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Quantity & Subtotal Controls -->
                        <div class="flex items-center justify-between w-full sm:w-auto gap-4 pt-3 sm:pt-0 border-t sm:border-t-0 border-gray-100">
                            <!-- Update Quantity Form -->
                            <form action="{{ route('cart.update') }}" method="POST" class="flex items-center" x-data="{ qty: {{ $item['quantity'] }} }">
                                @csrf
                                <input type="hidden" name="cart_key" value="{{ $key }}">
                                <div class="flex items-center border border-brand-border rounded-xl overflow-hidden">
                                    <button type="button" @click="if(qty > {{ $item['min_quantity'] ?? 1 }}) qty--"
                                            class="px-2.5 py-1.5 bg-gray-50 hover:bg-gray-100 text-brand-navy font-bold text-sm border-r border-brand-border transition-colors select-none">
                                        −
                                    </button>
                                    <input type="number" name="quantity" x-model.number="qty" min="{{ $item['min_quantity'] ?? 1 }}"
                                           class="w-10 py-1.5 text-center text-xs font-bold outline-none appearance-none [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none [-moz-appearance:textfield]">
                                    <button type="button" @click="qty++"
                                            class="px-2.5 py-1.5 bg-gray-50 hover:bg-gray-100 text-brand-navy font-bold text-sm border-l border-brand-border transition-colors select-none">
                                        +
                                    </button>
                                </div>
                                <button type="submit" class="ml-1.5 px-2 py-1.5 bg-brand-iceblue rounded-xl text-xs font-bold text-brand-ocean hover:bg-brand-ocean hover:text-white transition-colors" title="Update Jumlah">
                                    <i data-lucide="check" class="w-3.5 h-3.5"></i>
                                </button>
                            </form>

                            <!-- Subtotal -->
                            <div class="text-right min-w-[90px]">
                                <span class="text-[10px] text-brand-secondary block">Subtotal</span>
                                <span class="font-heading font-extrabold text-sm text-brand-navy">
                                    @if(($item['price'] * $item['quantity']) > 0)
                                        Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}
                                    @else
                                        <span class="text-amber-700 text-xs font-bold">Via WA</span>
                                    @endif
                                </span>
                            </div>

                            <!-- Remove Button -->
                            <form action="{{ route('cart.remove') }}" method="POST" onsubmit="return confirm('Hapus item ini dari keranjang?');">
                                @csrf
                                <input type="hidden" name="cart_key" value="{{ $key }}">
                                <button type="submit" class="p-2 text-rose-500 hover:bg-rose-50 rounded-xl transition-colors" title="Hapus dari Keranjang">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach

                <div class="flex items-center justify-between pt-2">
                    <a href="{{ route('catalog.handmade') }}" class="text-xs font-bold text-brand-ocean hover:underline flex items-center gap-1">
                        <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Tambah Produk Lain
                    </a>
                </div>
            </div>

            <!-- Order Summary Card -->
            <div class="lg:col-span-4">
                <div class="bg-white rounded-3xl border border-brand-border p-6 shadow-sm space-y-5 sticky top-28">
                    <h3 class="font-heading font-bold text-base text-brand-navy pb-3 border-b border-gray-100 flex items-center gap-2">
                        <i data-lucide="receipt" class="w-4 h-4 text-brand-ocean"></i> Ringkasan Pesanan
                    </h3>

                    <div class="space-y-2 text-xs">
                        <div class="flex justify-between text-brand-secondary">
                            <span>Total Item</span>
                            <span class="font-bold text-brand-navy">{{ count($cart) }} macam</span>
                        </div>
                        <div class="flex justify-between text-brand-secondary">
                            <span>Layanan Pengiriman</span>
                            <span class="font-bold text-brand-navy">Pickup di Tempat (Rp 0)</span>
                        </div>
                        <div class="pt-3 border-t border-gray-100 flex justify-between items-baseline">
                            <div>
                                <span class="font-bold text-sm text-brand-navy block">Estimasi Total</span>
                                <span class="text-[10px] text-brand-secondary">Konfirmasi harga akhir oleh Bu Endang</span>
                            </div>
                            <span class="font-heading font-extrabold text-xl text-brand-ocean">
                                Rp {{ number_format($total, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>

                    <div class="p-3.5 rounded-xl bg-amber-50 border border-amber-200 text-[11px] text-amber-900 leading-relaxed">
                        <i data-lucide="info" class="w-3.5 h-3.5 inline mr-1 text-amber-700"></i>
                        Sistem SY Handmade menggunakan prinsip <strong>Pickup-Only</strong>. Anda akan memilih tanggal dan waktu pengambilan pada formulir checkout berikutnya.
                    </div>

                    <a href="{{ route('checkout.index') }}" class="w-full py-3 px-4 rounded-xl bg-brand-ocean hover:bg-brand-navy text-white font-bold text-sm shadow-md transition-all flex items-center justify-center gap-2">
                        <span>Lanjutkan ke Checkout</span> <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection

