@extends('layouts.admin')

@section('title', 'Laporan Keuangan & Laba Rugi - SY Handmade')
@section('page-title', 'Laporan Laba Rugi')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-heading font-bold text-brand-navy">Laporan Keuangan (Laba Rugi)</h2>
            <p class="text-xs text-brand-secondary mt-1">Perhitungan pendapatan bersih usaha kerajinan handmade dan snack catering Bu Endang.</p>
        </div>
        <div class="flex items-center gap-2">
            <button onclick="window.print()" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-semibold transition-colors">
                <i data-lucide="printer" class="w-4 h-4"></i> Cetak Halaman
            </button>
        </div>
    </div>

    {{-- Filter Rentang Waktu --}}
    <div class="bg-white rounded-2xl border border-brand-border shadow-sm p-5">
        <form method="GET" action="{{ route('admin.accounting.reports') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-end">
            <div>
                <label class="block text-xs font-semibold text-brand-navy mb-1.5">Dari Tanggal</label>
                <input type="date" name="start_date" value="{{ $startDate }}" class="w-full px-3.5 py-2.5 rounded-xl border border-brand-border text-xs">
            </div>
            <div>
                <label class="block text-xs font-semibold text-brand-navy mb-1.5">Sampai Tanggal</label>
                <input type="date" name="end_date" value="{{ $endDate }}" class="w-full px-3.5 py-2.5 rounded-xl border border-brand-border text-xs">
            </div>
            <div>
                <button type="submit" class="w-full py-2.5 px-4 bg-brand-navy hover:bg-brand-ocean text-white rounded-xl text-xs font-semibold shadow-sm transition-colors flex items-center justify-center gap-2">
                    <i data-lucide="filter" class="w-4 h-4"></i> Tampilkan Laporan
                </button>
            </div>
        </form>
    </div>

    {{-- Kartu Ringkasan Atas --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl border border-brand-border shadow-sm p-6">
            <span class="text-xs font-bold text-emerald-700 uppercase tracking-wider block">Total Pendapatan Usaha</span>
            <div class="text-2xl font-extrabold text-brand-navy mt-1">
                Rp {{ number_format($pnl['total_revenue'], 0, ',', '.') }}
            </div>
            <p class="text-[11px] text-brand-secondary mt-1">Periode: {{ date('d M Y', strtotime($startDate)) }} s/d {{ date('d M Y', strtotime($endDate)) }}</p>
        </div>

        <div class="bg-white rounded-2xl border border-brand-border shadow-sm p-6">
            <span class="text-xs font-bold text-rose-700 uppercase tracking-wider block">Total Beban Operasional</span>
            <div class="text-2xl font-extrabold text-brand-navy mt-1">
                Rp {{ number_format($pnl['total_expense'], 0, ',', '.') }}
            </div>
            <p class="text-[11px] text-brand-secondary mt-1">Bahan baku, catering, & operasional</p>
        </div>

        <div class="rounded-2xl border shadow-sm p-6 {{ $pnl['net_profit'] >= 0 ? 'bg-gradient-to-br from-emerald-500 to-emerald-700 text-white border-emerald-600' : 'bg-gradient-to-br from-rose-500 to-rose-700 text-white border-rose-600' }}">
            <span class="text-xs font-bold uppercase tracking-wider block text-white/80">Laba Bersih (Net Profit)</span>
            <div class="text-2xl font-extrabold mt-1">
                Rp {{ number_format($pnl['net_profit'], 0, ',', '.') }}
            </div>
            <p class="text-[11px] text-white/80 mt-1">
                {{ $pnl['net_profit'] >= 0 ? 'Surplus / Untung Bersih' : 'Defisit / Rugi Bersih' }}
            </p>
        </div>
    </div>

    {{-- Detail Laporan Laba Rugi Format Standar --}}
    <div class="bg-white rounded-2xl border border-brand-border shadow-sm overflow-hidden p-6 space-y-6">
        <div class="text-center pb-4 border-b border-brand-border">
            <h3 class="font-heading font-bold text-lg text-brand-navy">SY HANDMADE & SNACK CATERING</h3>
            <h4 class="font-bold text-sm text-slate-700 mt-0.5">LAPORAN LABA RUGI (INCOME STATEMENT)</h4>
            <p class="text-xs text-brand-secondary mt-1">Periode: {{ date('d F Y', strtotime($startDate)) }} s/d {{ date('d F Y', strtotime($endDate)) }}</p>
        </div>

        {{-- Seksi 1: Pendapatan --}}
        <div>
            <h5 class="text-xs font-bold uppercase tracking-wider text-emerald-800 bg-emerald-50 px-3 py-2 rounded-lg mb-3">
                1. PENDAPATAN OPERASIONAL (REVENUES)
            </h5>
            <table class="w-full text-xs">
                <tbody class="divide-y divide-brand-border/60">
                    @foreach($pnl['revenues'] as $rev)
                        <tr>
                            <td class="py-2.5 px-3 font-mono text-slate-500 w-24">{{ $rev['account']->code }}</td>
                            <td class="py-2.5 px-3 font-medium text-slate-800">{{ $rev['account']->name }}</td>
                            <td class="py-2.5 px-3 text-right font-semibold text-slate-900 w-40">
                                Rp {{ number_format($rev['balance'], 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="border-t-2 border-brand-border font-bold text-brand-navy bg-slate-50">
                        <td colspan="2" class="py-3 px-3 uppercase">Total Pendapatan:</td>
                        <td class="py-3 px-3 text-right text-sm">Rp {{ number_format($pnl['total_revenue'], 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        {{-- Seksi 2: Beban Operasional --}}
        <div>
            <h5 class="text-xs font-bold uppercase tracking-wider text-rose-800 bg-rose-50 px-3 py-2 rounded-lg mb-3">
                2. BEBAN & PENGELUARAN (EXPENSES)
            </h5>
            <table class="w-full text-xs">
                <tbody class="divide-y divide-brand-border/60">
                    @foreach($pnl['expenses'] as $exp)
                        <tr>
                            <td class="py-2.5 px-3 font-mono text-slate-500 w-24">{{ $exp['account']->code }}</td>
                            <td class="py-2.5 px-3 font-medium text-slate-800">{{ $exp['account']->name }}</td>
                            <td class="py-2.5 px-3 text-right font-semibold text-slate-900 w-40">
                                Rp {{ number_format($exp['balance'], 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="border-t-2 border-brand-border font-bold text-brand-navy bg-slate-50">
                        <td colspan="2" class="py-3 px-3 uppercase">Total Beban Operasional:</td>
                        <td class="py-3 px-3 text-right text-sm">Rp {{ number_format($pnl['total_expense'], 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        {{-- Grand Total: Laba Bersih --}}
        <div class="p-4 rounded-xl border {{ $pnl['net_profit'] >= 0 ? 'bg-emerald-50 border-emerald-300' : 'bg-rose-50 border-rose-300' }} flex items-center justify-between text-base">
            <span class="font-heading font-bold {{ $pnl['net_profit'] >= 0 ? 'text-emerald-900' : 'text-rose-900' }}">
                LABA (RUGI) BERSIH TAHUN/PERIODE BERJALAN:
            </span>
            <span class="font-extrabold text-lg {{ $pnl['net_profit'] >= 0 ? 'text-emerald-800' : 'text-rose-800' }}">
                Rp {{ number_format($pnl['net_profit'], 0, ',', '.') }}
            </span>
        </div>
    </div>
</div>
@endsection

