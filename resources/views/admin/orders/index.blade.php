@extends('layouts.admin')

@section('title', 'Manajemen Pesanan - Bu Endang')
@section('header_title', 'Kelola Seluruh Pesanan Pelanggan')

@section('content')
<div class="space-y-6">
    <!-- Status Filter Badges -->
    <div class="flex flex-wrap items-center gap-2">
        <a href="{{ route('admin.orders.index') }}" class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all {{ !request('status') ? 'bg-brand-navy text-white shadow-xs' : 'bg-white text-brand-navy border border-brand-border hover:bg-brand-iceblue' }}">
            Semua ({{ $statusCounts['all'] }})
        </a>
        <a href="{{ route('admin.orders.index', ['status' => 'PENDING_CONFIRMATION']) }}" class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 {{ request('status') === 'PENDING_CONFIRMATION' ? 'bg-amber-500 text-white shadow-xs' : 'bg-white text-amber-800 border border-amber-200 hover:bg-amber-50' }}">
            <span>Menunggu Konfirmasi</span>
            <span class="px-1.5 py-0.2 rounded-full text-[10px] bg-amber-600 text-white">{{ $statusCounts['PENDING_CONFIRMATION'] }}</span>
        </a>
        <a href="{{ route('admin.orders.index', ['status' => 'CONFIRMED']) }}" class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 {{ request('status') === 'CONFIRMED' ? 'bg-blue-600 text-white shadow-xs' : 'bg-white text-blue-800 border border-blue-200 hover:bg-blue-50' }}">
            <span>Terkonfirmasi</span>
            <span class="px-1.5 py-0.2 rounded-full text-[10px] bg-blue-700 text-white">{{ $statusCounts['CONFIRMED'] }}</span>
        </a>
        <a href="{{ route('admin.orders.index', ['status' => 'IN_PRODUCTION']) }}" class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 {{ request('status') === 'IN_PRODUCTION' ? 'bg-sky-600 text-white shadow-xs' : 'bg-white text-sky-800 border border-sky-200 hover:bg-sky-50' }}">
            <span>Produksi</span>
            <span class="px-1.5 py-0.2 rounded-full text-[10px] bg-sky-700 text-white">{{ $statusCounts['IN_PRODUCTION'] }}</span>
        </a>
        <a href="{{ route('admin.orders.index', ['status' => 'READY_FOR_PICKUP']) }}" class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 {{ request('status') === 'READY_FOR_PICKUP' ? 'bg-emerald-600 text-white shadow-xs' : 'bg-white text-emerald-800 border border-emerald-200 hover:bg-emerald-50' }}">
            <span>Siap Diambil</span>
            <span class="px-1.5 py-0.2 rounded-full text-[10px] bg-emerald-700 text-white">{{ $statusCounts['READY_FOR_PICKUP'] }}</span>
        </a>
        <a href="{{ route('admin.orders.index', ['status' => 'COMPLETED']) }}" class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 {{ request('status') === 'COMPLETED' ? 'bg-slate-700 text-white shadow-xs' : 'bg-white text-slate-700 border border-slate-200 hover:bg-slate-50' }}">
            <span>Selesai</span>
            <span class="px-1.5 py-0.2 rounded-full text-[10px] bg-slate-800 text-white">{{ $statusCounts['COMPLETED'] }}</span>
        </a>
        <a href="{{ route('admin.orders.cancelled') }}" class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 {{ request()->routeIs('admin.orders.cancelled') || request('status') === 'CANCELLED' ? 'bg-rose-600 text-white shadow-xs' : 'bg-white text-rose-800 border border-rose-200 hover:bg-rose-50' }}">
            <span>History Batal</span>
            <span class="px-1.5 py-0.2 rounded-full text-[10px] bg-rose-700 text-white">{{ $statusCounts['CANCELLED'] }}</span>
        </a>
    </div>

    <!-- Search & Date Filter Bar -->
    <div class="bg-white p-4 sm:p-5 rounded-2xl border border-brand-border shadow-xs">
        <form action="{{ route('admin.orders.index') }}" method="GET" class="flex flex-wrap items-center gap-3">
            @if(request('status'))
                <input type="hidden" name="status" value="{{ request('status') }}">
            @endif

            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari No. Pesanan, Nama, atau No. WA..."
                   class="px-3.5 py-2 rounded-xl border border-brand-border text-xs outline-none focus:border-brand-ocean w-full sm:w-72">

            <div class="flex items-center gap-2 text-xs">
                <span class="text-brand-secondary font-medium">Tgl Pickup:</span>
                <input type="date" name="date" value="{{ request('date') }}"
                       class="px-3 py-1.5 rounded-xl border border-brand-border text-xs outline-none bg-white">
            </div>

            <button type="submit" class="px-4 py-2 rounded-xl bg-brand-navy hover:bg-brand-ocean text-white font-bold text-xs transition-colors">
                Terapkan Filter
            </button>
            @if(request('q') || request('date'))
                <a href="{{ route('admin.orders.index', ['status' => request('status')]) }}" class="text-xs text-brand-secondary hover:underline">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <!-- Orders Table -->
    <div class="bg-white rounded-3xl border border-brand-border overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-brand-iceblue/50 border-b border-brand-border text-brand-navy font-bold uppercase tracking-wider">
                    <tr>
                        <th class="py-3 px-4">No. Pesanan</th>
                        <th class="py-3 px-4">Pelanggan</th>
                        <th class="py-3 px-4">Item Pesanan</th>
                        <th class="py-3 px-4">Jadwal Pickup</th>
                        <th class="py-3 px-4">Total</th>
                        <th class="py-3 px-4">Status Bayar</th>
                        <th class="py-3 px-4">Status Pesanan</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($orders as $order)
                        <tr class="hover:bg-brand-bg/60 transition-colors">
                            <td class="py-3 px-4 font-mono font-bold text-brand-navy">
                                <a href="{{ route('admin.orders.show', $order->id) }}" class="hover:underline text-brand-ocean">
                                    {{ $order->order_number }}
                                </a>
                                <span class="text-[10px] text-gray-400 block font-normal">{{ $order->created_at->format('d/m/Y H:i') }}</span>
                            </td>
                            <td class="py-3 px-4">
                                <span class="font-bold text-brand-navy block">{{ $order->customer_name }}</span>
                                <span class="text-[11px] text-brand-secondary font-mono">{{ $order->customer_phone }}</span>
                                @if($order->customer_user_id)
                                    <span class="inline-block px-1.5 py-0.2 rounded text-[9px] bg-blue-100 text-blue-800 font-bold">Member</span>
                                @else
                                    <span class="inline-block px-1.5 py-0.2 rounded text-[9px] bg-gray-100 text-gray-600 font-bold">Guest</span>
                                @endif
                            </td>
                            <td class="py-3 px-4">
                                <span class="font-bold text-brand-text">{{ $order->items->count() }} macam item</span>
                                <p class="text-[10px] text-gray-500 truncate max-w-xs">
                                    {{ $order->items->pluck('item_name')->implode(', ') }}
                                </p>
                            </td>
                            <td class="py-3 px-4 whitespace-nowrap">
                                <span class="font-bold text-brand-navy block">{{ \Carbon\Carbon::parse($order->requested_date)->format('d/m/Y') }}</span>
                                <span class="text-[10px] text-gray-400">Jam {{ $order->pickup_time }} WIB</span>
                            </td>
                            <td class="py-3 px-4 font-bold text-brand-ocean">
                                {{ $order->formatted_total }}
                            </td>
                            <td class="py-3 px-4">
                                @if($order->isFullyPaid())
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">Lunas</span>
                                @elseif($order->total_paid > 0)
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-purple-100 text-purple-800">DP Rp {{ number_format($order->total_paid, 0, ',', '.') }}</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-gray-100 text-gray-600">Belum Bayar</span>
                                @endif
                            </td>
                            <td class="py-3 px-4">
                                <span class="inline-block px-2.5 py-1 rounded-full text-[10px] font-bold border {{ $order->status_badge_class }}">
                                    {{ $order->status_label }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('admin.orders.show', $order->id) }}" class="px-3 py-1.5 rounded-xl bg-brand-ocean hover:bg-brand-navy text-white font-bold text-xs transition-colors inline-flex items-center gap-1 shadow-xs">
                                        <span>Kelola</span> <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                                    </a>
                                    @if($order->status === 'CANCELLED')
                                        <form action="{{ route('admin.orders.destroy', $order->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin MENGHAPUS PERMANEN pesanan batal {{ $order->order_number }} dari database?');" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 text-rose-500 hover:bg-rose-50 rounded-lg transition-colors" title="Hapus dari Database">
                                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-8 text-center text-gray-400">Tidak ada data pesanan yang sesuai filter</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-gray-100">
            {{ $orders->links() }}
        </div>
    </div>
</div>
@endsection

