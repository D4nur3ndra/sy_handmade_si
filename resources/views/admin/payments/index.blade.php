@extends('layouts.admin')

@section('title', 'Manajemen Pembayaran - SY Handmade')
@section('page-title', 'Penerimaan Pembayaran')

@section('content')
<div class="space-y-6" x-data="{ createModal: false }">
    {{-- Header & Stats --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-heading font-bold text-brand-navy">Pencatatan Pembayaran Pesanan</h2>
            <p class="text-xs text-brand-secondary mt-1">Setiap pembayaran dicatat otomatis ke dalam Jurnal Umum Akuntansi (Kas/Bank vs Piutang/Pendapatan).</p>
        </div>
        <div class="flex items-center gap-3">
            <div class="px-4 py-2 bg-emerald-50 border border-emerald-200 rounded-xl">
                <span class="text-[10px] text-emerald-700 uppercase tracking-wider block font-semibold">Total Pembayaran Masuk</span>
                <span class="text-base font-bold text-emerald-800">Rp {{ number_format($totalPaid, 0, ',', '.') }}</span>
            </div>
            <button @click="createModal = true" class="inline-flex items-center gap-2 px-4 py-2.5 bg-brand-cyan hover:bg-brand-ocean text-white rounded-xl text-sm font-semibold shadow-sm transition-colors">
                <i data-lucide="plus" class="w-4 h-4"></i> Catat Pembayaran
            </button>
        </div>
    </div>

    {{-- Flash Messages --}}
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

    {{-- Filter & Search --}}
    <div class="bg-white rounded-2xl border border-brand-border shadow-sm p-4">
        <form method="GET" action="{{ route('admin.payments.index') }}" class="flex flex-col sm:flex-row gap-3">
            <div class="flex-1 relative">
                <i data-lucide="search" class="w-4 h-4 absolute left-3.5 top-3 text-brand-secondary"></i>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari no. pembayaran, referensi, no. pesanan, pelanggan..." class="w-full pl-10 pr-3.5 py-2 rounded-xl border border-brand-border text-xs focus:ring-2 focus:ring-brand-cyan/20">
            </div>
            <button type="submit" class="px-4 py-2 bg-brand-navy text-white text-xs font-semibold rounded-xl hover:bg-brand-ocean transition-colors">
                Filter
            </button>
        </form>
    </div>

    {{-- Tabel Pembayaran --}}
    <div class="bg-white rounded-2xl border border-brand-border shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-brand-bg/60 border-b border-brand-border text-xs uppercase tracking-wider text-brand-secondary font-semibold">
                    <tr>
                        <th class="py-3.5 px-4">No. Pembayaran</th>
                        <th class="py-3.5 px-4">Pesanan & Pelanggan</th>
                        <th class="py-3.5 px-4">Tanggal Bayar</th>
                        <th class="py-3.5 px-4">Metode</th>
                        <th class="py-3.5 px-4">Referensi / Bukti</th>
                        <th class="py-3.5 px-4 text-right">Nominal</th>
                        <th class="py-3.5 px-4 text-center">Jurnal</th>
                        <th class="py-3.5 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-brand-border">
                    @forelse($payments as $payment)
                        <tr class="hover:bg-brand-bg/30 transition-colors">
                            <td class="py-4 px-4 font-semibold text-brand-navy">
                                {{ $payment->payment_number }}
                                <div class="text-[10px] text-brand-secondary">Oleh: {{ $payment->receiver->name ?? 'Admin' }}</div>
                            </td>
                            <td class="py-4 px-4">
                                <a href="{{ route('admin.orders.show', $payment->order_id) }}" class="font-medium text-brand-cyan hover:underline">
                                    #{{ $payment->order->order_number ?? '-' }}
                                </a>
                                <div class="text-xs text-slate-800 font-medium">{{ $payment->order->customer_name ?? '-' }}</div>
                            </td>
                            <td class="py-4 px-4 text-xs text-slate-700">
                                {{ $payment->payment_date->format('d M Y') }}
                            </td>
                            <td class="py-4 px-4">
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold uppercase {{ $payment->payment_method === 'transfer' ? 'bg-blue-50 text-blue-700 border border-blue-200' : 'bg-emerald-50 text-emerald-700 border border-emerald-200' }}">
                                    {{ $payment->payment_method }}
                                </span>
                            </td>
                            <td class="py-4 px-4 text-xs text-slate-600">
                                <div>{{ $payment->reference_number ?? '-' }}</div>
                                @if($payment->notes)
                                    <div class="text-[10px] text-slate-400 italic">{{ Str::limit($payment->notes, 30) }}</div>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-right font-bold text-emerald-700 text-sm">
                                Rp {{ number_format($payment->amount, 0, ',', '.') }}
                            </td>
                            <td class="py-4 px-4 text-center">
                                @if($payment->journal_entry_id)
                                    <span class="inline-flex items-center gap-1 text-[11px] font-medium text-slate-600 bg-slate-100 px-2 py-0.5 rounded" title="Jurnal Otomatis Terhubung">
                                        <i data-lucide="check" class="w-3 h-3 text-emerald-600"></i> Jurnal #{{ $payment->journalEntry->entry_number ?? $payment->journal_entry_id }}
                                    </span>
                                @else
                                    <span class="text-xs text-slate-400">-</span>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-center">
                                <form action="{{ route('admin.payments.destroy', $payment->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data pembayaran {{ $payment->payment_number }} sebesar Rp {{ number_format($payment->amount, 0, ',', '.') }}? Jurnal akuntansi terkait juga akan dihapus.');" class="inline-block">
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
                            <td colspan="8" class="py-8 text-center text-brand-secondary">
                                Belum ada riwayat transaksi pembayaran.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($payments->hasPages())
            <div class="p-4 border-t border-brand-border">
                {{ $payments->links() }}
            </div>
        @endif
    </div>

    {{-- Modal Catat Pembayaran Baru --}}
    <div x-show="createModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm">
        <div @click.away="createModal = false" class="bg-white rounded-2xl max-w-lg w-full p-6 space-y-4 shadow-xl">
            <div class="flex items-center justify-between border-b border-brand-border pb-3">
                <div class="flex items-center gap-2 text-brand-navy">
                    <i data-lucide="receipt" class="w-5 h-5 text-brand-cyan"></i>
                    <h3 class="font-heading font-bold text-base">Catat Penerimaan Pembayaran</h3>
                </div>
                <button @click="createModal = false" class="text-slate-400 hover:text-slate-600">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <form action="{{ route('admin.payments.store') }}" method="POST" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-brand-navy mb-1">Pilih Pesanan *</label>
                    <select name="order_id" required class="w-full px-3 py-2 rounded-xl border border-brand-border text-xs focus:ring-2 focus:ring-brand-cyan/20">
                        <option value="">-- Pilih Pesanan yang Belum Lunas --</option>
                        @foreach($ordersPendingPayment as $ord)
                            <option value="{{ $ord->id }}">
                                #{{ $ord->order_number }} - {{ $ord->customer_name }} (Total: Rp {{ number_format($ord->final_total ?? $ord->estimated_total, 0, ',', '.') }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-brand-navy mb-1">Jumlah Diterima (Rp) *</label>
                        <input type="number" name="amount" min="1" step="500" required placeholder="Contoh: 150000" class="w-full px-3 py-2 rounded-xl border border-brand-border text-xs font-semibold">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-brand-navy mb-1">Tanggal Pembayaran *</label>
                        <input type="date" name="payment_date" value="{{ date('Y-m-d') }}" required class="w-full px-3 py-2 rounded-xl border border-brand-border text-xs">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-brand-navy mb-1">Metode Pembayaran *</label>
                        <select name="payment_method" required class="w-full px-3 py-2 rounded-xl border border-brand-border text-xs">
                            <option value="transfer">Transfer Bank (BCA / Mandiri / BRI / BNI)</option>
                            <option value="cash">Tunai / Cash saat Ambil</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-brand-navy mb-1">No. Referensi / Mutasi</label>
                        <input type="text" name="reference_number" placeholder="Contoh: TRF-20261111-098" class="w-full px-3 py-2 rounded-xl border border-brand-border text-xs">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-brand-navy mb-1">Catatan Tambahan (opsional)</label>
                    <textarea name="notes" rows="2" placeholder="Catatan DP / pelunasan / nama pengirim..." class="w-full px-3 py-2 rounded-xl border border-brand-border text-xs"></textarea>
                </div>

                <div class="p-3 bg-amber-50 rounded-xl border border-amber-200 text-[11px] text-amber-800 flex items-start gap-2">
                    <i data-lucide="info" class="w-4 h-4 flex-shrink-0 mt-0.5 text-amber-600"></i>
                    <span>Sistem akuntansi akan secara otomatis mendebit rekening Kas/Bank dan mengkredit rekening Pendapatan/Piutang.</span>
                </div>

                <div class="flex justify-end gap-2 pt-2 border-t border-brand-border">
                    <button type="button" @click="createModal = false" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-semibold">
                        Batal
                    </button>
                    <button type="submit" class="px-4 py-2 bg-brand-cyan hover:bg-brand-ocean text-white rounded-xl text-xs font-semibold flex items-center gap-1.5 shadow-sm">
                        <i data-lucide="check" class="w-4 h-4"></i> Simpan Pembayaran
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

