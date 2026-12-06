@extends('layouts.frontend')

@section('title', 'Pesanan Berhasil Dibuat - ' . $order->order_number)

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="bg-white rounded-3xl border border-brand-border p-6 sm:p-10 shadow-lg text-center space-y-6">
        <!-- Success Icon -->
        <div class="w-20 h-20 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center mx-auto shadow-inner">
            <i data-lucide="check" class="w-10 h-10 stroke-[2.5]"></i>
        </div>

        <div class="space-y-3" x-data="{ copied: false }">
            <span class="inline-block px-3 py-1 rounded-full text-xs font-bold bg-brand-iceblue text-brand-ocean">
                Pesanan Berhasil Disimpan di Sistem
            </span>
            <h1 class="font-heading font-extrabold text-2xl sm:text-3xl text-brand-navy">Terima Kasih, {{ $order->customer_name }}!</h1>
            <p class="text-xs sm:text-sm text-brand-secondary max-w-md mx-auto">
                Pesanan Anda telah tercatat dengan aman di database SY Handmade. Simpan nomor referensi berikut untuk melacak status pesanan Anda:
            </p>
            <div class="inline-flex items-center gap-3 bg-brand-bg px-5 py-3 rounded-2xl border-2 border-brand-ocean shadow-xs">
                <span class="font-heading font-extrabold text-lg sm:text-xl text-brand-ocean tracking-wider font-mono">
                    {{ $order->order_number }}
                </span>
                <button type="button" @click="navigator.clipboard.writeText('{{ $order->order_number }}'); copied = true; setTimeout(() => copied = false, 2500)"
                        class="px-2.5 py-1.5 rounded-lg bg-brand-ocean/10 hover:bg-brand-ocean hover:text-white text-brand-ocean text-xs font-bold transition-all flex items-center gap-1.5"
                        title="Salin Nomor Referensi">
                    <i data-lucide="copy" class="w-3.5 h-3.5"></i>
                    <span x-text="copied ? 'Tersalin!' : 'Salin'"></span>
                </button>
            </div>
            <p class="text-[11px] text-brand-secondary">
                Gunakan nomor referensi di atas untuk memantau pengerjaan pesanan di halaman <a href="{{ route('order.track') }}" class="underline font-bold text-brand-ocean">Lacak Pesanan</a>.
            </p>
        </div>

        <!-- Wajib DP 50% & Bukti Transfer via WhatsApp -->
        <div class="p-6 rounded-2xl bg-gradient-to-br from-amber-50 via-orange-50/40 to-emerald-50 border-2 border-amber-300 text-left space-y-4 shadow-sm">
            <div class="flex items-start gap-3">
                <div class="w-10 h-10 rounded-xl bg-amber-500 text-white flex items-center justify-center shrink-0 shadow-sm mt-0.5">
                    <i data-lucide="alert-circle" class="w-5 h-5"></i>
                </div>
                <div>
                    <h3 class="font-heading font-bold text-base text-amber-950">Ketentuan Pembayaran: Wajib DP Minimal 50%</h3>
                    <p class="text-xs text-amber-900 mt-0.5 leading-relaxed">
                        Untuk konfirmasi antrean dan memulai produksi kerajinan rajut / bahan baku snack catering, pelanggan diwajibkan membayar uang muka (DP) minimal <strong>50%</strong> dari total pesanan.
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 p-4 bg-white/95 rounded-xl border border-amber-200 text-xs">
                <div>
                    <span class="text-slate-500 block text-[11px]">Total Estimasi Pesanan:</span>
                    <span class="font-bold text-slate-800 text-sm">{{ $order->formatted_total }}</span>
                </div>
                <div class="sm:border-l sm:border-amber-200 sm:pl-4">
                    <span class="text-amber-800 font-bold block text-[11px]">Wajib Pembayaran DP 50%:</span>
                    <span class="font-extrabold text-amber-600 text-base">
                        Rp {{ number_format($order->estimated_total * 0.5, 0, ',', '.') }}
                    </span>
                </div>
            </div>

            <div class="p-4 rounded-xl bg-white/90 border border-emerald-200 text-xs space-y-2">
                <div class="flex items-center gap-2 text-emerald-800 font-bold">
                    <i data-lucide="send" class="w-4 h-4 text-emerald-600"></i>
                    <span>Kirim Bukti Transfer ke WhatsApp Bu Endang</span>
                </div>
                <p class="text-slate-700 leading-relaxed text-[11px]">
                    Setelah melakukan transfer DP ke rekening pembayaran di bawah, silakan <strong>kirimkan foto atau screenshot bukti transfer Anda melalui WhatsApp</strong> agar pesanan Anda segera kami validasi dan masukkan jadwal produksi.
                </p>
                <a href="{{ $whatsappUrl }}" target="_blank" class="w-full py-3.5 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm shadow-md transition-all flex items-center justify-center gap-2">
                    <i data-lucide="message-circle" class="w-4 h-4"></i> Kirim Bukti Transfer & Konfirmasi WhatsApp
                </a>
            </div>
        </div>

        <!-- Summary & Pickup Information -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-left text-xs pt-4 border-t border-gray-100">
            <div class="p-4 rounded-xl bg-brand-bg border border-brand-border space-y-1.5">
                <span class="font-bold text-brand-navy block flex items-center gap-1.5">
                    <i data-lucide="map-pin" class="w-4 h-4 text-brand-ocean"></i> Lokasi Pengambilan (Pickup):
                </span>
                <p class="text-brand-secondary leading-relaxed">{{ $businessAddress }}</p>
                <p class="text-brand-navy font-semibold pt-1">Jadwal: {{ \Carbon\Carbon::parse($order->requested_date)->translatedFormat('d F Y') }} (Jam {{ $order->pickup_time }})</p>
            </div>

            <div class="p-4 rounded-xl bg-brand-bg border border-brand-border space-y-1.5">
                <span class="font-bold text-brand-navy block flex items-center gap-1.5">
                    <i data-lucide="credit-card" class="w-4 h-4 text-brand-ocean"></i> Informasi Rekening Pembayaran DP:
                </span>
                <p class="text-brand-secondary">{{ $bankName }}: <strong class="text-brand-navy">{{ $bankAccountNumber }}</strong></p>
                <p class="text-brand-secondary">a.n {{ $bankAccountHolder }}</p>
                <p class="text-[11px] text-amber-700 font-medium pt-1">*Transfer DP 50% kemudian kirim buktinya via WhatsApp.</p>
            </div>
        </div>

        <!-- Navigation Actions -->
        <div class="pt-4 flex flex-wrap justify-center gap-3">
            <a href="{{ route('home') }}" class="px-5 py-2.5 rounded-xl border border-brand-border hover:bg-brand-iceblue text-brand-navy text-xs font-bold transition-colors">
                Kembali ke Beranda
            </a>
            <a href="{{ route('order.track.show', ['orderNumber' => $order->order_number]) }}" class="px-5 py-2.5 rounded-xl bg-brand-ocean hover:bg-brand-navy text-white text-xs font-bold transition-all shadow-xs flex items-center gap-1.5">
                <i data-lucide="search" class="w-4 h-4"></i> Pantau Status Pesanan Sekarang
            </a>
            @if(auth()->check() && auth()->user()->isMember())
                <a href="{{ route('member.orders.show', $order->id) }}" class="px-5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold transition-all shadow-xs">
                    Buka Detail Pesanan Saya
                </a>
            @endif
        </div>
    </div>
</div>
@endsection
