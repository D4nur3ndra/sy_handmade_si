@extends('layouts.worker')

@section('title', 'Pengajuan Produk Saya - SY Handmade')
@section('page-title', 'Ide & Pengajuan Produk Baru')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-heading font-bold text-brand-navy">Ide & Pengajuan Produk Saya</h2>
            <p class="text-xs text-brand-secondary mt-1">Ajukan kreasi rajutan atau menu snack catering baru untuk disetujui Bu Endang agar masuk ke etalase toko.</p>
        </div>
        <a href="{{ route('worker.submissions.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-brand-cyan hover:bg-brand-ocean text-white rounded-xl text-sm font-semibold shadow-sm transition-colors self-start sm:self-auto">
            <i data-lucide="plus" class="w-4 h-4"></i> Ajukan Produk Baru
        </a>
    </div>

    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-xl text-emerald-800 text-sm flex items-center gap-2">
            <i data-lucide="check-circle" class="w-5 h-5 flex-shrink-0 text-emerald-600"></i>
            {{ session('success') }}
        </div>
    @endif

    {{-- Filter Status Tabs --}}
    <div class="flex items-center gap-2 border-b border-brand-border pb-3 text-xs overflow-x-auto">
        <a href="{{ route('worker.submissions.index') }}" class="px-3.5 py-1.5 rounded-xl font-semibold transition-colors {{ !request('status') ? 'bg-brand-navy text-white shadow-xs' : 'text-slate-600 hover:bg-slate-100' }}">
            Semua
        </a>
        <a href="{{ route('worker.submissions.index', ['status' => 'PENDING_APPROVAL']) }}" class="px-3.5 py-1.5 rounded-xl font-semibold transition-colors {{ request('status') === 'PENDING_APPROVAL' ? 'bg-amber-600 text-white shadow-xs' : 'text-slate-600 hover:bg-slate-100' }}">
            Menunggu Persetujuan
        </a>
        <a href="{{ route('worker.submissions.index', ['status' => 'APPROVED']) }}" class="px-3.5 py-1.5 rounded-xl font-semibold transition-colors {{ request('status') === 'APPROVED' ? 'bg-emerald-600 text-white shadow-xs' : 'text-slate-600 hover:bg-slate-100' }}">
            Disetujui
        </a>
        <a href="{{ route('worker.submissions.index', ['status' => 'REJECTED']) }}" class="px-3.5 py-1.5 rounded-xl font-semibold transition-colors {{ request('status') === 'REJECTED' ? 'bg-rose-600 text-white shadow-xs' : 'text-slate-600 hover:bg-slate-100' }}">
            Ditolak
        </a>
    </div>

    {{-- Daftar Pengajuan --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($submissions as $sub)
            <div class="bg-white rounded-2xl border border-brand-border shadow-sm overflow-hidden flex flex-col justify-between group hover:border-brand-cyan transition-colors">
                <div>
                    <div class="relative h-44 bg-slate-100 overflow-hidden">
                        @if($sub->proposed_photo_path)
                            <img src="{{ asset($sub->proposed_photo_path) }}" alt="{{ $sub->proposed_name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-slate-300">
                                <i data-lucide="image" class="w-8 h-8"></i>
                            </div>
                        @endif
                        <div class="absolute top-2.5 left-2.5">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-white/90 backdrop-blur-sm text-brand-navy shadow-sm">
                                {{ $sub->product_type }}
                            </span>
                        </div>
                        <div class="absolute top-2.5 right-2.5">
                            @php
                                $badgeStyle = [
                                    'PENDING_APPROVAL' => 'bg-amber-500 text-white',
                                    'APPROVED' => 'bg-emerald-500 text-white',
                                    'REJECTED' => 'bg-rose-500 text-white',
                                ];
                                $labelStyle = [
                                    'PENDING_APPROVAL' => 'Menunggu Review',
                                    'APPROVED' => 'Disetujui',
                                    'REJECTED' => 'Ditolak',
                                ];
                            @endphp
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold shadow-sm {{ $badgeStyle[$sub->status] ?? 'bg-slate-500 text-white' }}">
                                {{ $labelStyle[$sub->status] ?? $sub->status }}
                            </span>
                        </div>
                    </div>

                    <div class="p-5 space-y-2">
                        <span class="text-[11px] text-brand-secondary block font-medium">{{ $sub->category->name ?? 'Kategori Umum' }}</span>
                        <h4 class="font-heading font-bold text-brand-navy text-base leading-tight">{{ $sub->proposed_name }}</h4>
                        <div class="text-sm font-extrabold text-brand-ocean">
                            Rp {{ number_format($sub->proposed_price, 0, ',', '.') }}
                        </div>
                        <p class="text-xs text-slate-600 line-clamp-2 mt-1">
                            {{ $sub->proposed_description }}
                        </p>

                        @if($sub->status === 'REJECTED' && $sub->rejection_reason)
                            <div class="p-2.5 bg-rose-50 rounded-lg border border-rose-200 text-[11px] text-rose-800 italic mt-2">
                                <strong>Alasan Penolakan Bu Endang:</strong> {{ $sub->rejection_reason }}
                            </div>
                        @endif
                    </div>
                </div>

                <div class="p-5 pt-0 border-t border-brand-border/60 mt-4 flex items-center justify-between">
                    <span class="text-[10px] text-slate-400">
                        Diajukan: {{ $sub->created_at->format('d M Y') }}
                    </span>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('worker.submissions.show', $sub->id) }}" class="text-xs font-semibold text-brand-navy hover:underline">
                            Lihat Detail
                        </a>
                        @if($sub->status === 'PENDING_APPROVAL')
                            <a href="{{ route('worker.submissions.edit', $sub->id) }}" class="p-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 transition-colors" title="Edit Pengajuan">
                                <i data-lucide="edit-2" class="w-3.5 h-3.5"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full py-16 text-center text-brand-secondary bg-white rounded-2xl border border-brand-border">
                <i data-lucide="sparkles" class="w-12 h-12 mx-auto mb-3 text-purple-300"></i>
                <h4 class="font-heading font-bold text-slate-800">Belum Ada Pengajuan Produk</h4>
                <p class="text-xs mt-1">Punya ide motif rajutan atau resep kue baru? Ajukan ke Bu Endang sekarang!</p>
                <a href="{{ route('worker.submissions.create') }}" class="inline-flex items-center gap-2 px-4 py-2 mt-4 bg-brand-cyan hover:bg-brand-ocean text-white rounded-xl text-xs font-semibold transition-colors">
                    <i data-lucide="plus" class="w-4 h-4"></i> Buat Pengajuan Pertama
                </a>
            </div>
        @endforelse
    </div>

    @if($submissions->hasPages())
        <div class="p-4 bg-white rounded-2xl border border-brand-border shadow-sm">
            {{ $submissions->links() }}
        </div>
    @endif
</div>
@endsection

