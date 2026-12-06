@extends('layouts.admin')

@section('title', 'History Pesanan Dibatalkan - Admin Bu Endang')
@section('header_title', 'Riwayat Pesanan Dibatalkan (History Batal)')

@section('content')
<div class="space-y-6">
    <!-- Header Banner -->
    <div class="bg-gradient-to-r from-rose-900 via-rose-800 to-slate-900 rounded-3xl p-6 sm:p-8 text-white shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="space-y-1">
            <span class="inline-block px-3 py-1 rounded-full text-xs font-bold bg-white/15 text-rose-200">
                Arsip & Manajemen Pembatalan
            </span>
            <h2 class="text-xl sm:text-2xl font-heading font-extrabold text-white">History Pesanan Dibatalkan</h2>
            <p class="text-xs text-rose-100 max-w-lg leading-relaxed">
                Daftar seluruh pesanan yang dibatalkan oleh Bu Endang maupun pelanggan. Anda dapat meninjau alasan pembatalan atau menghapus data pesanan secara permanen dari database.
            </p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.orders.index') }}" class="px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-white font-bold text-xs transition-colors flex items-center gap-2">
                <i data-lucide="arrow-left" class="w-4 h-4"></i> Kembali ke Semua Pesanan
            </a>
        </div>
    </div>

    <!-- Alert Success -->
    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center gap-2">
            <i data-lucide="check-circle" class="w-4 h-4 shrink-0 text-emerald-600"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Search Bar -->
    <div class="bg-white p-4 sm:p-5 rounded-2xl border border-brand-border shadow-xs">
        <form action="{{ route('admin.orders.cancelled') }}" method="GET" class="flex flex-wrap items-center gap-3">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari No. Pesanan, Nama, atau Alasan Pembatalan..."
                   class="px-3.5 py-2 rounded-xl border border-brand-border text-xs outline-none focus:border-rose-500 w-full sm:w-80">

            <button type="submit" class="px-4 py-2 rounded-xl bg-rose-700 hover:bg-rose-800 text-white font-bold text-xs transition-colors">
                Cari History
            </button>
            @if(request('q'))
                <a href="{{ route('admin.orders.cancelled') }}" class="text-xs text-brand-secondary hover:underline">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <!-- Cancelled Orders Table -->
    <div class="bg-white rounded-3xl border border-brand-border overflow-hidden shadow-xs">
        <div class="p-4 sm:p-5 border-b border-brand-border bg-rose-50/40 flex items-center justify-between">
            <div class="flex items-center gap-2 text-rose-800 font-bold text-xs sm:text-sm">
                <i data-lucide="x-circle" class="w-4 h-4 text-rose-600"></i>
                <span>Total {{ $cancelledCount }} Pesanan Dibatalkan</span>
            </div>
            <span class="text-[11px] text-slate-500">Gunakan opsi hapus untuk membersihkan data dari database</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 border-b border-brand-border text-slate-700 font-bold uppercase tracking-wider">
                    <tr>
                        <th class="py-3 px-4">No. Pesanan</th>
                        <th class="py-3 px-4">Pelanggan</th>
                        <th class="py-3 px-4">Item Dipesan</th>
                        <th class="py-3 px-4">Alasan Pembatalan</th>
                        <th class="py-3 px-4">Total</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($orders as $order)
                        <tr class="hover:bg-rose-50/30 transition-colors">
                            <td class="py-3.5 px-4 font-mono font-bold text-brand-navy">
                                <a href="{{ route('admin.orders.show', $order->id) }}" class="hover:underline text-rose-700">
                                    {{ $order->order_number }}
                                </a>
                                <span class="text-[10px] text-gray-400 block font-normal">Dibuat: {{ $order->created_at->format('d/m/Y H:i') }}</span>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="font-bold text-brand-navy block">{{ $order->customer_name }}</span>
                                <span class="text-[11px] text-brand-secondary font-mono">{{ $order->customer_phone }}</span>
                                @if($order->customer_user_id)
                                    <span class="inline-block px-1.5 py-0.2 rounded text-[9px] bg-blue-100 text-blue-800 font-bold">Member</span>
                                @else
                                    <span class="inline-block px-1.5 py-0.2 rounded text-[9px] bg-gray-100 text-gray-600 font-bold">Guest</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="font-bold text-slate-800">{{ $order->items->count() }} item</span>
                                <p class="text-[10px] text-gray-500 truncate max-w-xs">
                                    {{ $order->items->pluck('item_name')->implode(', ') }}
                                </p>
                            </td>
                            <td class="py-3.5 px-4 max-w-xs">
                                <div class="p-2 rounded-xl bg-rose-50 border border-rose-200 text-rose-900 text-[11px]">
                                    <span class="font-bold block text-rose-800 text-[10px] uppercase">Alasan:</span>
                                    <p class="leading-tight">{{ $order->cancellation_reason ?: 'Tidak disertakan alasan spesifik' }}</p>
                                </div>
                            </td>
                            <td class="py-3.5 px-4 font-bold text-slate-700 whitespace-nowrap">
                                {{ $order->formatted_total }}
                            </td>
                            <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('admin.orders.show', $order->id) }}" class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition-colors" title="Lihat Detail Pesanan">
                                        Detail
                                    </a>
                                    <form action="{{ route('admin.orders.destroy', $order->id) }}" method="POST" onsubmit="return confirm('PERINGATAN: Apakah Anda yakin ingin MENGHAPUS PERMANEN pesanan {{ $order->order_number }} dari database? Tindakan ini tidak dapat dibatalkan.');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-rose-100 hover:bg-rose-200 text-rose-800 text-xs font-bold transition-colors inline-flex items-center gap-1" title="Hapus dari Database">
                                            <i data-lucide="trash-2" class="w-3.5 h-3.5 text-rose-600"></i>
                                            <span>Hapus</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-gray-400">
                                <i data-lucide="check-circle" class="w-8 h-8 mx-auto text-emerald-400 mb-2"></i>
                                <span>Tidak ada riwayat pesanan yang dibatalkan.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($orders->hasPages())
            <div class="p-4 border-t border-brand-border">
                {{ $orders->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
