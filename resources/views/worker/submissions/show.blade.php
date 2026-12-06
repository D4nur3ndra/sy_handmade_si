@extends('layouts.worker')

@section('title', 'Detail Pengajuan: ' . $submission->proposed_name . ' - SY Handmade')
@section('page-title', 'Detail Pengajuan Produk')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-3">
            <a href="{{ route('worker.submissions.index') }}" class="p-2 rounded-xl bg-white border border-brand-border text-brand-secondary hover:text-brand-navy transition-colors">
                <i data-lucide="arrow-left" class="w-5 h-5"></i>
            </a>
            <div>
                <h2 class="text-xl font-heading font-bold text-brand-navy">{{ $submission->proposed_name }}</h2>
                <p class="text-xs text-brand-secondary">Status review ide produk oleh Bu Endang.</p>
            </div>
        </div>

        @if($submission->status === 'PENDING_APPROVAL')
            <a href="{{ route('worker.submissions.edit', $submission->id) }}" class="inline-flex items-center gap-2 px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-800 rounded-xl text-xs font-semibold transition-colors">
                <i data-lucide="edit-2" class="w-4 h-4"></i> Edit Pengajuan
            </a>
        @endif
    </div>

    {{-- Alert Status --}}
    @if($submission->status === 'PENDING_APPROVAL')
        <div class="p-4 bg-amber-50 border border-amber-200 rounded-2xl flex items-start gap-3 text-amber-900">
            <i data-lucide="clock" class="w-5 h-5 flex-shrink-0 text-amber-600 mt-0.5"></i>
            <div>
                <h4 class="font-bold text-sm">Sedang Menunggu Review Bu Endang</h4>
                <p class="text-xs text-amber-800/90 mt-0.5">Pengajuanmu sudah masuk ke sistem dan akan ditinjau kelayakan harga, bahan, dan potensi pasarnya.</p>
            </div>
        </div>
    @elseif($submission->status === 'APPROVED')
        <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-2xl flex items-start gap-3 text-emerald-900">
            <i data-lucide="check-circle" class="w-5 h-5 flex-shrink-0 text-emerald-600 mt-0.5"></i>
            <div>
                <h4 class="font-bold text-sm">Pengajuan Disetujui!</h4>
                <p class="text-xs text-emerald-800/90 mt-0.5">Produk ini telah disetujui Bu Endang dan otomatis diterbitkan ke katalog etalase website!</p>
            </div>
        </div>
    @elseif($submission->status === 'REJECTED')
        <div class="p-4 bg-rose-50 border border-rose-200 rounded-2xl flex items-start gap-3 text-rose-900">
            <i data-lucide="alert-circle" class="w-5 h-5 flex-shrink-0 text-rose-600 mt-0.5"></i>
            <div>
                <h4 class="font-bold text-sm">Pengajuan Ditolak</h4>
                <p class="text-xs text-rose-800/90 mt-0.5"><strong>Alasan Bu Endang:</strong> {{ $submission->rejection_reason ?? 'Belum memenuhi kriteria produk SY Handmade.' }}</p>
            </div>
        </div>
    @endif

    {{-- Detail Card --}}
    <div class="bg-white rounded-2xl border border-brand-border shadow-sm p-6 space-y-6">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div class="h-64 rounded-xl bg-slate-100 overflow-hidden border border-brand-border">
                @if($submission->proposed_photo_path)
                    <img src="{{ asset($submission->proposed_photo_path) }}" alt="{{ $submission->proposed_name }}" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex items-center justify-center text-slate-300">
                        <i data-lucide="image" class="w-12 h-12"></i>
                    </div>
                @endif
            </div>

            <div class="space-y-4 text-xs">
                <div>
                    <span class="text-brand-secondary block">Jenis & Kategori:</span>
                    <span class="font-bold text-brand-navy uppercase text-sm">{{ $submission->product_type }}</span>
                    <span class="text-slate-500 block mt-0.5">Kategori: {{ $submission->category->name ?? '-' }}</span>
                </div>

                <div>
                    <span class="text-brand-secondary block">Usulan Harga:</span>
                    <span class="font-extrabold text-brand-ocean text-lg">Rp {{ number_format($submission->proposed_price, 0, ',', '.') }}</span>
                </div>

                <div class="grid grid-cols-2 gap-3 pt-1">
                    <div>
                        <span class="text-brand-secondary block">Minimal Order:</span>
                        <span class="font-semibold text-slate-800">{{ $submission->proposed_minimum_quantity ?? 1 }} pcs</span>
                    </div>
                    <div>
                        <span class="text-brand-secondary block">Estimasi Pembuatan:</span>
                        <span class="font-semibold text-slate-800">{{ $submission->proposed_production_time ?? '-' }}</span>
                    </div>
                </div>

                <div>
                    <span class="text-brand-secondary block">Tanggal Diajukan:</span>
                    <span class="font-semibold text-slate-800">{{ $submission->created_at->format('d F Y, H:i') }} WIB</span>
                </div>
            </div>
        </div>

        <div class="pt-4 border-t border-brand-border">
            <span class="text-xs font-bold text-brand-navy block uppercase tracking-wider mb-2">Deskripsi Lengkap Produk:</span>
            <div class="p-4 bg-brand-bg/50 rounded-xl text-slate-700 text-xs leading-relaxed whitespace-pre-line">
                {{ $submission->proposed_description }}
            </div>
        </div>
    </div>
</div>
@endsection

