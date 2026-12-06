@extends('layouts.admin')

@section('title', 'Pengaturan Bisnis - SY Handmade')
@section('page-title', 'Pengaturan Usaha SY Handmade')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div>
        <h2 class="text-xl font-heading font-bold text-brand-navy">Pengaturan Informasi Bisnis</h2>
        <p class="text-xs text-brand-secondary mt-1">Kelola data profil toko, nomor kontak WhatsApp, rekening bank pembayaran, dan panduan pengambilan.</p>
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

    <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-6">
        @csrf

        {{-- Profil Bisnis & Kontak --}}
        <div class="bg-white rounded-2xl border border-brand-border shadow-sm p-6 space-y-4">
            <h3 class="font-heading font-bold text-brand-navy text-sm uppercase tracking-wider flex items-center gap-2">
                <i data-lucide="store" class="w-4 h-4 text-brand-cyan"></i>
                Identitas Usaha & Kontak
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-brand-navy mb-1.5">Nama Usaha *</label>
                    <input type="text" name="business_name" value="{{ old('business_name', $settings['business_name'] ?? 'SY Handmade & Snack Catering') }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-brand-border text-sm focus:ring-2 focus:ring-brand-cyan/20">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-brand-navy mb-1.5">Nama Pemilik Usaha *</label>
                    <input type="text" name="business_owner" value="{{ old('business_owner', $settings['business_owner'] ?? 'Bu Endang') }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-brand-border text-sm focus:ring-2 focus:ring-brand-cyan/20">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-brand-navy mb-1.5">Nomor WhatsApp Usaha (Konfirmasi Pesanan) *</label>
                    <input type="text" name="business_phone" value="{{ old('business_phone', $settings['business_phone'] ?? '085866824857') }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-brand-border text-sm focus:ring-2 focus:ring-brand-cyan/20">
                    <span class="text-[11px] text-brand-secondary mt-1 block">Nomor WhatsApp tujuan redirect otomatis saat checkout pelanggan.</span>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-brand-navy mb-1.5">Email Bisnis *</label>
                    <input type="email" name="business_email" value="{{ old('business_email', $settings['business_email'] ?? 'halo@syhandmade.com') }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-brand-border text-sm focus:ring-2 focus:ring-brand-cyan/20">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-brand-navy mb-1.5">Alamat Lokasi Produksi / Toko *</label>
                <textarea name="business_address" rows="2" required class="w-full px-3.5 py-2.5 rounded-xl border border-brand-border text-sm focus:ring-2 focus:ring-brand-cyan/20">{{ old('business_address', $settings['business_address'] ?? 'Jl. Lamper Mijen No.334a, Lamper Tengah, Kec. Semarang Sel., Kota Semarang, Jawa Tengah 50248') }}</textarea>
            </div>
        </div>

        {{-- Rekening Pembayaran --}}
        <div class="bg-white rounded-2xl border border-brand-border shadow-sm p-6 space-y-4">
            <h3 class="font-heading font-bold text-brand-navy text-sm uppercase tracking-wider flex items-center gap-2">
                <i data-lucide="credit-card" class="w-4 h-4 text-emerald-600"></i>
                Rekening Pembayaran Bank
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-brand-navy mb-1.5">Nama Bank *</label>
                    <input type="text" name="bank_name" value="{{ old('bank_name', $settings['bank_name'] ?? 'BCA') }}" placeholder="Contoh: BCA / Mandiri / BRI" required class="w-full px-3.5 py-2.5 rounded-xl border border-brand-border text-sm focus:ring-2 focus:ring-brand-cyan/20">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-brand-navy mb-1.5">Nomor Rekening *</label>
                    <input type="text" name="bank_account_number" value="{{ old('bank_account_number', $settings['bank_account_number'] ?? '2520972989') }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-brand-border text-sm font-mono focus:ring-2 focus:ring-brand-cyan/20">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-brand-navy mb-1.5">Atas Nama Pemilik Rekening *</label>
                    <input type="text" name="bank_account_holder" value="{{ old('bank_account_holder', $settings['bank_account_holder'] ?? 'Endang Sri Yuliastuti') }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-brand-border text-sm focus:ring-2 focus:ring-brand-cyan/20">
                </div>
            </div>
        </div>

        {{-- Operasional & Pengambilan --}}
        <div class="bg-white rounded-2xl border border-brand-border shadow-sm p-6 space-y-4">
            <h3 class="font-heading font-bold text-brand-navy text-sm uppercase tracking-wider flex items-center gap-2">
                <i data-lucide="calendar" class="w-4 h-4 text-brand-ocean"></i>
                Kebijakan Operasional & Pengambilan
            </h3>

            <div>
                <label class="block text-xs font-semibold text-brand-navy mb-1.5">Minimal Waktu Pemesanan di Awal (Hari) *</label>
                <input type="number" name="min_lead_time_days" value="{{ old('min_lead_time_days', $settings['min_lead_time_days'] ?? 3) }}" min="1" max="30" required class="w-32 px-3.5 py-2.5 rounded-xl border border-brand-border text-sm font-semibold">
                <span class="text-[11px] text-brand-secondary mt-1 block">Pelanggan tidak dapat memilih tanggal penyerahan kurang dari jumlah hari ini saat checkout.</span>
            </div>

            <div>
                <label class="block text-xs font-semibold text-brand-navy mb-1.5">Instruksi Pengambilan di Toko (Pickup Instructions) *</label>
                <textarea name="pickup_instructions" rows="3" required class="w-full px-3.5 py-2.5 rounded-xl border border-brand-border text-sm focus:ring-2 focus:ring-brand-cyan/20">{{ old('pickup_instructions', $settings['pickup_instructions'] ?? 'Pesanan diambil langsung di tempat produksi SY Handmade sesuai tanggal yang disepakati. Harap tunjukkan nomor pesanan WhatsApp saat pengambilan.') }}</textarea>
                <span class="text-[11px] text-brand-secondary mt-1 block">Teks ini tampil di halaman checkout dan faktur konfirmasi pesanan pelanggan.</span>
            </div>
        </div>

        <div class="flex items-center justify-end">
            <button type="submit" class="px-6 py-3 bg-brand-navy hover:bg-brand-ocean text-white rounded-xl text-sm font-semibold shadow-sm transition-colors flex items-center gap-2">
                <i data-lucide="save" class="w-4 h-4"></i> Simpan Semua Pengaturan
            </button>
        </div>
    </form>
</div>
@endsection

