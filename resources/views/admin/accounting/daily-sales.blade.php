@extends('layouts.admin')

@section('title', 'Laporan Penjualan Harian - SY Handmade')
@section('header_title', 'Laporan Penjualan Harian')

@section('content')
<div class="space-y-6">

    {{-- Top Action Header (Print Friendly) --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-heading font-extrabold text-brand-navy flex items-center gap-2">
                <i data-lucide="calendar-check" class="w-6 h-6 text-brand-ocean"></i>
                Laporan Penjualan Harian
            </h2>
            <p class="text-xs text-brand-secondary mt-1">
                Rekapitulasi transaksi pesanan, penerimaan kas, dan volume produk terjual harian Bu Endang.
            </p>
        </div>
        <div class="flex items-center gap-2 print:hidden">
            <a href="{{ route('admin.accounting.daily-sales.excel', ['date' => $selectedDate]) }}"
               class="inline-flex items-center gap-1.5 px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-semibold shadow-xs transition-colors">
                <i data-lucide="download" class="w-4 h-4"></i> Export Excel (CSV)
            </a>
            <button onclick="window.print()"
                    class="inline-flex items-center gap-1.5 px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white rounded-xl text-xs font-semibold shadow-xs transition-colors">
                <i data-lucide="printer" class="w-4 h-4"></i> Cetak Laporan
            </button>
        </div>
    </div>

    {{-- Filter Tanggal Penjualan --}}
    <div class="bg-white rounded-2xl border border-brand-border shadow-xs p-5 print:hidden">
        <form method="GET" action="{{ route('admin.accounting.daily-sales') }}" class="flex flex-col sm:flex-row items-center gap-4">
            <div class="w-full sm:w-auto flex-1">
                <label for="date-input" class="block text-xs font-bold text-brand-navy mb-1.5">Pilih Tanggal Penjualan:</label>
                <input type="date" id="date-input" name="date" value="{{ $selectedDate }}"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-brand-border text-xs font-semibold text-brand-navy focus:outline-none focus:ring-2 focus:ring-brand-cyan/20">
            </div>
            <div class="w-full sm:w-auto sm:self-end flex gap-2">
                <button type="submit"
                        class="w-full sm:w-auto px-5 py-2.5 bg-brand-navy hover:bg-brand-ocean text-white rounded-xl text-xs font-bold shadow-xs transition-colors flex items-center justify-center gap-2">
                    <i data-lucide="search" class="w-4 h-4"></i> Tampilkan
                </button>
                <a href="{{ route('admin.accounting.daily-sales', ['date' => date('Y-m-d')]) }}"
                   class="w-full sm:w-auto px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-bold transition-colors text-center">
                    Hari Ini
                </a>
            </div>
        </form>
    </div>

    {{-- Print Title Header (Only Visible on Print) --}}
    <div class="hidden print:block text-center border-b border-gray-300 pb-4 mb-4">
        <h1 class="font-heading font-extrabold text-xl text-slate-900">SY HANDMADE & SNACK CATERING BU ENDANG</h1>
        <p class="text-xs text-slate-600">Jl. Lamper Mijen No.334a, Lamper Tengah, Semarang • WhatsApp: 085866824857</p>
        <h2 class="text-base font-bold text-slate-800 mt-2">LAPORAN PENJUALAN & PENERIMAAN HARIAN</h2>
        <p class="text-xs font-semibold text-slate-700">Tanggal: {{ \Carbon\Carbon::parse($selectedDate)->translatedFormat('l, d F Y') }}</p>
    </div>

    {{-- Kartu KPI / Metrik Ringkasan Harian --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        {{-- Total Kas Diterima --}}
        <div class="bg-white rounded-2xl border border-brand-border p-5 shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold text-emerald-700 uppercase tracking-wider block">Kas Diterima (Hari Ini)</span>
                <span class="font-heading font-extrabold text-2xl text-emerald-600 block mt-1">
                    Rp {{ number_format($totalDailyRevenue, 0, ',', '.') }}
                </span>
                <span class="text-[11px] text-gray-500 font-medium">Pembayaran lunas/cicilan masuk</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                <i data-lucide="wallet" class="w-6 h-6"></i>
            </div>
        </div>

        {{-- Total Nilai Pesanan --}}
        <div class="bg-white rounded-2xl border border-brand-border p-5 shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold text-brand-ocean uppercase tracking-wider block">Nilai Pesanan Masuk</span>
                <span class="font-heading font-extrabold text-2xl text-brand-navy block mt-1">
                    Rp {{ number_format($totalDailyOrderValue, 0, ',', '.') }}
                </span>
                <span class="text-[11px] text-gray-500 font-medium">{{ $totalDailyOrders }} pesanan baru</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-brand-iceblue text-brand-ocean flex items-center justify-center shrink-0">
                <i data-lucide="shopping-bag" class="w-6 h-6"></i>
            </div>
        </div>

        {{-- Penjualan Rajut --}}
        <div class="bg-white rounded-2xl border border-brand-border p-5 shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold text-sky-700 uppercase tracking-wider block">Produk Rajut</span>
                <span class="font-heading font-extrabold text-2xl text-sky-800 block mt-1">
                    {{ $handmadeItemsCount }} <span class="text-sm font-normal text-gray-500">Unit</span>
                </span>
                <span class="text-[11px] text-gray-500 font-medium">Omset: Rp {{ number_format($handmadeRevenue, 0, ',', '.') }}</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-sky-50 text-sky-600 flex items-center justify-center shrink-0">
                <i data-lucide="sparkles" class="w-6 h-6"></i>
            </div>
        </div>

        {{-- Penjualan Snack --}}
        <div class="bg-white rounded-2xl border border-brand-border p-5 shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold text-amber-700 uppercase tracking-wider block">Snack Catering</span>
                <span class="font-heading font-extrabold text-2xl text-amber-800 block mt-1">
                    {{ $snackItemsCount }} <span class="text-sm font-normal text-gray-500">Pcs</span>
                </span>
                <span class="text-[11px] text-gray-500 font-medium">Omset: Rp {{ number_format($snackRevenue, 0, ',', '.') }}</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                <i data-lucide="utensils" class="w-6 h-6"></i>
            </div>
        </div>
    </div>

    {{-- Tabel 1: Rincian Pesanan Masuk Harian --}}
    <div class="bg-white rounded-3xl border border-brand-border shadow-xs overflow-hidden">
        <div class="p-5 border-b border-brand-border/60 flex items-center justify-between">
            <div>
                <h3 class="font-heading font-bold text-base text-brand-navy flex items-center gap-2">
                    <i data-lucide="clipboard-list" class="w-5 h-5 text-brand-ocean"></i>
                    Rincian Pesanan Masuk ({{ \Carbon\Carbon::parse($selectedDate)->translatedFormat('d F Y') }})
                </h3>
                <p class="text-xs text-brand-secondary mt-0.5">Daftar seluruh pesanan yang dibuat oleh pelanggan pada hari ini.</p>
            </div>
            <span class="px-3 py-1 bg-slate-100 text-slate-700 font-bold rounded-full text-xs">
                Total: {{ $orders->count() }} Pesanan
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-brand-border text-slate-600 font-bold uppercase tracking-wider">
                        <th class="py-3 px-4">Jam</th>
                        <th class="py-3 px-4">No. Pesanan</th>
                        <th class="py-3 px-4">Pelanggan & Kontak</th>
                        <th class="py-3 px-4">Item & Kuantitas</th>
                        <th class="py-3 px-4">Jadwal Pickup</th>
                        <th class="py-3 px-4 text-right">Total Nilai</th>
                        <th class="py-3 px-4 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-brand-border">
                    @forelse($orders as $ord)
                        <tr class="hover:bg-brand-bg/40 transition-colors">
                            <td class="py-3.5 px-4 font-mono text-slate-500 whitespace-nowrap">
                                {{ $ord->created_at->format('H:i') }} WIB
                            </td>
                            <td class="py-3.5 px-4 font-mono font-bold text-brand-navy">
                                <a href="{{ route('admin.orders.show', $ord->id) }}" class="text-brand-ocean hover:underline">
                                    {{ $ord->order_number }}
                                </a>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="font-bold text-slate-900 block">{{ $ord->customer_name }}</span>
                                <span class="text-[11px] text-slate-500 flex items-center gap-1">
                                    <i data-lucide="phone" class="w-3 h-3 text-emerald-600"></i> {{ $ord->customer_phone }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4">
                                <ul class="space-y-1">
                                    @foreach($ord->items as $it)
                                        <li class="flex items-center gap-1.5 text-slate-800">
                                            <span class="w-1.5 h-1.5 rounded-full {{ $it->item_type === 'handmade' ? 'bg-sky-500' : 'bg-amber-500' }}"></span>
                                            <span><strong>{{ $it->quantity }}x</strong> {{ $it->item_name }}</span>
                                            <span class="text-slate-400 text-[10px]">({{ $it->formatted_subtotal }})</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </td>
                            <td class="py-3.5 px-4 text-slate-600 whitespace-nowrap">
                                {{ \Carbon\Carbon::parse($ord->requested_date)->format('d/m/Y') }}
                                <span class="block text-[11px] text-slate-400">Jam {{ $ord->pickup_time }}</span>
                            </td>
                            <td class="py-3.5 px-4 text-right font-extrabold text-sm text-brand-navy whitespace-nowrap">
                                {{ $ord->formatted_total }}
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ $ord->status_badge_class }}">
                                    {{ $ord->status_label }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-10 text-center text-slate-400">
                                <i data-lucide="inbox" class="w-10 h-10 mx-auto text-slate-300 mb-2"></i>
                                Tidak ada transaksi pesanan yang dibuat pada tanggal {{ \Carbon\Carbon::parse($selectedDate)->translatedFormat('d F Y') }}.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Tabel 2: Rincian Penerimaan Kas / Pembayaran Masuk Harian --}}
    <div class="bg-white rounded-3xl border border-brand-border shadow-xs overflow-hidden">
        <div class="p-5 border-b border-brand-border/60 flex items-center justify-between">
            <div>
                <h3 class="font-heading font-bold text-base text-brand-navy flex items-center gap-2">
                    <i data-lucide="receipt" class="w-5 h-5 text-emerald-600"></i>
                    Penerimaan Pembayaran Kas / Bank ({{ \Carbon\Carbon::parse($selectedDate)->translatedFormat('d F Y') }})
                </h3>
                <p class="text-xs text-brand-secondary mt-0.5">Daftar uang kas atau transfer bank yang diterima dan terverifikasi lunas.</p>
            </div>
            <span class="px-3 py-1 bg-emerald-50 text-emerald-700 font-bold rounded-full text-xs">
                Total: Rp {{ number_format($totalDailyRevenue, 0, ',', '.') }}
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-brand-border text-slate-600 font-bold uppercase tracking-wider">
                        <th class="py-3 px-4">No. Kwitansi</th>
                        <th class="py-3 px-4">Pesanan Terkait</th>
                        <th class="py-3 px-4">Pelanggan</th>
                        <th class="py-3 px-4">Metode Bayar</th>
                        <th class="py-3 px-4">Referensi / Catatan</th>
                        <th class="py-3 px-4 text-right">Nominal Diterima</th>
                        <th class="py-3 px-4 text-center print:hidden">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-brand-border">
                    @forelse($payments as $pay)
                        <tr class="hover:bg-brand-bg/40 transition-colors">
                            <td class="py-3.5 px-4 font-mono font-bold text-brand-navy">
                                {{ $pay->payment_number }}
                            </td>
                            <td class="py-3.5 px-4">
                                <a href="{{ route('admin.orders.show', $pay->order_id) }}" class="font-mono font-bold text-brand-ocean hover:underline">
                                    #{{ $pay->order->order_number ?? '-' }}
                                </a>
                            </td>
                            <td class="py-3.5 px-4 font-medium text-slate-800">
                                {{ $pay->order->customer_name ?? '-' }}
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold uppercase {{ $pay->payment_method === 'transfer' ? 'bg-blue-50 text-blue-700 border border-blue-200' : 'bg-emerald-50 text-emerald-700 border border-emerald-200' }}">
                                    {{ $pay->payment_method }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-slate-600">
                                {{ $pay->reference_number ?? ($pay->notes ?: '-') }}
                            </td>
                            <td class="py-3.5 px-4 text-right font-extrabold text-sm text-emerald-700 whitespace-nowrap">
                                Rp {{ number_format($pay->amount, 0, ',', '.') }}
                            </td>
                            <td class="py-3.5 px-4 text-center print:hidden">
                                <form action="{{ route('admin.payments.destroy', $pay->id) }}" method="POST"
                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus data pembayaran ini?');" class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 rounded-lg text-rose-500 hover:bg-rose-50 hover:text-rose-700 transition-colors" title="Hapus Pembayaran">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-slate-400">
                                Belum ada penerimaan pembayaran kas/bank yang tercatat pada tanggal {{ \Carbon\Carbon::parse($selectedDate)->translatedFormat('d F Y') }}.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
