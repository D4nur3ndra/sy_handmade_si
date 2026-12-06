@extends('layouts.worker')

@section('title', 'Dashboard Worker - Tim Produksi')
@section('header_title', 'Dashboard Tim Produksi')

@section('content')
<div class="space-y-6">
    {{-- Banner Selamat Datang & Quick Upload Action --}}
    <div class="bg-gradient-to-r from-brand-navy via-brand-ocean to-brand-cyan rounded-3xl p-6 sm:p-8 text-white shadow-md flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
        <div class="space-y-1.5 max-w-xl">
            <span class="inline-block px-3 py-1 rounded-full text-xs font-bold bg-white/20 text-white backdrop-blur-sm">
                Panel Mandiri Pekerja • Upload Langsung ke Etalase
            </span>
            <h2 class="text-2xl font-heading font-extrabold text-white">Halo, {{ auth()->user()->name }}! 👋</h2>
            <p class="text-xs sm:text-sm text-white/90 leading-relaxed">
                Anda memiliki akses penuh untuk mengunggah produk baru (rajut & snack) langsung ke etalase toko tanpa harus menunggu konfirmasi, serta mengatur produk yang ingin ditampilkan.
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('worker.products.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-white text-brand-navy hover:bg-brand-iceblue rounded-xl text-xs font-bold transition-all shadow-sm">
                <i data-lucide="plus" class="w-4 h-4 text-brand-ocean"></i> + Upload Rajutan Baru
            </a>
            <a href="{{ route('worker.snacks.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-brand-cyan hover:bg-sky-400 text-brand-navy rounded-xl text-xs font-bold transition-all shadow-sm">
                <i data-lucide="plus" class="w-4 h-4 text-brand-navy"></i> + Upload Snack Baru
            </a>
        </div>
    </div>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-brand-border p-5 shadow-xs">
            <div class="flex items-center justify-between text-xs text-brand-secondary font-semibold">
                <span>Katalog Rajutan</span>
                <div class="w-8 h-8 rounded-xl bg-brand-iceblue text-brand-ocean flex items-center justify-center">
                    <i data-lucide="package" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="text-2xl font-extrabold text-brand-navy mt-3">{{ $totalProductsCount }}</div>
            <span class="text-[11px] text-brand-secondary mt-1 block">Total variasi rajut</span>
        </div>

        <div class="bg-white rounded-2xl border border-brand-border p-5 shadow-xs">
            <div class="flex items-center justify-between text-xs text-brand-secondary font-semibold">
                <span>Katalog Snack</span>
                <div class="w-8 h-8 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center">
                    <i data-lucide="coffee" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="text-2xl font-extrabold text-amber-800 mt-3">{{ $totalSnacksCount }}</div>
            <span class="text-[11px] text-brand-secondary mt-1 block">Menu snack catering</span>
        </div>

        <div class="bg-white rounded-2xl border border-brand-border p-5 shadow-xs">
            <div class="flex items-center justify-between text-xs text-brand-secondary font-semibold">
                <span>Tampil di Etalase</span>
                <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center">
                    <i data-lucide="eye" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="text-2xl font-extrabold text-emerald-700 mt-3">{{ $totalEtalaseActive }}</div>
            <span class="text-[11px] text-emerald-600 mt-1 block">Aktif dilihat pembeli</span>
        </div>

        <div class="bg-white rounded-2xl border border-brand-border p-5 shadow-xs">
            <div class="flex items-center justify-between text-xs text-brand-secondary font-semibold">
                <span>Disembunyikan</span>
                <div class="w-8 h-8 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center">
                    <i data-lucide="eye-off" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="text-2xl font-extrabold text-slate-600 mt-3">{{ $totalEtalaseHidden }}</div>
            <span class="text-[11px] text-slate-500 mt-1 block">Non-aktif / off etalase</span>
        </div>
    </div>

    {{-- Alert Banner --}}
    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center gap-2">
            <i data-lucide="check-circle" class="w-4 h-4 shrink-0 text-emerald-600"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    {{-- Two Tables: Rajutan Terbaru & Snack Terbaru --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Produk Rajutan Terbaru --}}
        <div class="bg-white rounded-3xl border border-brand-border shadow-xs overflow-hidden flex flex-col">
            <div class="p-5 border-b border-brand-border flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-brand-iceblue text-brand-ocean flex items-center justify-center font-bold">
                        <i data-lucide="package" class="w-4 h-4"></i>
                    </div>
                    <div>
                        <h3 class="font-heading font-bold text-sm text-brand-navy">Produk Rajutan</h3>
                        <p class="text-[11px] text-brand-secondary">Daftar produk rajut di etalase</p>
                    </div>
                </div>
                <a href="{{ route('worker.products.index') }}" class="text-xs font-bold text-brand-ocean hover:underline flex items-center gap-1">
                    Lihat Semua <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                </a>
            </div>

            <div class="divide-y divide-brand-border flex-1">
                @forelse($recentProducts as $prod)
                    <div class="p-4 flex items-center justify-between gap-3 hover:bg-brand-bg/40 transition-colors">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-12 h-12 rounded-xl bg-slate-100 border border-brand-border overflow-hidden shrink-0">
                                @if($prod->photo_path)
                                    <img src="{{ asset($prod->photo_path) }}" alt="{{ $prod->name }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-slate-300">
                                        <i data-lucide="image" class="w-5 h-5"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="min-w-0">
                                <h4 class="font-bold text-xs text-brand-navy truncate">{{ $prod->name }}</h4>
                                <p class="text-[11px] text-brand-secondary">{{ $prod->category->name ?? 'Handmade' }} • Rp {{ number_format($prod->estimated_price, 0, ',', '.') }}</p>
                                <span class="inline-block mt-0.5 px-2 py-0.5 rounded-full text-[10px] font-bold {{ $prod->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $prod->is_active ? '• Tampil di Etalase' : '• Disembunyikan' }}
                                </span>
                            </div>
                        </div>

                        <div class="flex items-center gap-1.5 shrink-0">
                            <form action="{{ route('worker.products.toggle', $prod->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="px-2.5 py-1.5 rounded-lg text-[11px] font-bold transition-all {{ $prod->is_active ? 'bg-emerald-100 text-emerald-800 hover:bg-emerald-200' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}" title="Klik untuk mengubah tampil/sembunyi">
                                    {{ $prod->is_active ? 'Aktif' : 'Off' }}
                                </button>
                            </form>
                            <a href="{{ route('worker.products.edit', $prod->id) }}" class="p-1.5 text-slate-400 hover:text-brand-ocean hover:bg-brand-iceblue rounded-lg transition-colors" title="Edit">
                                <i data-lucide="edit-3" class="w-4 h-4"></i>
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-xs text-slate-400">Belum ada produk rajutan.</div>
                @endforelse
            </div>
            <div class="p-3 bg-brand-bg/50 border-t border-brand-border text-center">
                <a href="{{ route('worker.products.create') }}" class="text-xs font-bold text-brand-ocean hover:underline flex items-center justify-center gap-1">
                    <i data-lucide="plus" class="w-3.5 h-3.5"></i> Tambah Produk Rajutan Baru
                </a>
            </div>
        </div>

        {{-- Produk Snack Catering Terbaru --}}
        <div class="bg-white rounded-3xl border border-brand-border shadow-xs overflow-hidden flex flex-col">
            <div class="p-5 border-b border-brand-border flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center font-bold">
                        <i data-lucide="coffee" class="w-4 h-4"></i>
                    </div>
                    <div>
                        <h3 class="font-heading font-bold text-sm text-brand-navy">Snack Catering</h3>
                        <p class="text-[11px] text-brand-secondary">Daftar menu snack di etalase</p>
                    </div>
                </div>
                <a href="{{ route('worker.snacks.index') }}" class="text-xs font-bold text-brand-ocean hover:underline flex items-center gap-1">
                    Lihat Semua <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                </a>
            </div>

            <div class="divide-y divide-brand-border flex-1">
                @forelse($recentSnacks as $snk)
                    <div class="p-4 flex items-center justify-between gap-3 hover:bg-brand-bg/40 transition-colors">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-12 h-12 rounded-xl bg-slate-100 border border-brand-border overflow-hidden shrink-0">
                                @if($snk->photo_path)
                                    <img src="{{ asset($snk->photo_path) }}" alt="{{ $snk->name }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-slate-300">
                                        <i data-lucide="image" class="w-5 h-5"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="min-w-0">
                                <h4 class="font-bold text-xs text-brand-navy truncate">{{ $snk->name }}</h4>
                                <p class="text-[11px] text-brand-secondary">{{ $snk->category->name ?? 'Snack' }} • Rp {{ number_format($snk->estimated_price, 0, ',', '.') }} (Min {{ $snk->min_quantity }})</p>
                                <span class="inline-block mt-0.5 px-2 py-0.5 rounded-full text-[10px] font-bold {{ $snk->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $snk->is_active ? '• Tampil di Etalase' : '• Disembunyikan' }}
                                </span>
                            </div>
                        </div>

                        <div class="flex items-center gap-1.5 shrink-0">
                            <form action="{{ route('worker.snacks.toggle', $snk->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="px-2.5 py-1.5 rounded-lg text-[11px] font-bold transition-all {{ $snk->is_active ? 'bg-emerald-100 text-emerald-800 hover:bg-emerald-200' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}" title="Klik untuk mengubah tampil/sembunyi">
                                    {{ $snk->is_active ? 'Aktif' : 'Off' }}
                                </button>
                            </form>
                            <a href="{{ route('worker.snacks.edit', $snk->id) }}" class="p-1.5 text-slate-400 hover:text-brand-ocean hover:bg-brand-iceblue rounded-lg transition-colors" title="Edit">
                                <i data-lucide="edit-3" class="w-4 h-4"></i>
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-xs text-slate-400">Belum ada menu snack.</div>
                @endforelse
            </div>
            <div class="p-3 bg-brand-bg/50 border-t border-brand-border text-center">
                <a href="{{ route('worker.snacks.create') }}" class="text-xs font-bold text-brand-ocean hover:underline flex items-center justify-center gap-1">
                    <i data-lucide="plus" class="w-3.5 h-3.5"></i> Tambah Menu Snack Baru
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
