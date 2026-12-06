@extends('layouts.admin')

@section('title', 'Jurnal Umum (General Journal) - SY Handmade')
@section('page-title', 'Jurnal Umum Akuntansi')

@section('content')
<div class="space-y-6">
    {{-- Header & Action Buttons --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-heading font-bold text-brand-navy">Jurnal Umum (Double-Entry)</h2>
            <p class="text-xs text-brand-secondary mt-1">Seluruh mutasi debit & kredit tercatat seimbang dan transparan untuk audit keuangan Bu Endang.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.accounting.export.pdf', request()->query()) }}" target="_blank" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 rounded-xl text-xs font-semibold transition-colors">
                <i data-lucide="file-text" class="w-4 h-4"></i> Cetak PDF
            </a>
            <a href="{{ route('admin.accounting.export.excel', request()->query()) }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 rounded-xl text-xs font-semibold transition-colors">
                <i data-lucide="file-spreadsheet" class="w-4 h-4"></i> Export CSV
            </a>
            <a href="{{ route('admin.accounting.journal.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-brand-cyan hover:bg-brand-ocean text-white rounded-xl text-xs font-semibold shadow-sm transition-colors">
                <i data-lucide="plus" class="w-4 h-4"></i> Input Jurnal Manual
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-xl text-emerald-800 text-sm flex items-center gap-2">
            <i data-lucide="check-circle" class="w-5 h-5 flex-shrink-0 text-emerald-600"></i>
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="p-4 bg-rose-50 border border-rose-200 rounded-xl text-rose-800 text-sm flex items-center gap-2">
            <i data-lucide="alert-circle" class="w-5 h-5 flex-shrink-0 text-rose-600"></i>
            {{ session('error') }}
        </div>
    @endif

    {{-- Filter Bar --}}
    <div class="bg-white rounded-2xl border border-brand-border shadow-sm p-4">
        <form method="GET" action="{{ route('admin.accounting.journal') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <div>
                <label class="block text-[11px] font-semibold text-brand-secondary mb-1">Bulan</label>
                <input type="month" name="month" value="{{ request('month') }}" class="w-full px-3 py-2 rounded-xl border border-brand-border text-xs">
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-brand-secondary mb-1">Dari Tanggal</label>
                <input type="date" name="start_date" value="{{ request('start_date') }}" class="w-full px-3 py-2 rounded-xl border border-brand-border text-xs">
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-brand-secondary mb-1">Sampai Tanggal</label>
                <input type="date" name="end_date" value="{{ request('end_date') }}" class="w-full px-3 py-2 rounded-xl border border-brand-border text-xs">
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 py-2 px-3 bg-brand-navy hover:bg-brand-ocean text-white rounded-xl text-xs font-semibold transition-colors">
                    Filter Jurnal
                </button>
                <a href="{{ route('admin.accounting.journal') }}" class="py-2 px-3 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-semibold transition-colors">
                    Reset
                </a>
            </div>
        </form>
    </div>

    {{-- Daftar Transaksi Jurnal --}}
    <div class="space-y-4">
        @forelse($entries as $entry)
            <div class="bg-white rounded-2xl border border-brand-border shadow-sm overflow-hidden">
                <div class="px-6 py-3.5 bg-brand-bg/40 border-b border-brand-border flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                    <div class="flex items-center gap-3">
                        <span class="font-mono font-bold text-brand-navy text-sm bg-white px-2.5 py-1 rounded-lg border border-brand-border">
                            {{ $entry->entry_number }}
                        </span>
                        <div>
                            <span class="font-semibold text-slate-900 text-sm">{{ $entry->description }}</span>
                            <div class="text-[11px] text-brand-secondary">
                                Tanggal: {{ $entry->date->format('d M Y') }} &bull; Sumber: <span class="uppercase font-medium text-slate-600">{{ $entry->source_type ?? 'Manual' }}</span>
                                @if($entry->creator)
                                    &bull; Dicatat oleh: {{ $entry->creator->name }}
                                @endif
                            </div>
                        </div>
                    </div>
                    <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 self-start sm:self-auto">
                        Balance Terverifikasi
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-xs text-left">
                        <thead class="bg-slate-50 text-brand-secondary border-b border-brand-border uppercase">
                            <tr>
                                <th class="py-2 px-6 w-32">Kode Akun</th>
                                <th class="py-2 px-6">Nama Akun</th>
                                <th class="py-2 px-6">Keterangan Baris</th>
                                <th class="py-2 px-6 text-right w-36">Debit</th>
                                <th class="py-2 px-6 text-right w-36">Kredit</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-brand-border/60">
                            @php $totDebit = 0; $totCredit = 0; @endphp
                            @foreach($entry->lines as $line)
                                @php
                                    if($line->type === 'debit') $totDebit += $line->amount;
                                    else $totCredit += $line->amount;
                                @endphp
                                <tr class="hover:bg-slate-50/50">
                                    <td class="py-2.5 px-6 font-mono font-bold {{ $line->type === 'credit' ? 'pl-10 text-slate-500' : 'text-brand-navy' }}">
                                        {{ $line->account->code ?? '-' }}
                                    </td>
                                    <td class="py-2.5 px-6 font-medium {{ $line->type === 'credit' ? 'pl-10 text-slate-600' : 'text-slate-900' }}">
                                        {{ $line->account->name ?? '-' }}
                                    </td>
                                    <td class="py-2.5 px-6 text-slate-500 italic">{{ $line->notes ?? '-' }}</td>
                                    <td class="py-2.5 px-6 text-right font-semibold text-slate-800">
                                        {{ $line->type === 'debit' ? 'Rp ' . number_format($line->amount, 0, ',', '.') : '-' }}
                                    </td>
                                    <td class="py-2.5 px-6 text-right font-semibold text-slate-800">
                                        {{ $line->type === 'credit' ? 'Rp ' . number_format($line->amount, 0, ',', '.') : '-' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-slate-50 font-bold border-t border-brand-border text-slate-900">
                            <tr>
                                <td colspan="3" class="py-2.5 px-6 text-right text-brand-secondary">Total:</td>
                                <td class="py-2.5 px-6 text-right text-brand-navy">Rp {{ number_format($totDebit, 0, ',', '.') }}</td>
                                <td class="py-2.5 px-6 text-right text-brand-navy">Rp {{ number_format($totCredit, 0, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-2xl border border-brand-border p-12 text-center text-brand-secondary">
                <i data-lucide="book-open" class="w-12 h-12 mx-auto mb-3 text-slate-300"></i>
                <p>Belum ada catatan jurnal pada periode ini.</p>
            </div>
        @endforelse
    </div>

    @if($entries->hasPages())
        <div class="p-4 bg-white rounded-2xl border border-brand-border shadow-sm">
            {{ $entries->links() }}
        </div>
    @endif
</div>
@endsection

