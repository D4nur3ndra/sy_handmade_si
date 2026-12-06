@extends('layouts.auth')

@section('title', 'Login Worker - Tim Produksi')
@section('page_heading', 'Portal Tim Pekerja (Worker)')
@section('page_subheading', 'Masuk untuk memantau tugas produksi rajut & snack catering')

@section('content')
<form action="{{ route('worker.login.submit') }}" method="POST" class="space-y-5">
    @csrf

    <div>
        <label for="email" class="block text-xs font-bold text-brand-navy mb-1.5">
            Email Pekerja
        </label>
        <div class="relative">
            <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                <i data-lucide="mail" class="w-4 h-4"></i>
            </span>
            <input id="email" name="email" type="email" required autocomplete="email" value="{{ old('email') }}"
                   class="w-full pl-9 pr-3 py-2.5 rounded-xl border border-brand-border focus:border-brand-ocean focus:ring-2 focus:ring-brand-ocean/20 text-sm outline-none transition-all"
                   placeholder="worker1@syhandmade.com">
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

    <button type="submit" class="w-full py-3 px-4 rounded-xl bg-slate-900 hover:bg-brand-ocean text-white font-bold text-sm shadow-md transition-all flex items-center justify-center gap-2">
        <i data-lucide="log-in" class="w-4 h-4 text-brand-cyan"></i> Masuk Dashboard Worker
    </button>
</form>

<div class="mt-6 pt-4 border-t border-gray-100 text-center text-xs text-brand-secondary">
    <span>Akun pekerja didaftarkan oleh Administrator (Bu Endang).</span>
</div>
@endsection

