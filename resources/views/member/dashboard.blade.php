@extends('layouts.member')

@section('title', 'Dashboard Member - SY Handmade')

@section('content')
<div class="space-y-6">
    {{-- Banner Sambutan --}}
    <div class="bg-gradient-to-r from-brand-navy via-brand-ocean to-brand-cyan rounded-2xl p-6 text-white shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-heading font-bold">Selamat Datang, {{ auth()->user()->name }}! 👋</h2>
            <p class="text-xs text-white/80 mt-1">Pantau status pesanan rajutan handmade dan catering acaramu dengan mudah di sini.</p>
        </div>
        <a href="{{ route('home') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-white text-brand-navy hover:bg-brand-iceblue rounded-xl text-xs font-bold transition-colors shadow-sm self-start sm:self-auto">
            <i data-lucide="shopping-bag" class="w-4 h-4 text-brand-ocean"></i> Belanja Produk Baru
        </a>
    </div>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl border border-brand-border p-5 shadow-xs">
            <div class="flex items-center justify-between text-xs text-brand-secondary font-semibold">
                <span>Total Pesanan Saya</span>
                <i data-lucide="shopping-cart" class="w-4 h-4 text-brand-cyan"></i>
            </div>
            <div class="text-2xl font-extrabold text-brand-navy mt-2">{{ $ordersCount }}</div>
            <span class="text-[11px] text-slate-500 mt-1 block">Pesanan terdaftar</span>
        </div>

        <div class="bg-white rounded-2xl border border-brand-border p-5 shadow-xs">
            <div class="flex items-center justify-between text-xs text-brand-secondary font-semibold">
                <span>Pesanan Dalam Proses</span>
                <i data-lucide="clock" class="w-4 h-4 text-amber-500"></i>
            </div>
            <div class="text-2xl font-extrabold text-amber-600 mt-2">{{ $activeOrdersCount }}</div>
            <span class="text-[11px] text-amber-600 mt-1 block">Sedang disiapkan Bu Endang</span>
        </div>

        <div class="bg-white rounded-2xl border border-brand-border p-5 shadow-xs">
            <div class="flex items-center justify-between text-xs text-brand-secondary font-semibold">
                <span>Pesanan Selesai Diambil</span>
                <i data-lucide="check-circle" class="w-4 h-4 text-emerald-600"></i>
            </div>
            <div class="text-2xl font-extrabold text-emerald-700 mt-2">{{ $completedOrdersCount }}</div>
            <span class="text-[11px] text-emerald-600 mt-1 block">Pesanan sukses</span>
        </div>
    </div>

    {{-- Pesanan Terbaru --}}
    <div class="bg-white rounded-2xl border border-brand-border shadow-xs overflow-hidden">
        <div class="p-5 border-b border-brand-border flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i data-lucide="clock" class="w-5 h-5 text-brand-cyan"></i>
                <h3 class="font-heading font-bold text-base text-brand-navy">Pesanan Terbaru Saya</h3>
            </div>
            <a href="{{ route('member.orders.index') }}" class="text-xs text-brand-cyan hover:underline font-bold">
                Lihat Semua Pesanan
            </a>
        </div>

        <div class="divide-y divide-brand-border">
            @forelse($recentOrders as $order)
                <div class="p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 hover:bg-brand-bg/30 transition-colors">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="font-heading font-bold text-brand-navy text-sm">#{{ $order->order_number }}</span>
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
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ $statusBadges[$order->status] ?? 'bg-slate-100' }}">
                                {{ $statusLabels[$order->status] ?? $order->status }}
                            </span>
                        </div>
                        <p class="text-xs text-brand-secondary mt-1">
                            {{ $order->items->count() }} Produk &bull; Tanggal: {{ $order->created_at->format('d M Y') }} &bull; Acara: {{ $order->event_type ?? 'Pribadi' }}
                        </p>
                    </div>

                    <div class="flex items-center justify-between sm:justify-end gap-4">
                        <div class="text-right">
                            <span class="text-[10px] text-brand-secondary block">Total Pesanan</span>
                            <span class="font-extrabold text-brand-navy text-sm">
                                Rp {{ number_format($order->final_total ?? $order->estimated_total, 0, ',', '.') }}
                            </span>
                        </div>
                        <a href="{{ route('member.orders.show', $order->id) }}" class="px-3.5 py-2 rounded-xl bg-brand-cyan hover:bg-brand-ocean text-white text-xs font-semibold shadow-xs transition-colors">
                            Rincian
                        </a>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-brand-secondary">
                    <i data-lucide="shopping-bag" class="w-10 h-10 mx-auto mb-2 text-slate-300"></i>
                    <p class="text-xs">Kamu belum memiliki riwayat pesanan.</p>
                    <a href="{{ route('home') }}" class="mt-3 inline-flex items-center gap-1.5 px-4 py-2 bg-brand-cyan text-white text-xs font-semibold rounded-xl hover:bg-brand-ocean transition-colors">
                        Mulai Belanja
                    </a>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection

