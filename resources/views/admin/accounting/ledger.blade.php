@extends('layouts.admin')

@section('title', 'Buku Besar (General Ledger) - SY Handmade')
@section('page-title', 'Buku Besar Akun')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-heading font-bold text-brand-navy">Buku Besar (General Ledger)</h2>
            <p class="text-xs text-brand-secondary mt-1">Rincian mutasi debit, kredit, dan saldo akhir setiap akun akuntansi.</p>
        </div>
    </div>

    {{-- Filter Akun & Rentang Tanggal --}}
    <div class="bg-white rounded-2xl border border-brand-border shadow-sm p-5">
        <form method="GET" action="{{ route('admin.accounting.ledger') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-4 items-end">
            <div>
                <label class="block text-xs font-semibold text-brand-navy mb-1.5">Pilih Akun *</label>
                <select name="account_id" class="w-full px-3.5 py-2.5 rounded-xl border border-brand-border text-xs font-semibold focus:ring-2 focus:ring-brand-cyan/20">
                    @foreach($accounts as $acc)
                        <option value="{{ $acc->id }}" {{ $selectedAccount && $selectedAccount->id === $acc->id ? 'selected' : '' }}>
                            {{ $acc->code }} - {{ $acc->name }} ({{ strtoupper($acc->type) }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-brand-secondary mb-1.5">Dari Tanggal</label>
                <input type="date" name="start_date" value="{{ $startDate }}" class="w-full px-3.5 py-2.5 rounded-xl border border-brand-border text-xs">
            </div>
            <div>
                <label class="block text-xs font-semibold text-brand-secondary mb-1.5">Sampai Tanggal</label>
                <input type="date" name="end_date" value="{{ $endDate }}" class="w-full px-3.5 py-2.5 rounded-xl border border-brand-border text-xs">
            </div>
            <div>
                <button type="submit" class="w-full py-2.5 px-4 bg-brand-navy hover:bg-brand-ocean text-white rounded-xl text-xs font-semibold shadow-sm transition-colors flex items-center justify-center gap-2">
                    <i data-lucide="search" class="w-4 h-4"></i> Buka Buku Besar
                </button>
            </div>
        </form>
    </div>

    @if($selectedAccount && $ledgerData)
        <div class="bg-white rounded-2xl border border-brand-border shadow-sm overflow-hidden">
            {{-- Account Summary Header --}}
            <div class="p-6 bg-brand-bg/40 border-b border-brand-border flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="font-mono text-lg font-bold text-brand-navy">{{ $selectedAccount->code }}</span>
                        <span class="text-lg font-heading font-bold text-slate-900">- {{ $selectedAccount->name }}</span>
                    </div>
                    <p class="text-xs text-brand-secondary mt-0.5">Klasifikasi: <span class="uppercase font-semibold text-slate-700">{{ $selectedAccount->type }}</span> &bull; {{ $selectedAccount->description ?? 'Tidak ada keterangan' }}</p>
                </div>
                <div class="bg-white px-5 py-3 rounded-xl border border-brand-border shadow-sm">
                    <span class="text-[10px] text-brand-secondary uppercase tracking-wider block font-semibold">Saldo Akhir Akun</span>
                    <span class="text-lg font-bold text-brand-navy">Rp {{ number_format($ledgerData['final_balance'], 0, ',', '.') }}</span>
                </div>
            </div>

            {{-- Table Ledger Entries --}}
            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left">
                    <thead class="bg-slate-50 text-brand-secondary uppercase border-b border-brand-border font-semibold">
                        <tr>
                            <th class="py-3 px-4">Tanggal</th>
                            <th class="py-3 px-4">No. Jurnal</th>
                            <th class="py-3 px-4">Keterangan / Memo</th>
                            <th class="py-3 px-4 text-right">Debit</th>
                            <th class="py-3 px-4 text-right">Kredit</th>
                            <th class="py-3 px-4 text-right">Saldo Berjalan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-brand-border/60">
                        @forelse($ledgerData['entries'] as $ent)
                            <tr class="hover:bg-slate-50/50">
                                <td class="py-3 px-4 text-slate-700">{{ date('d M Y', strtotime($ent['date'])) }}</td>
                                <td class="py-3 px-4 font-mono font-bold text-brand-navy">{{ $ent['entry_number'] }}</td>
                                <td class="py-3 px-4 text-slate-800 font-medium">{{ $ent['description'] }}</td>
                                <td class="py-3 px-4 text-right font-semibold text-slate-800">
                                    {{ $ent['debit'] > 0 ? 'Rp ' . number_format($ent['debit'], 0, ',', '.') : '-' }}
                                </td>
                                <td class="py-3 px-4 text-right font-semibold text-slate-800">
                                    {{ $ent['credit'] > 0 ? 'Rp ' . number_format($ent['credit'], 0, ',', '.') : '-' }}
                                </td>
                                <td class="py-3 px-4 text-right font-bold text-brand-navy">
                                    Rp {{ number_format($ent['balance'], 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 text-center text-brand-secondary italic">
                                    Tidak ada transaksi mutasi untuk akun ini pada rentang waktu yang dipilih.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
@endsection

