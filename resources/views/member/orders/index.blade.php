@extends('layouts.member')

@section('title', 'Riwayat Pesanan Saya - SY Handmade')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-heading font-bold text-brand-navy">Riwayat Pesanan Saya</h2>
            <p class="text-xs text-brand-secondary mt-1">Daftar semua pesanan kerajinan rajutan dan catering yang pernah kamu buat.</p>
        </div>
        <a href="{{ route('home') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-brand-cyan hover:bg-brand-ocean text-white rounded-xl text-xs font-semibold shadow-xs transition-colors">
            <i data-lucide="plus" class="w-4 h-4"></i> Pesan Produk Baru
        </a>
    </div>

    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-xl text-emerald-800 text-sm flex items-center gap-2">
            <i data-lucide="check-circle" class="w-5 h-5 flex-shrink-0 text-emerald-600"></i>
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-brand-border shadow-xs overflow-hidden">
        <div class="divide-y divide-brand-border">
            @forelse($orders as $order)
                <div class="p-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4 hover:bg-brand-bg/30 transition-colors">
                    <div class="space-y-2">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="font-heading font-bold text-base text-brand-navy">Pesanan #{{ $order->order_number }}</span>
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
                                    'PENDING_CONFIRMATION' => 'Menunggu Konfirmasi',
                                    'WAITING_CUSTOMER_APPROVAL' => 'Menunggu Persetujuan Anda',
                                    'CONFIRMED' => 'Dikonfirmasi',
                                    'IN_PRODUCTION' => 'Sedang Diproduksi',
                                    'READY_FOR_PICKUP' => 'Siap Diambil di Toko',
                                    'COMPLETED' => 'Selesai',
                                    'CANCELLED' => 'Dibatalkan',
                                ];
                            @endphp
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $statusBadges[$order->status] ?? 'bg-slate-100' }}">
                                {{ $statusLabels[$order->status] ?? $order->status }}
                            </span>
                        </div>

                        <div class="text-xs text-brand-secondary flex flex-wrap items-center gap-x-4 gap-y-1">
                            <span><strong class="text-slate-700">Tanggal Pesan:</strong> {{ $order->created_at->format('d M Y, H:i') }}</span>
                            <span><strong class="text-slate-700">Tanggal Diperlukan:</strong> {{ $order->requested_date ? $order->requested_date->format('d M Y') : '-' }}</span>
                            <span><strong class="text-slate-700">Acara:</strong> {{ $order->event_type ?? 'Umum' }}</span>
                        </div>

                        <div class="text-xs text-slate-600">
                            <strong>Item:</strong> {{ $order->items->pluck('item_name')->implode(', ') }}
                        </div>
                    </div>

                    <div class="flex items-center justify-between md:justify-end gap-6 pt-3 md:pt-0 border-t md:border-0 border-brand-border">
                        <div class="text-left md:text-right">
                            <span class="text-[11px] text-brand-secondary block">Total Pembayaran:</span>
                            <span class="text-lg font-extrabold text-brand-navy">
                                Rp {{ number_format($order->final_total ?? $order->estimated_total, 0, ',', '.') }}
                            </span>
                            @if($order->final_total && $order->final_total != $order->estimated_total)
                                <span class="text-[10px] text-emerald-600 block font-medium">(Harga Final Dikonfirmasi)</span>
                            @endif
                        </div>

                        <a href="{{ route('member.orders.show', $order->id) }}" class="px-4 py-2.5 bg-brand-navy hover:bg-brand-ocean text-white rounded-xl text-xs font-semibold shadow-xs transition-colors flex items-center gap-1.5 flex-shrink-0">
                            <span>Lihat Detail</span>
                            <i data-lucide="chevron-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            @empty
                <div class="p-12 text-center text-brand-secondary">
                    <i data-lucide="package" class="w-12 h-12 mx-auto mb-2 text-slate-300"></i>
                    <h4 class="font-heading font-bold text-slate-800">Belum Ada Pesanan</h4>
                    <p class="text-xs mt-1">Jelajahi produk handmade rajutan dan pilihan snack catering kami.</p>
                </div>
            @endforelse
        </div>

        @if($orders->hasPages())
            <div class="p-4 border-t border-brand-border">
                {{ $orders->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

