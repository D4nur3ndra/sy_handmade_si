@extends('layouts.admin')

@section('title', 'Dashboard Administrator - Bu Endang')
@section('header_title', 'Ringkasan Bisnis & Dashboard')

@section('content')
<div class="space-y-6 max-w-full">

    <!-- Top Key Metrics Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <!-- Revenue Received -->
        <div class="bg-white rounded-2xl border border-brand-border p-5 shadow-xs flex items-center justify-between gap-3 min-w-0">
            <div class="min-w-0">
                <span class="text-xs text-brand-secondary font-medium block">Pendapatan Diterima</span>
                <span class="font-heading font-extrabold text-xl text-emerald-600 block mt-1 truncate">
                    Rp {{ number_format($totalRevenueReceived, 0, ',', '.') }}
                </span>
                <span class="text-[11px] text-gray-400">Pembayaran terverifikasi lunas</span>
            </div>
            <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                <i data-lucide="wallet" class="w-5 h-5"></i>
            </div>
        </div>

        <!-- Orders In Production -->
        <div class="bg-white rounded-2xl border border-brand-border p-5 shadow-xs flex items-center justify-between gap-3 min-w-0">
            <div class="min-w-0">
                <span class="text-xs text-brand-secondary font-medium block">Dalam Produksi</span>
                <span class="font-heading font-extrabold text-xl text-brand-ocean block mt-1">
                    {{ $inProductionOrders }}
                </span>
                <span class="text-[11px] text-brand-secondary">Sedang dikerjakan tim</span>
            </div>
            <div class="w-11 h-11 rounded-xl bg-brand-iceblue text-brand-ocean flex items-center justify-center shrink-0">
                <i data-lucide="hammer" class="w-5 h-5"></i>
            </div>
        </div>

        <!-- Pending Confirmation Orders -->
        <div class="bg-white rounded-2xl border border-brand-border p-5 shadow-xs flex items-center justify-between gap-3 min-w-0">
            <div class="min-w-0">
                <span class="text-xs text-brand-secondary font-medium block">Pesanan Menunggu</span>
                <span class="font-heading font-extrabold text-xl text-rose-600 block mt-1">
                    {{ $pendingOrders }}
                </span>
                <span class="text-[11px] text-rose-500 font-semibold">Perlu konfirmasi segera</span>
            </div>
            <div class="w-11 h-11 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
                <i data-lucide="bell" class="w-5 h-5"></i>
            </div>
        </div>
    </div>

    <!-- Secondary Metrics Row -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
        <div class="bg-white rounded-xl border border-brand-border p-4 text-center min-w-0">
            <span class="text-xs text-gray-500 block">Total Pesanan</span>
            <span class="font-heading font-bold text-lg text-brand-navy">{{ $totalOrders }}</span>
        </div>
        <div class="bg-white rounded-xl border border-brand-border p-4 text-center min-w-0">
            <span class="text-xs text-gray-500 block">Katalog Aktif</span>
            <span class="font-heading font-bold text-lg text-brand-navy">{{ $totalCatalog }}</span>
        </div>
        <div class="bg-white rounded-xl border border-brand-border p-4 text-center min-w-0">
            <span class="text-xs text-gray-500 block">Pekerja</span>
            <span class="font-heading font-bold text-lg text-brand-navy">{{ $totalWorkers }} Org</span>
        </div>
        <div class="bg-white rounded-xl border border-brand-border p-4 text-center min-w-0">
            <span class="text-xs text-gray-500 block">Member</span>
            <span class="font-heading font-bold text-lg text-brand-navy">{{ $totalMembers }}</span>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <!-- Revenue Trend Chart -->
        <div class="bg-white rounded-2xl border border-brand-border p-5 shadow-xs min-w-0">
            <h3 class="font-heading font-bold text-sm text-brand-navy flex items-center gap-2 mb-4">
                <i data-lucide="trending-up" class="w-4 h-4 text-emerald-600"></i> Tren Pendapatan (6 Bulan)
            </h3>
            <div class="relative h-52">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>

        <!-- Orders Trend Chart -->
        <div class="bg-white rounded-2xl border border-brand-border p-5 shadow-xs min-w-0">
            <h3 class="font-heading font-bold text-sm text-brand-navy flex items-center gap-2 mb-4">
                <i data-lucide="bar-chart-3" class="w-4 h-4 text-brand-ocean"></i> Jumlah Pesanan Masuk
            </h3>
            <div class="relative h-52">
                <canvas id="ordersChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Recent Orders & Audit Log -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        <!-- Recent Orders -->
        <div class="lg:col-span-7 bg-white rounded-2xl border border-brand-border p-5 shadow-xs min-w-0">
            <div class="flex items-center justify-between pb-3 border-b border-gray-100 mb-3">
                <h3 class="font-heading font-bold text-sm text-brand-navy flex items-center gap-2">
                    <i data-lucide="shopping-cart" class="w-4 h-4 text-brand-ocean"></i> Pesanan Terbaru
                </h3>
                <a href="{{ route('admin.orders.index') }}" class="text-xs font-bold text-brand-ocean hover:underline">
                    Lihat Semua
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b border-gray-100 text-gray-400 font-bold uppercase tracking-wider">
                            <th class="py-2">No. Pesanan</th>
                            <th class="py-2">Pelanggan</th>
                            <th class="py-2">Pickup</th>
                            <th class="py-2">Total</th>
                            <th class="py-2">Status</th>
                            <th class="py-2 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($recentOrders as $order)
                            <tr class="hover:bg-brand-bg/60 transition-colors">
                                <td class="py-2.5 font-mono font-bold text-brand-navy">
                                    <a href="{{ route('admin.orders.show', $order->id) }}" class="hover:underline text-brand-ocean">
                                        {{ $order->order_number }}
                                    </a>
                                </td>
                                <td class="py-2.5">
                                    <span class="font-semibold block text-brand-text">{{ $order->customer_name }}</span>
                                    <span class="text-[10px] text-gray-400">{{ $order->customer_phone }}</span>
                                </td>
                                <td class="py-2.5 text-slate-500 whitespace-nowrap">
                                    {{ \Carbon\Carbon::parse($order->requested_date)->format('d/m/Y') }}
                                </td>
                                <td class="py-2.5 font-bold text-brand-navy whitespace-nowrap">
                                    {{ $order->formatted_total }}
                                </td>
                                <td class="py-2.5">
                                    <span class="inline-block px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $order->status_badge_class }}">
                                        {{ $order->status_label }}
                                    </span>
                                </td>
                                <td class="py-2.5 text-right">
                                    <a href="{{ route('admin.orders.show', $order->id) }}" class="p-1.5 rounded-lg text-brand-ocean hover:bg-brand-iceblue inline-block" title="Detail">
                                        <i data-lucide="eye" class="w-4 h-4"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-6 text-center text-gray-400">Belum ada transaksi pesanan</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Audit Log -->
        <div class="lg:col-span-5 bg-white rounded-2xl border border-brand-border p-5 shadow-xs min-w-0">
            <h3 class="font-heading font-bold text-sm text-brand-navy pb-3 border-b border-gray-100 mb-3 flex items-center gap-2">
                <i data-lucide="shield-alert" class="w-4 h-4 text-brand-ocean"></i> Log Aktivitas Audit
            </h3>

            <div class="space-y-2 max-h-80 overflow-y-auto pr-1 text-xs custom-scrollbar">
                @forelse($recentActivities as $log)
                    <div class="p-3 rounded-xl bg-brand-bg border border-brand-border/60 space-y-0.5">
                        <div class="flex items-center justify-between text-[11px]">
                            <span class="font-bold text-brand-navy font-mono truncate max-w-[55%]">{{ $log->action }}</span>
                            <span class="text-gray-400 shrink-0">{{ $log->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="text-[11px] text-brand-secondary">
                            Oleh: <strong class="text-brand-text">{{ $log->user ? $log->user->name : 'Sistem' }}</strong>
                            &bull; {{ $log->entity_type }} #{{ $log->entity_id }}
                        </p>
                    </div>
                @empty
                    <p class="py-6 text-center text-gray-400 text-xs">Belum ada aktivitas audit</p>
                @endforelse
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Revenue Chart
        const ctxRev = document.getElementById('revenueChart');
        if (ctxRev) {
            new Chart(ctxRev, {
                type: 'line',
                data: {
                    labels: @json($months),
                    datasets: [{
                        label: 'Pendapatan (Rp)',
                        data: @json($revenueData),
                        borderColor: '#1768B5',
                        backgroundColor: 'rgba(53, 184, 227, 0.15)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.35,
                        pointBackgroundColor: '#123B78',
                        pointRadius: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) { return 'Rp ' + (value / 1000).toLocaleString('id-ID') + 'k'; }
                            }
                        }
                    }
                }
            });
        }

        // Orders Chart
        const ctxOrd = document.getElementById('ordersChart');
        if (ctxOrd) {
            new Chart(ctxOrd, {
                type: 'bar',
                data: {
                    labels: @json($months),
                    datasets: [{
                        label: 'Jumlah Pesanan',
                        data: @json($ordersData),
                        backgroundColor: '#35B8E3',
                        borderRadius: 8,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, ticks: { stepSize: 1 } }
                    }
                }
            });
        }
    });
</script>
@endpush

