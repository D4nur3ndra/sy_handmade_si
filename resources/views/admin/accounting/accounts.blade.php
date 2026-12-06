@extends('layouts.admin')

@section('title', 'Bagan Akun (Chart of Accounts) - SY Handmade')
@section('page-title', 'Bagan Akun (Chart of Accounts)')

@section('content')
<div class="space-y-6" x-data="{ createModal: false }">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-heading font-bold text-brand-navy">Bagan Akun (COA)</h2>
            <p class="text-xs text-brand-secondary mt-1">Daftar klasifikasi akun untuk pembukuan double-entry akuntansi bisnis SY Handmade.</p>
        </div>
        <button @click="createModal = true" class="inline-flex items-center gap-2 px-4 py-2.5 bg-brand-cyan hover:bg-brand-ocean text-white rounded-xl text-sm font-semibold shadow-sm transition-colors">
            <i data-lucide="plus" class="w-4 h-4"></i> Tambah Akun Baru
        </button>
    </div>

    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-xl text-emerald-800 text-sm flex items-center gap-2">
            <i data-lucide="check-circle" class="w-5 h-5 flex-shrink-0 text-emerald-600"></i>
            {{ session('success') }}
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

    {{-- Tabs or Groupings of Accounts --}}
    @php
        $typeHeaders = [
            'asset' => ['name' => '1. ASET / AKTIVA', 'desc' => 'Kas, Bank, Piutang Usaha, Perlengkapan Rajut, Peralatan Catering', 'badge' => 'bg-blue-100 text-blue-800'],
            'liability' => ['name' => '2. KEWAJIBAN / LIABILITAS', 'desc' => 'Utang Usaha, Uang Muka Pesanan Pelanggan', 'badge' => 'bg-amber-100 text-amber-800'],
            'equity' => ['name' => '3. MODAL / EKUITAS', 'desc' => 'Modal Awal Bu Endang, Laba Ditahan', 'badge' => 'bg-purple-100 text-purple-800'],
            'revenue' => ['name' => '4. PENDAPATAN', 'desc' => 'Pendapatan Kerajinan Handmade, Pendapatan Snack Catering', 'badge' => 'bg-emerald-100 text-emerald-800'],
            'expense' => ['name' => '5. BEBAN / BIAYA OPERASIONAL', 'desc' => 'Beban Bahan Baku Benang, Beban Bahan Kue/Snack, Upah Pekerja, Beban Operasional Toko', 'badge' => 'bg-rose-100 text-rose-800'],
        ];
    @endphp

    <div class="space-y-6">
        @foreach(['asset', 'liability', 'equity', 'revenue', 'expense'] as $typeKey)
            @if(isset($accounts[$typeKey]))
                <div class="bg-white rounded-2xl border border-brand-border shadow-sm overflow-hidden">
                    <div class="px-6 py-4 bg-brand-bg/40 border-b border-brand-border flex items-center justify-between">
                        <div>
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider {{ $typeHeaders[$typeKey]['badge'] ?? 'bg-slate-100' }}">
                                {{ $typeHeaders[$typeKey]['name'] }}
                            </span>
                            <p class="text-xs text-brand-secondary mt-1">{{ $typeHeaders[$typeKey]['desc'] }}</p>
                        </div>
                        <span class="text-xs text-slate-500 font-medium">{{ count($accounts[$typeKey]) }} Akun</span>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left">
                            <thead class="bg-slate-50 text-xs uppercase text-brand-secondary">
                                <tr>
                                    <th class="py-2.5 px-6 w-32">Kode Akun</th>
                                    <th class="py-2.5 px-6">Nama Akun</th>
                                    <th class="py-2.5 px-6">Deskripsi</th>
                                    <th class="py-2.5 px-6 text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-brand-border">
                                @foreach($accounts[$typeKey] as $acc)
                                    <tr class="hover:bg-brand-bg/20">
                                        <td class="py-3 px-6 font-mono font-bold text-brand-navy">{{ $acc->code }}</td>
                                        <td class="py-3 px-6 font-semibold text-slate-800">{{ $acc->name }}</td>
                                        <td class="py-3 px-6 text-xs text-slate-500">{{ $acc->description ?? '-' }}</td>
                                        <td class="py-3 px-6 text-center">
                                            @if($acc->is_active)
                                                <span class="text-xs font-semibold text-emerald-700 bg-emerald-50 px-2.5 py-0.5 rounded-full border border-emerald-200">Aktif</span>
                                            @else
                                                <span class="text-xs font-semibold text-slate-500 bg-slate-100 px-2.5 py-0.5 rounded-full">Nonaktif</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        @endforeach
    </div>

    {{-- Modal Tambah Akun --}}
    <div x-show="createModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm">
        <div @click.away="createModal = false" class="bg-white rounded-2xl max-w-md w-full p-6 space-y-4 shadow-xl">
            <div class="flex items-center justify-between border-b border-brand-border pb-3">
                <h3 class="font-heading font-bold text-brand-navy">Tambah Akun COA Baru</h3>
                <button @click="createModal = false" class="text-slate-400 hover:text-slate-600">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <form action="{{ route('admin.accounting.accounts.store') }}" method="POST" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-brand-navy mb-1">Klasifikasi / Tipe Akun *</label>
                    <select name="type" required class="w-full px-3 py-2 rounded-xl border border-brand-border text-xs focus:ring-2 focus:ring-brand-cyan/20">
                        <option value="asset">1 - Aset / Aktiva</option>
                        <option value="liability">2 - Kewajiban / Liabilitas</option>
                        <option value="equity">3 - Modal / Ekuitas</option>
                        <option value="revenue">4 - Pendapatan</option>
                        <option value="expense">5 - Beban / Pengeluaran</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-brand-navy mb-1">Kode Akun *</label>
                    <input type="text" name="code" placeholder="Contoh: 1005 atau 5006" required class="w-full px-3 py-2 rounded-xl border border-brand-border text-xs font-mono font-semibold">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-brand-navy mb-1">Nama Akun *</label>
                    <input type="text" name="name" placeholder="Contoh: Kas Kecil / Beban Listrik Toko" required class="w-full px-3 py-2 rounded-xl border border-brand-border text-xs">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-brand-navy mb-1">Deskripsi Tambahan</label>
                    <textarea name="description" rows="2" placeholder="Keterangan fungsi akun..." class="w-full px-3 py-2 rounded-xl border border-brand-border text-xs"></textarea>
                </div>

                <div class="flex justify-end gap-2 pt-2 border-t border-brand-border">
                    <button type="button" @click="createModal = false" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-semibold">
                        Batal
                    </button>
                    <button type="submit" class="px-4 py-2 bg-brand-cyan hover:bg-brand-ocean text-white rounded-xl text-xs font-semibold flex items-center gap-1.5 shadow-sm">
                        <i data-lucide="check" class="w-4 h-4"></i> Simpan Akun
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

