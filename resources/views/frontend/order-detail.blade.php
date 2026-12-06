@extends('layouts.frontend')

@section('title', 'Detail Pesanan ' . $order->order_number . ' - SY Handmade')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">
    <!-- Top Header -->
    <div class="bg-white rounded-3xl border border-brand-border p-6 sm:p-8 shadow-xs">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-gray-100">
            <div>
                <span class="text-xs text-brand-secondary">Informasi Pesanan</span>
                <h1 class="font-heading font-extrabold text-2xl text-brand-navy">{{ $order->order_number }}</h1>
                <p class="text-xs text-brand-secondary mt-0.5">Dipesan pada {{ $order->created_at->translatedFormat('d F Y, H:i') }} WIB</p>
            </div>
            <div>
                <span class="inline-block px-3.5 py-1.5 rounded-full text-xs font-bold border {{ $order->status_badge_class }}">
                    {{ $order->status_label }}
                </span>
            </div>
        </div>

        <!-- Visual Timeline Status Steps -->
        @php
            $statuses = [
                'PENDING_CONFIRMATION' => ['label' => 'Konfirmasi', 'icon' => 'clock'],
                'CONFIRMED' => ['label' => 'Dijadwalkan', 'icon' => 'calendar-check'],
                'IN_PRODUCTION' => ['label' => 'Produksi', 'icon' => 'hammer'],
                'READY_FOR_PICKUP' => ['label' => 'Siap Ambil', 'icon' => 'package-check'],
                'COMPLETED' => ['label' => 'Selesai', 'icon' => 'check-circle-2'],
            ];
            $orderStatusOrder = array_keys($statuses);
            $currentIndex = array_search($order->status, $orderStatusOrder);
            if ($currentIndex === false) {
                if ($order->status === 'WAITING_CUSTOMER_APPROVAL') $currentIndex = 0;
            }
        @endphp

        @if($order->status === 'CANCELLED')
            <div class="p-4 mt-6 rounded-2xl bg-rose-50 border border-rose-200 text-xs text-rose-800 space-y-1">
                <span class="font-bold flex items-center gap-1.5 text-rose-700">
                    <i data-lucide="alert-octagon" class="w-4 h-4"></i> Pesanan Ini Telah Dibatalkan
                </span>
                <p>{{ $order->cancellation_reason ?: 'Pesanan dibatalkan sesuai ketentuan administrasi.' }}</p>
            </div>
        @else
            <div class="mt-8 pt-2">
                <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">
                    @foreach($statuses as $key => $info)
                        @php
                            $stepIndex = array_search($key, $orderStatusOrder);
                            $isPassed = ($currentIndex !== false && $stepIndex <= $currentIndex);
                            $isCurrent = ($order->status === $key);
                        @endphp
                        <div class="text-center space-y-2 p-3 rounded-2xl transition-all {{ $isCurrent ? 'bg-brand-iceblue border border-brand-cyan/50 font-bold' : ($isPassed ? 'bg-emerald-50/60' : 'bg-gray-50 opacity-60') }}">
                            <div class="w-8 h-8 rounded-full mx-auto flex items-center justify-center {{ $isCurrent ? 'bg-brand-ocean text-white' : ($isPassed ? 'bg-emerald-600 text-white' : 'bg-gray-200 text-gray-500') }}">
                                <i data-lucide="{{ $info['icon'] }}" class="w-4 h-4"></i>
                            </div>
                            <span class="text-xs block leading-tight {{ $isCurrent ? 'text-brand-ocean font-bold' : ($isPassed ? 'text-emerald-800' : 'text-gray-500') }}">
                                {{ $info['label'] }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    <!-- Informasi Pembayaran DP 50% & Bukti Transfer -->
    <div class="p-6 rounded-3xl bg-gradient-to-br from-amber-50 via-orange-50/40 to-emerald-50 border-2 border-amber-300 shadow-xs space-y-4">
        <div class="flex items-start gap-3">
            <div class="w-10 h-10 rounded-xl bg-amber-500 text-white flex items-center justify-center shrink-0 shadow-sm mt-0.5">
                <i data-lucide="alert-circle" class="w-5 h-5"></i>
            </div>
            <div>
                <h3 class="font-heading font-bold text-base text-amber-950">Ketentuan Pembayaran: Wajib DP Minimal 50%</h3>
                <p class="text-xs text-amber-900 mt-0.5 leading-relaxed">
                    Customer diwajibkan melakukan pembayaran uang muka (DP) minimal <strong>50%</strong> sebelum pesanan diproses oleh tim produksi, kemudian <strong>kirimkan foto/screenshot bukti transfer via WhatsApp ke Bu Endang</strong>.
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 p-4 bg-white/95 rounded-2xl border border-amber-200 text-xs">
            <div>
                <span class="text-slate-500 block text-[11px]">Total Pesanan:</span>
                <span class="font-bold text-slate-800 text-sm">{{ $order->formatted_total }}</span>
                <div class="mt-2 pt-2 border-t border-gray-100">
                    <span class="text-amber-800 font-bold block text-[11px]">Wajib Transfer DP (50%):</span>
                    <span class="font-extrabold text-amber-600 text-base">
                        Rp {{ number_format(($order->final_total ?: $order->estimated_total) * 0.5, 0, ',', '.') }}
                    </span>
                </div>
            </div>
            <div class="sm:border-l sm:border-amber-200 sm:pl-4">
                <span class="text-slate-500 block text-[11px]">Rekening Tujuan Transfer:</span>
                <span class="font-bold text-brand-navy text-sm">{{ $bankName ?? 'BCA' }} — {{ $bankAccountNumber ?? '085866824857' }}</span>
                <span class="text-slate-600 block text-xs">a.n {{ $bankAccountHolder ?? 'Endang Tri Handayani' }}</span>
                <p class="text-[11px] text-emerald-700 font-medium mt-1 flex items-center gap-1">
                    <i data-lucide="check" class="w-3.5 h-3.5"></i> Kirim bukti pembayaran ke WA Bu Endang
                </p>
            </div>
        </div>

        <a href="{{ $whatsappUrl }}" target="_blank" class="w-full py-3 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-md transition-all flex items-center justify-center gap-2">
            <i data-lucide="message-circle" class="w-4 h-4"></i> Kirim Bukti Transfer DP ke WhatsApp Bu Endang
        </a>
    </div>

    <!-- Items Detail Table -->
    <div class="bg-white rounded-3xl border border-brand-border p-6 sm:p-8 shadow-xs space-y-4">
        <h2 class="font-heading font-bold text-base text-brand-navy pb-3 border-b border-gray-100 flex items-center gap-2">
            <i data-lucide="shopping-bag" class="w-4 h-4 text-brand-ocean"></i> Rincian Produk Pesanan
        </h2>

        <div class="space-y-3">
            @foreach($order->items as $item)
                <div class="flex items-center justify-between gap-4 p-3 rounded-xl bg-brand-bg border border-brand-border/60 text-xs">
                    <div>
                        <span class="inline-block px-2 py-0.5 rounded-full text-[10px] font-bold {{ $item->item_type === 'snack' ? 'bg-amber-100 text-amber-800' : 'bg-brand-iceblue text-brand-ocean' }} mb-1">
                            {{ $item->item_type === 'snack' ? 'Snack Catering' : 'Handmade Rajut' }}
                        </span>
                        <h4 class="font-bold text-sm text-brand-navy">{{ $item->item_name }}</h4>
                        <p class="text-gray-500">{{ $item->quantity }}x @ {{ $item->formatted_price }}</p>

                        @if(!empty($item->options['color']) || !empty($item->options['size']) || !empty($item->options['custom_request']))
                            <div class="mt-1 text-[11px] text-brand-secondary space-y-0.5">
                                @if(!empty($item->options['color'])) <span>• Warna: {{ $item->options['color'] }}</span> @endif
                                @if(!empty($item->options['size'])) <span class="ml-2">• Ukuran: {{ $item->options['size'] }}</span> @endif
                                @if(!empty($item->options['custom_request']))
                                    <p class="italic text-[10px] text-gray-500 mt-0.5">Catatan: "{{ $item->options['custom_request'] }}"</p>
                                @endif
                            </div>
                        @endif
                    </div>
                    <div class="text-right font-heading font-extrabold text-sm text-brand-navy">
                        {{ $item->formatted_subtotal }}
                    </div>
                </div>
            @endforeach
        </div>

        <div class="pt-4 border-t border-gray-100 flex justify-between items-baseline text-xs">
            <div>
                <span class="font-bold text-sm text-brand-navy block">Total Pesanan</span>
                <span class="text-[10px] text-brand-secondary">{{ $order->final_total ? 'Harga final yang telah dikonfirmasi Bu Endang' : 'Harga estimasi katalog' }}</span>
            </div>
            <span class="font-heading font-extrabold text-2xl text-brand-ocean">
                {{ $order->formatted_total }}
            </span>
        </div>
    </div>

    <!-- Pickup and Customer Info -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
        <div class="bg-white rounded-3xl border border-brand-border p-6 shadow-xs space-y-2 text-xs">
            <h3 class="font-heading font-bold text-sm text-brand-navy flex items-center gap-1.5 pb-2 border-b border-gray-100">
                <i data-lucide="map-pin" class="w-4 h-4 text-brand-ocean"></i> Jadwal & Lokasi Pickup
            </h3>
            <p><strong>Tanggal Kebutuhan:</strong> {{ \Carbon\Carbon::parse($order->requested_date)->translatedFormat('l, d F Y') }}</p>
            <p><strong>Jam Pengambilan:</strong> Jam {{ $order->pickup_time }} WIB</p>
            <p class="text-brand-secondary pt-1 leading-relaxed">
                Lokasi: Rumah Produksi Bu Endang, Jl. Lamper Mijen No.334a, Lamper Tengah, Kec. Semarang Sel., Kota Semarang, Jawa Tengah 50248.
            </p>
        </div>

        <div class="bg-white rounded-3xl border border-brand-border p-6 shadow-xs space-y-2 text-xs">
            <h3 class="font-heading font-bold text-sm text-brand-navy flex items-center gap-1.5 pb-2 border-b border-gray-100">
                <i data-lucide="user" class="w-4 h-4 text-brand-ocean"></i> Data Pemesan
            </h3>
            <p><strong>Nama:</strong> {{ $order->customer_name }}</p>
            <p><strong>WhatsApp:</strong> {{ $order->customer_phone }}</p>
            @if($order->customer_email)
                <p><strong>Email:</strong> {{ $order->customer_email }}</p>
            @endif
            @if($order->notes)
                <p class="pt-1 text-slate-500 italic">"{{ $order->notes }}"</p>
            @endif
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="flex flex-wrap items-center justify-between gap-4 pt-4">
        <a href="{{ route('home') }}" class="px-5 py-2.5 rounded-xl border border-brand-border hover:bg-brand-iceblue text-brand-navy text-xs font-bold transition-colors">
            &larr; Beranda Utama
        </a>
        <a href="{{ $whatsappUrl }}" target="_blank" class="px-6 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-md transition-all flex items-center gap-2">
            <i data-lucide="message-circle" class="w-4 h-4"></i> Hubungi Bu Endang di WhatsApp
        </a>
    </div>
</div>
@endsection

