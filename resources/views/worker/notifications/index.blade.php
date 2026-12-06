@extends('layouts.worker')

@section('title', 'Notifikasi - SY Handmade')
@section('page-title', 'Pusat Notifikasi')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-heading font-bold text-brand-navy">Notifikasi & Informasi</h2>
            <p class="text-xs text-brand-secondary mt-1">Pemberitahuan tugas baru, ulasan pengajuan produk, dan instruksi Bu Endang.</p>
        </div>
        <form action="{{ route('worker.notifications.read-all') }}" method="POST">
            @csrf
            <button type="submit" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-white border border-brand-border text-brand-navy hover:bg-brand-bg rounded-xl text-xs font-semibold shadow-sm transition-colors">
                <i data-lucide="check-check" class="w-4 h-4 text-emerald-600"></i> Tandai Semua Dibaca
            </button>
        </form>
    </div>

    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-xl text-emerald-800 text-sm flex items-center gap-2">
            <i data-lucide="check-circle" class="w-5 h-5 flex-shrink-0 text-emerald-600"></i>
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-brand-border shadow-sm overflow-hidden divide-y divide-brand-border">
        @forelse($notifications as $notif)
            <div class="p-4 hover:bg-brand-bg/40 transition-colors flex items-start gap-3.5 {{ !$notif->is_read ? 'bg-brand-iceblue/20' : '' }}">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0 {{ !$notif->is_read ? 'bg-brand-cyan text-white shadow-xs' : 'bg-slate-100 text-slate-500' }}">
                    <i data-lucide="bell" class="w-5 h-5"></i>
                </div>

                <div class="flex-1">
                    <div class="flex items-center justify-between gap-2">
                        <h4 class="font-bold text-sm text-brand-navy {{ !$notif->is_read ? 'font-extrabold' : '' }}">
                            {{ $notif->title }}
                        </h4>
                        <span class="text-[11px] text-slate-400 flex-shrink-0">
                            {{ $notif->created_at->diffForHumans() }}
                        </span>
                    </div>

                    <p class="text-xs text-slate-600 mt-1 leading-relaxed">
                        {{ $notif->message }}
                    </p>

                    @if($notif->link)
                        <div class="mt-2">
                            <a href="{{ $notif->link }}" class="text-xs font-semibold text-brand-cyan hover:underline inline-flex items-center gap-1">
                                Buka Tautan
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <div class="py-16 text-center text-brand-secondary">
                <i data-lucide="bell-off" class="w-12 h-12 mx-auto mb-2 text-slate-300"></i>
                <h4 class="font-heading font-bold text-slate-800">Tidak Ada Notifikasi</h4>
                <p class="text-xs mt-1">Semua pemberitahuan sudah kamu baca.</p>
            </div>
        @endforelse
    </div>

    @if($notifications->hasPages())
        <div class="p-4 bg-white rounded-2xl border border-brand-border shadow-sm">
            {{ $notifications->links() }}
        </div>
    @endif
</div>
@endsection

