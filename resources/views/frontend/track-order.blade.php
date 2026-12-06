@extends('layouts.frontend')

@section('title', 'Lacak Status Pesanan - SY Handmade')

@section('content')
<div class="max-w-xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="bg-white rounded-3xl border border-brand-border p-6 sm:p-10 shadow-lg space-y-6">
        <div class="text-center space-y-2">
            <div class="w-14 h-14 rounded-2xl bg-brand-iceblue text-brand-ocean flex items-center justify-center mx-auto mb-3">
                <i data-lucide="search" class="w-7 h-7"></i>
            </div>
            <h1 class="font-heading font-extrabold text-2xl text-brand-navy">Lacak Status Pesanan Anda</h1>
            <p class="text-xs text-brand-secondary max-w-sm mx-auto leading-relaxed">
                Gunakan nomor referensi pesanan Anda untuk memantau progres produksi kerajinan rajut atau pesanan snack catering Anda.
            </p>
        </div>

        @if(session('error'))
            <div class="p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs flex items-center gap-2">
                <i data-lucide="alert-circle" class="w-4 h-4 shrink-0"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <form action="{{ route('order.track.post') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label for="order_number" class="block text-xs font-bold text-brand-navy mb-1.5">
                    Nomor Referensi Pesanan <span class="text-rose-500">*</span>
                </label>
                <input id="order_number" name="order_number" type="text" required value="{{ old('order_number') }}"
                       class="w-full px-4 py-2.5 rounded-xl border border-brand-border focus:border-brand-ocean focus:ring-2 focus:ring-brand-ocean/20 text-sm font-mono uppercase outline-none transition-all"
                       placeholder="Contoh: SYH-20261117-A101">
                <p class="text-[11px] text-brand-secondary mt-1">Diberikan setelah Anda selesai melakukan checkout pesanan.</p>
            </div>

            <div>
                <label for="phone" class="block text-xs font-bold text-brand-navy mb-1.5">
                    Nomor WhatsApp Pemesan <span class="text-gray-400 font-normal">(Opsional)</span>
                </label>
                <input id="phone" name="phone" type="text" value="{{ old('phone') }}"
                       class="w-full px-4 py-2.5 rounded-xl border border-brand-border focus:border-brand-ocean focus:ring-2 focus:ring-brand-ocean/20 text-sm outline-none transition-all"
                       placeholder="Contoh: 081234567890">
                <p class="text-[11px] text-gray-400 mt-1">Opsional untuk verifikasi identitas pemilik pesanan.</p>
            </div>

            <button type="submit" class="w-full py-3 px-4 rounded-xl bg-brand-ocean hover:bg-brand-navy text-white font-bold text-sm shadow-md transition-all flex items-center justify-center gap-2">
                <i data-lucide="search" class="w-4 h-4"></i> Lacak Status Pesanan
            </button>
        </form>

        <div class="pt-4 border-t border-gray-100 text-center text-xs text-brand-secondary">
            Sudah memiliki akun terdaftar?
            <a href="{{ route('member.login') }}" class="font-bold text-brand-ocean hover:underline ml-1">Masuk ke Akun Member</a>
        </div>
    </div>
</div>
@endsection
