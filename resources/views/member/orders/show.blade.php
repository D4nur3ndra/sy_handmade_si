@extends('layouts.member')

@section('title', 'Detail Pesanan #' . $order->order_number . ' - SY Handmade')

@section('content')
<div class="space-y-6" x-data="{ cancelModal: false }">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex items-center gap-3">
            <a href="{{ route('member.orders.index') }}" class="p-2 rounded-xl bg-white border border-brand-border text-brand-secondary hover:text-brand-navy transition-colors">
                <i data-lucide="arrow-left" class="w-5 h-5"></i>
            </a>
            <div>
                <div class="flex items-center gap-3">
                    <h2 class="text-xl font-heading font-bold text-brand-navy">Pesanan #{{ $order->order_number }}</h2>
                    @php
                        $statusBadges = [
                            'PENDING_CONFIRMATION' => 'bg-amber-100 text-amber-800',
                            'WAITING_CUSTOMER_APPROVAL' => 'bg-purple-100 text-purple-800',
                            'CONFIRMED' => 'bg-blue-100 text-blue-800',
                            'IN_PRODUCTION' => 'bg-cyan-100 text-cyan-800',
                            'READY_FOR_PICKUP' => 'bg-indigo-100 text-indigo-800',
                            'COMPLETED' => 'bg-emerald-100 text-emerald-800',
                            'CANCELLED' => 'bg-rose-100 text-rose-800',
                        ];
                        $statusLabels = [
                            'PENDING_CONFIRMATION' => 'Menunggu Konfirmasi Bu Endang',
                            'WAITING_CUSTOMER_APPROVAL' => 'Menunggu Persetujuan Anda',
                            'CONFIRMED' => 'Dikonfirmasi (Siap Dibuat)',
                            'IN_PRODUCTION' => 'Sedang Diproduksi',
                            'READY_FOR_PICKUP' => 'Siap Diambil di Toko!',
                            'COMPLETED' => 'Selesai',
                            'CANCELLED' => 'Dibatalkan',
                        ];
                    @endphp
                    <span class="px-3 py-1 rounded-full text-xs font-bold {{ $statusBadges[$order->status] ?? 'bg-slate-100' }}">
                        {{ $statusLabels[$order->status] ?? $order->status }}
                    </span>
                </div>
                <p class="text-xs text-brand-secondary mt-0.5">Dipesan pada {{ $order->created_at->format('d F Y, H:i') }} WIB</p>
            </div>
        </div>

        <div class="flex items-center gap-2">
            @if($whatsappUrl)
                <a href="{{ $whatsappUrl }}" target="_blank" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-sm transition-colors">
                    <i data-lucide="message-circle" class="w-4 h-4"></i> Chat Bu Endang di WhatsApp
                </a>
            @endif

            @if($order->status === 'PENDING_CONFIRMATION')
                <button @click="cancelModal = true" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-semibold transition-colors">
                    <i data-lucide="x-circle" class="w-4 h-4"></i> Batalkan
                </button>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-xl text-emerald-800 text-sm flex items-center gap-2">
            <i data-lucide="check-circle" class="w-5 h-5 flex-shrink-0 text-emerald-600"></i>
            {{ session('success') }}
        </div>
    @endif

    {{-- Visual Timeline Alur Pesanan --}}
    <div class="bg-white rounded-2xl border border-brand-border shadow-xs p-6">
        <h3 class="font-heading font-bold text-xs uppercase tracking-wider text-brand-secondary mb-4">Alur Status Pesanan Anda</h3>
        @php
            $stages = [
                ['key' => 'PENDING_CONFIRMATION', 'label' => 'Review', 'icon' => 'clock'],
                ['key' => 'CONFIRMED', 'label' => 'Dikonfirmasi', 'icon' => 'check-circle'],
                ['key' => 'IN_PRODUCTION', 'label' => 'Diproduksi', 'icon' => 'hammer'],
                ['key' => 'READY_FOR_PICKUP', 'label' => 'Siap Ambil', 'icon' => 'store'],
                ['key' => 'COMPLETED', 'label' => 'Selesai', 'icon' => 'package-check'],
            ];
            $orderStatusOrder = ['PENDING_CONFIRMATION' => 1, 'WAITING_CUSTOMER_APPROVAL' => 1.5, 'CONFIRMED' => 2, 'IN_PRODUCTION' => 3, 'READY_FOR_PICKUP' => 4, 'COMPLETED' => 5, 'CANCELLED' => -1];
            $currentRank = $orderStatusOrder[$order->status] ?? 1;
        @endphp

        <div class="grid grid-cols-5 gap-2 text-center">
            @foreach($stages as $idx => $st)
                @php
                    $stageRank = $idx + 1;
                    $isPassed = $currentRank >= $stageRank;
                    $isCurrent = ($currentRank == $stageRank) || ($currentRank == 1.5 && $stageRank == 1);
                @endphp
                <div class="space-y-2">
                    <div class="w-10 h-10 mx-auto rounded-full flex items-center justify-center font-bold text-xs transition-colors {{ $isPassed ? 'bg-brand-cyan text-white shadow-xs' : 'bg-slate-100 text-slate-400' }} {{ $isCurrent ? 'ring-4 ring-brand-cyan/20' : '' }}">
                        <i data-lucide="{{ $st['icon'] }}" class="w-4 h-4"></i>
                    </div>
                    <span class="block text-[11px] font-bold {{ $isPassed ? 'text-brand-navy' : 'text-slate-400' }}">
                        {{ $st['label'] }}
                    </span>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Detail Produk --}}
    <div class="bg-white rounded-2xl border border-brand-border shadow-xs p-6 space-y-4">
        <h3 class="font-heading font-bold text-brand-navy text-sm uppercase tracking-wider flex items-center gap-2">
            <i data-lucide="shopping-bag" class="w-4 h-4 text-brand-cyan"></i>
            Daftar Produk yang Dipesan
        </h3>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-brand-border text-left text-xs uppercase tracking-wider text-brand-secondary bg-slate-50">
                        <th class="py-3 px-3">Produk</th>
                        <th class="py-3 px-3">Opsi / Kustomisasi</th>
                        <th class="py-3 px-3 text-center">Jumlah</th>
                        <th class="py-3 px-3 text-right">Harga</th>
                        <th class="py-3 px-3 text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-brand-border">
                    @foreach($order->items as $item)
                        <tr>
                            <td class="py-3.5 px-3">
                                <div class="font-semibold text-brand-navy">{{ $item->item_name }}</div>
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $item->item_type === 'handmade' ? 'bg-cyan-50 text-cyan-800' : 'bg-amber-50 text-amber-800' }}">
                                    {{ $item->item_type }}
                                </span>
                            </td>
                            <td class="py-3.5 px-3 text-xs text-brand-secondary">
                                @if($item->item_options)
                                    @foreach($item->item_options as $k => $v)
                                        <div><strong>{{ ucfirst(str_replace('_', ' ', $k)) }}:</strong> {{ is_array($v) ? implode(', ', $v) : $v }}</div>
                                    @endforeach
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                                @if($item->notes)
                                    <div class="italic text-slate-500 mt-1">Catatan: {{ $item->notes }}</div>
                                @endif
                            </td>
                            <td class="py-3.5 px-3 text-center font-bold">{{ $item->quantity }}</td>
                            <td class="py-3.5 px-3 text-right">Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                            <td class="py-3.5 px-3 text-right font-bold text-brand-navy">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="border-t-2 border-brand-border">
                        <td colspan="4" class="py-3 px-3 text-right font-medium text-brand-secondary">Estimasi Pemesanan Awal:</td>
                        <td class="py-3 px-3 text-right font-semibold text-brand-secondary">Rp {{ number_format($order->estimated_total, 0, ',', '.') }}</td>
                    </tr>
                    @if($order->final_total)
                        <tr class="bg-brand-iceblue/30 font-bold text-brand-navy">
                            <td colspan="4" class="py-3 px-3 text-right text-base">Total Akhir yang Dikonfirmasi Bu Endang:</td>
                            <td class="py-3 px-3 text-right text-lg font-extrabold text-brand-navy">Rp {{ number_format($order->final_total, 0, ',', '.') }}</td>
                        </tr>
                    @endif
                </tfoot>
            </table>
        </div>
    </div>

    {{-- Petunjuk Pengambilan & Info Acara --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border border-brand-border shadow-xs p-6 space-y-3">
            <h4 class="font-heading font-bold text-brand-navy text-xs uppercase tracking-wider flex items-center gap-2">
                <i data-lucide="map-pin" class="w-4 h-4 text-brand-ocean"></i>
                Informasi Pengambilan di Toko
            </h4>
            <div class="text-xs space-y-2 text-slate-700 leading-relaxed">
                <p><strong>Alamat Rumah Produksi Bu Endang:</strong><br>
                    Jl. Lamper Mijen No.334a, Lamper Tengah, Kec. Semarang Sel., Kota Semarang, Jawa Tengah 50248.
                </p>
                <p><strong>Tanggal Pengambilan Disepakati:</strong><br>
                    <span class="font-bold text-brand-ocean text-sm">{{ $order->approved_date ? $order->approved_date->format('d F Y') : ($order->requested_date ? $order->requested_date->format('d F Y') : 'Menunggu Konfirmasi') }}</span>
                </p>
                <div class="p-3 bg-brand-bg rounded-xl text-slate-600 text-xs italic">
                    Tunjukkan nomor pesanan <strong>#{{ $order->order_number }}</strong> saat mengambil barang di tempat Bu Endang.
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-brand-border shadow-xs p-6 space-y-3">
            <h4 class="font-heading font-bold text-brand-navy text-xs uppercase tracking-wider flex items-center gap-2">
                <i data-lucide="credit-card" class="w-4 h-4 text-emerald-600"></i>
                Status Pembayaran
            </h4>
            <div class="text-xs space-y-2">
                @if($order->payments->count() > 0)
                    <div class="p-3 bg-emerald-50 border border-emerald-200 rounded-xl text-emerald-900 font-semibold">
                        <div class="flex items-center gap-1.5 text-emerald-700 mb-1">
                            <i data-lucide="check-circle" class="w-4 h-4"></i> Pembayaran Tercatat:
                        </div>
                        @foreach($order->payments as $pmt)
                            <div class="flex justify-between py-1 border-t border-emerald-200/60 text-xs">
                                <span>{{ $pmt->payment_number }} ({{ $pmt->payment_date->format('d/m/Y') }})</span>
                                <span class="font-bold">Rp {{ number_format($pmt->amount, 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-slate-600">
                        Pembayaran dapat dilakukan melalui transfer rekening bank Bu Endang (BCA) atau tunai saat pengambilan di toko. Hubungi Bu Endang via WhatsApp untuk konfirmasi bukti transfer.
                    </p>
                @endif
            </div>
        </div>
    </div>

    {{-- Modal Pembatalan Pesanan --}}
    <div x-show="cancelModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm">
        <div @click.away="cancelModal = false" class="bg-white rounded-2xl max-w-md w-full p-6 space-y-4 shadow-xl">
            <div class="flex items-center gap-3 text-rose-600">
                <i data-lucide="alert-triangle" class="w-6 h-6"></i>
                <h3 class="font-heading font-bold text-base text-slate-900">Batalkan Pesanan Ini?</h3>
            </div>
            <p class="text-xs text-slate-600">
                Anda hanya dapat membatalkan pesanan selama status masih <strong>Menunggu Konfirmasi</strong>. Berikan alasan pembatalan Anda:
            </p>
            <form action="{{ route('member.orders.cancel', $order->id) }}" method="POST" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Alasan Pembatalan *</label>
                    <textarea name="reason" rows="3" required placeholder="Contoh: Tanggal acara dimajukan / salah memilih jumlah produk..." class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs"></textarea>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="cancelModal = false" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-semibold">Tutup</button>
                    <button type="submit" class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-xs font-semibold">Ya, Batalkan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

