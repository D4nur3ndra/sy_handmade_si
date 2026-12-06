@extends('layouts.frontend')

@section('title', 'Kontak & Lokasi Pengambilan - SY Handmade')

@section('content')
<div class="bg-brand-iceblue/40 border-b border-brand-border py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="font-heading font-extrabold text-2xl sm:text-3xl text-brand-navy">Kontak & Lokasi Produksi</h1>
        <p class="text-xs sm:text-sm text-brand-secondary mt-1">
            Hubungi Bu Endang secara langsung untuk konsultasi pesanan acara atau informasi ketersediaan jadwal.
        </p>
    </div>
</div>

<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <!-- Contact Cards -->
        <div class="space-y-6">
            <div class="bg-white rounded-3xl border border-brand-border p-6 sm:p-8 shadow-xs space-y-4">
                <h2 class="font-heading font-bold text-lg text-brand-navy flex items-center gap-2">
                    <i data-lucide="phone-call" class="w-5 h-5 text-brand-ocean"></i> Saluran Komunikasi
                </h2>
                <div class="space-y-3 text-xs sm:text-sm">
                    <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200">
                        <span class="block text-[11px] font-bold text-emerald-800 uppercase tracking-wide">WhatsApp Utama</span>
                        <a href="https://api.whatsapp.com/send?phone={{ preg_replace('/[^0-9]/', '', $businessPhone) }}" target="_blank" class="text-base font-extrabold text-emerald-700 hover:underline flex items-center gap-2 mt-1">
                            <i data-lucide="message-circle" class="w-5 h-5"></i> {{ $businessPhone }}
                        </a>
                        <span class="text-[11px] text-emerald-600 block mt-1">Menerima Pesanan 24 Jam</span>
                    </div>

                    <div class="p-4 rounded-2xl bg-brand-bg border border-brand-border">
                        <span class="block text-[11px] font-bold text-brand-secondary uppercase tracking-wide">Alamat Email</span>
                        <span class="text-sm font-bold text-brand-navy block mt-1">{{ $businessEmail }}</span>
                    </div>
                </div>
            </div>

            <!-- Business Hours & Order Rules Card -->
            <div class="bg-white rounded-3xl border border-brand-border p-6 shadow-xs space-y-3 text-xs">
                <h3 class="font-heading font-bold text-sm text-brand-navy flex items-center gap-2">
                    <i data-lucide="clock" class="w-4 h-4 text-brand-ocean"></i> Jam Layanan & Waktu Pemesanan
                </h3>
                <p class="text-brand-secondary">Layanan Pemesanan: <strong class="text-brand-navy">Menerima Pesanan 24 Jam</strong></p>
                <div class="p-3 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 space-y-1">
                    <p class="font-bold">Ketentuan Batas Order:</p>
                    <ul class="list-disc list-inside space-y-0.5 text-[11px]">
                        <li><strong>Maksimal Hari Order catering H-3</strong> sebelum hari acara.</li>
                        <li><strong>Maksimal Hari Order Souvenir</strong> dibicarakan lanjut oleh Bu Endang.</li>
                    </ul>
                </div>
                <p class="text-[11px] text-slate-500 pt-1">*Pengambilan pesanan (pickup) langsung di rumah produksi sesuai kesepakatan.</p>
            </div>
        </div>

        <!-- Location & Pickup Directions Card -->
        <div class="bg-white rounded-3xl border border-brand-border p-6 sm:p-8 shadow-xs space-y-5">
            <h2 class="font-heading font-bold text-lg text-brand-navy flex items-center gap-2">
                <i data-lucide="map-pin" class="w-5 h-5 text-brand-ocean"></i> Alamat Rumah Produksi
            </h2>

            <div class="p-4 rounded-2xl bg-brand-iceblue border border-brand-cyan/40 space-y-2">
                <span class="font-heading font-bold text-sm text-brand-navy block">{{ $businessName }} (Bu Endang)</span>
                <p class="text-xs text-brand-text leading-relaxed">{{ $businessAddress }}</p>
            </div>

            <div class="space-y-3 text-xs text-brand-secondary leading-relaxed">
                <h3 class="font-bold text-brand-navy text-xs">Petunjuk Pengambilan:</h3>
                <ul class="space-y-1.5 list-disc list-inside">
                    <li>Datang sesuai tanggal dan perkiraan jam pickup yang telah dikonfirmasi.</li>
                    <li>Sebutkan nama pemesan atau tunjukkan nomor pesanan (order number).</li>
                    <li>Pemeriksaan pesanan dilakukan bersama saat serah terima barang.</li>
                </ul>
            </div>

            <div class="pt-4 border-t border-gray-100">
                <a href="https://api.whatsapp.com/send?phone={{ preg_replace('/[^0-9]/', '', $businessPhone) }}&text={{ urlencode('Halo Bu Endang, saya ingin bertanya rute lokasi pengambilan pesanan SY Handmade.') }}" target="_blank"
                   class="w-full py-3 px-4 rounded-xl bg-brand-ocean hover:bg-brand-navy text-white font-bold text-xs shadow-md transition-all flex items-center justify-center gap-2">
                    <i data-lucide="navigation" class="w-4 h-4"></i> Tanya Petunjuk Arah di WhatsApp
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

