@extends('layouts.auth')

@section('title', 'Login Member - SY Handmade')
@section('page_heading', 'Selamat Datang Kembali!')
@section('page_subheading', 'Masuk untuk mengelola pesanan dan profil Anda')

@section('content')
<form action="{{ route('member.login.submit') }}" method="POST" class="space-y-4">
    @csrf

    <div>
        <label for="email" class="block text-xs font-bold text-brand-navy mb-1.5">
            Alamat Email
        </label>
        <div class="relative">
            <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                <i data-lucide="mail" class="w-4 h-4"></i>
            </span>
            <input id="email" name="email" type="email" required autocomplete="email" value="{{ old('email') }}"
                   class="w-full pl-9 pr-3 py-2.5 rounded-xl border border-brand-border focus:border-brand-ocean focus:ring-2 focus:ring-brand-ocean/20 text-sm outline-none transition-all"
                   placeholder="nama@email.com">
        </div>
    </div>

    <div>
        <label for="password" class="block text-xs font-bold text-brand-navy mb-1.5">
            Kata Sandi
        </label>
        <div class="relative">
            <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                <i data-lucide="lock" class="w-4 h-4"></i>
            </span>
            <input id="password" name="password" type="password" required autocomplete="current-password"
                   class="w-full pl-9 pr-3 py-2.5 rounded-xl border border-brand-border focus:border-brand-ocean focus:ring-2 focus:ring-brand-ocean/20 text-sm outline-none transition-all"
                   placeholder="••••••••">
        </div>
    </div>

    <div class="flex items-center justify-between text-xs">
        <label class="flex items-center gap-2 cursor-pointer text-brand-secondary">
            <input type="checkbox" name="remember" class="rounded border-brand-border text-brand-ocean focus:ring-brand-ocean/30">
            <span>Ingat saya</span>
        </label>
    </div>

    <button type="submit" class="w-full py-3 px-4 rounded-xl bg-brand-ocean hover:bg-brand-navy text-white font-bold text-sm shadow-md transition-all flex items-center justify-center gap-2">
        <i data-lucide="log-in" class="w-4 h-4"></i> Masuk Akun
    </button>
</form>

<div class="mt-6 pt-4 border-t border-gray-100 text-center text-xs text-brand-secondary space-y-2">
    <div>
        Belum memiliki akun?
        <a href="{{ route('member.register') }}" class="font-bold text-brand-ocean hover:underline ml-1">
            Daftar Sekarang Gratis
        </a>
    </div>
    <div class="pt-2 border-t border-gray-100/60 flex items-center justify-center gap-3 text-[11px]">
        <a href="{{ route('worker.login') }}" class="font-bold text-brand-navy hover:text-brand-ocean flex items-center gap-1 transition-colors">
            <i data-lucide="briefcase" class="w-3.5 h-3.5 text-brand-ocean"></i> Portal Pekerja (Worker)
        </a>
        <span class="text-slate-300">•</span>
        <a href="{{ route('admin.login') }}" class="text-slate-500 hover:text-brand-navy transition-colors">
            Login Pengelola (Bu Endang)
        </a>
    </div>
</div>
@endsection

