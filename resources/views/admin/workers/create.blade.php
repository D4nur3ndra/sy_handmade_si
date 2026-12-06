@extends('layouts.admin')

@section('title', 'Tambah Pekerja Baru - SY Handmade')
@section('page-title', 'Tambah Pekerja Baru')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.workers.index') }}" class="p-2 rounded-xl bg-white border border-brand-border text-brand-secondary hover:text-brand-navy transition-colors">
            <i data-lucide="arrow-left" class="w-5 h-5"></i>
        </a>
        <div>
            <h2 class="text-xl font-heading font-bold text-brand-navy">Tambah Akun Pekerja</h2>
            <p class="text-xs text-brand-secondary">Buat akun untuk pengrajin atau staf produksi catering Bu Endang.</p>
        </div>
    </div>

    @if($errors->any())
        <div class="p-4 bg-rose-50 border border-rose-200 rounded-xl text-rose-800 text-sm">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-brand-border shadow-sm p-6">
        <form action="{{ route('admin.workers.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-brand-navy mb-1.5">Nama Lengkap Pekerja *</label>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: Dhanurendra Nareswara" required class="w-full px-3.5 py-2.5 rounded-xl border border-brand-border text-sm focus:ring-2 focus:ring-brand-cyan/20 focus:border-brand-cyan">
            </div>

            <div>
                <label class="block text-xs font-semibold text-brand-navy mb-1.5">Alamat Email *</label>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="pekerja@syhandmade.com" required class="w-full px-3.5 py-2.5 rounded-xl border border-brand-border text-sm focus:ring-2 focus:ring-brand-cyan/20 focus:border-brand-cyan">
                <span class="text-[11px] text-brand-secondary mt-1 block">Digunakan pekerja untuk login ke portal pekerja.</span>
            </div>

            <div>
                <label class="block text-xs font-semibold text-brand-navy mb-1.5">Nomor WhatsApp Aktif *</label>
                <input type="text" name="phone" value="{{ old('phone') }}" placeholder="085866824857" required class="w-full px-3.5 py-2.5 rounded-xl border border-brand-border text-sm focus:ring-2 focus:ring-brand-cyan/20 focus:border-brand-cyan">
                <span class="text-[11px] text-brand-secondary mt-1 block">Format: 08xx atau 628xx untuk koordinasi produksi.</span>
            </div>

            <div>
                <label class="block text-xs font-semibold text-brand-navy mb-1.5">Password Sementara *</label>
                <input type="password" name="password" required placeholder="Minimal 8 karakter huruf & angka" class="w-full px-3.5 py-2.5 rounded-xl border border-brand-border text-sm focus:ring-2 focus:ring-brand-cyan/20 focus:border-brand-cyan">
                <span class="text-[11px] text-brand-secondary mt-1 block">Pekerja dapat mengubah password mereka sendiri setelah login.</span>
            </div>

            <div class="pt-4 flex items-center justify-end gap-3 border-t border-brand-border">
                <a href="{{ route('admin.workers.index') }}" class="px-4 py-2.5 rounded-xl border border-brand-border text-slate-700 text-sm font-semibold hover:bg-slate-50 transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-brand-cyan hover:bg-brand-ocean text-white text-sm font-semibold shadow-sm transition-colors flex items-center gap-2">
                    <i data-lucide="check" class="w-4 h-4"></i> Simpan Akun Pekerja
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

