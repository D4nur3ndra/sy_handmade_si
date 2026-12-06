@extends('layouts.admin')

@section('title', 'Input Jurnal Manual - SY Handmade')
@section('page-title', 'Input Jurnal Umum Manual')

@section('content')
<div class="max-w-4xl mx-auto space-y-6" x-data="journalForm()">
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.accounting.journal') }}" class="p-2 rounded-xl bg-white border border-brand-border text-brand-secondary hover:text-brand-navy transition-colors">
            <i data-lucide="arrow-left" class="w-5 h-5"></i>
        </a>
        <div>
            <h2 class="text-xl font-heading font-bold text-brand-navy">Input Jurnal Umum Manual</h2>
            <p class="text-xs text-brand-secondary">Catat penyesuaian kas, pembelian perlengkapan tunai, atau beban operasional.</p>
        </div>
    </div>

    @if(session('error'))
        <div class="p-4 bg-rose-50 border border-rose-200 rounded-xl text-rose-800 text-sm flex items-center gap-2">
            <i data-lucide="alert-circle" class="w-5 h-5 flex-shrink-0 text-rose-600"></i>
            {{ session('error') }}
        </div>
    @endif
    @if($errors->any())
        <div class="p-4 bg-rose-50 border border-rose-200 rounded-xl text-rose-800 text-sm">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.accounting.journal.store') }}" method="POST" class="space-y-6">
        @csrf

        {{-- Info Umum Jurnal --}}
        <div class="bg-white rounded-2xl border border-brand-border shadow-sm p-6 space-y-4">
            <h3 class="font-heading font-bold text-brand-navy text-sm uppercase tracking-wider">Informasi Transaksi</h3>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-brand-navy mb-1.5">Tanggal Jurnal *</label>
                    <input type="date" name="date" value="{{ old('date', date('Y-m-d')) }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-brand-border text-sm focus:ring-2 focus:ring-brand-cyan/20">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-brand-navy mb-1.5">Keterangan Transaksi / Memo *</label>
                    <input type="text" name="description" value="{{ old('description') }}" placeholder="Contoh: Pembelian benang katun & wol untuk stok rajutan" required class="w-full px-3.5 py-2.5 rounded-xl border border-brand-border text-sm focus:ring-2 focus:ring-brand-cyan/20">
                </div>
            </div>
        </div>

        {{-- Baris Mutasi Debit / Kredit (Dynamic Alpine.js) --}}
        <div class="bg-white rounded-2xl border border-brand-border shadow-sm p-6 space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="font-heading font-bold text-brand-navy text-sm uppercase tracking-wider">Rincian Posisi Akun</h3>
                    <p class="text-xs text-brand-secondary">Minimal 2 baris (satu debit, satu kredit). Total debit harus sama dengan total kredit.</p>
                </div>
                <button type="button" @click="addLine()" class="px-3.5 py-1.5 bg-brand-cyan/10 hover:bg-brand-cyan/20 text-brand-ocean rounded-xl text-xs font-semibold transition-colors flex items-center gap-1.5">
                    <i data-lucide="plus" class="w-4 h-4"></i> Tambah Baris
                </button>
            </div>

            <div class="space-y-3">
                <template x-for="(line, index) in lines" :key="index">
                    <div class="p-4 rounded-xl border border-brand-border/80 bg-brand-bg/30 grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
                        <div class="sm:col-span-5">
                            <label class="block text-[11px] font-semibold text-brand-secondary mb-1">Pilih Akun *</label>
                            <select :name="'lines[' + index + '][account_id]'" x-model="line.account_id" required class="w-full px-3 py-2 rounded-lg border border-brand-border text-xs focus:ring-2 focus:ring-brand-cyan/20">
                                <option value="">-- Pilih Akun COA --</option>
                                @foreach($accounts as $acc)
                                    <option value="{{ $acc->id }}">{{ $acc->code }} - {{ $acc->name }} ({{ strtoupper($acc->type) }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-[11px] font-semibold text-brand-secondary mb-1">Posisi *</label>
                            <select :name="'lines[' + index + '][type]'" x-model="line.type" class="w-full px-3 py-2 rounded-lg border border-brand-border text-xs font-semibold">
                                <option value="debit">DEBIT</option>
                                <option value="credit">KREDIT</option>
                            </select>
                        </div>

                        <div class="sm:col-span-3">
                            <label class="block text-[11px] font-semibold text-brand-secondary mb-1">Nominal (Rp) *</label>
                            <input type="number" :name="'lines[' + index + '][amount]'" x-model.number="line.amount" min="1" step="100" placeholder="0" required class="w-full px-3 py-2 rounded-lg border border-brand-border text-xs font-semibold">
                        </div>

                        <div class="sm:col-span-2 flex items-end gap-1">
                            <div class="flex-1">
                                <label class="block text-[11px] font-semibold text-brand-secondary mb-1">Catatan</label>
                                <input type="text" :name="'lines[' + index + '][notes]'" x-model="line.notes" placeholder="Opsional" class="w-full px-2.5 py-2 rounded-lg border border-brand-border text-xs">
                            </div>
                            <button type="button" @click="removeLine(index)" class="p-2 text-rose-600 hover:bg-rose-50 rounded-lg transition-colors" title="Hapus Baris" x-show="lines.length > 2">
                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                            </button>
                        </div>
                    </div>
                </template>
            </div>

            {{-- Summary & Realtime Balance Check --}}
            <div class="p-4 rounded-xl border" :class="isBalanced ? 'bg-emerald-50 border-emerald-200' : 'bg-rose-50 border-rose-200'">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div class="flex items-center gap-6 text-sm">
                        <div>
                            <span class="text-xs text-brand-secondary block">Total Debit:</span>
                            <span class="font-bold text-brand-navy" x-text="formatRupiah(totalDebit)"></span>
                        </div>
                        <div>
                            <span class="text-xs text-brand-secondary block">Total Kredit:</span>
                            <span class="font-bold text-brand-navy" x-text="formatRupiah(totalCredit)"></span>
                        </div>
                        <div>
                            <span class="text-xs text-brand-secondary block">Selisih:</span>
                            <span class="font-bold" :class="difference === 0 ? 'text-emerald-700' : 'text-rose-700'" x-text="formatRupiah(difference)"></span>
                        </div>
                    </div>

                    <div>
                        <template x-if="isBalanced">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-emerald-600 text-white text-xs font-bold shadow-sm">
                                <i data-lucide="check" class="w-4 h-4"></i> SEIMBANG (BALANCE)
                            </span>
                        </template>
                        <template x-if="!isBalanced">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-rose-600 text-white text-xs font-bold shadow-sm">
                                <i data-lucide="alert-triangle" class="w-4 h-4"></i> BELUM BALANCE
                            </span>
                        </template>
                    </div>
                </div>
            </div>

            <div class="pt-4 flex items-center justify-end gap-3 border-t border-brand-border">
                <a href="{{ route('admin.accounting.journal') }}" class="px-4 py-2.5 rounded-xl border border-brand-border text-slate-700 text-sm font-semibold hover:bg-slate-50 transition-colors">
                    Batal
                </a>
                <button type="submit" :disabled="!isBalanced" class="px-5 py-2.5 rounded-xl text-white text-sm font-semibold shadow-sm transition-colors flex items-center gap-2" :class="isBalanced ? 'bg-brand-navy hover:bg-brand-ocean cursor-pointer' : 'bg-slate-400 cursor-not-allowed'">
                    <i data-lucide="save" class="w-4 h-4"></i> Simpan Jurnal Umum
                </button>
            </div>
        </div>
    </form>
</div>

<script>
function journalForm() {
    return {
        lines: [
            { account_id: '', type: 'debit', amount: 0, notes: '' },
            { account_id: '', type: 'credit', amount: 0, notes: '' }
        ],
        addLine() {
            this.lines.push({ account_id: '', type: 'debit', amount: 0, notes: '' });
            this.$nextTick(() => { if (window.lucide) window.lucide.createIcons(); });
        },
        removeLine(index) {
            if (this.lines.length > 2) {
                this.lines.splice(index, 1);
            }
        },
        get totalDebit() {
            return this.lines.filter(l => l.type === 'debit').reduce((sum, l) => sum + (Number(l.amount) || 0), 0);
        },
        get totalCredit() {
            return this.lines.filter(l => l.type === 'credit').reduce((sum, l) => sum + (Number(l.amount) || 0), 0);
        },
        get difference() {
            return Math.abs(this.totalDebit - this.totalCredit);
        },
        get isBalanced() {
            return this.totalDebit > 0 && this.totalDebit === this.totalCredit;
        },
        formatRupiah(val) {
            return 'Rp ' + Number(val).toLocaleString('id-ID');
        }
    }
}
</script>
@endsection

