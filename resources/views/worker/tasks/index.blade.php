@extends('layouts.worker')

@section('title', 'Tugas Produksi Saya - SY Handmade')
@section('page-title', 'Tugas Produksi Aktif')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-heading font-bold text-brand-navy">Daftar Tugas Produksi Aktif</h2>
            <p class="text-xs text-brand-secondary mt-1">Selesaikan tugas pesanan rajutan atau catering sesuai instruksi dan deadline yang ditetapkan Bu Endang.</p>
        </div>
        <a href="{{ route('worker.tasks.history') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white border border-brand-border text-brand-navy hover:bg-brand-bg text-xs font-semibold shadow-sm transition-colors self-start sm:self-auto">
            <i data-lucide="history" class="w-4 h-4 text-brand-ocean"></i> Riwayat Tugas Selesai
        </a>
    </div>

    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-xl text-emerald-800 text-sm flex items-center gap-2">
            <i data-lucide="check-circle" class="w-5 h-5 flex-shrink-0 text-emerald-600"></i>
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @forelse($tasks as $task)
            <div class="bg-white rounded-2xl border border-brand-border shadow-sm p-6 flex flex-col justify-between space-y-4 hover:border-brand-cyan transition-colors">
                <div>
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-wider text-brand-secondary block">
                                Pesanan #{{ $task->order->order_number ?? '-' }}
                            </span>
                            <h3 class="font-heading font-bold text-base text-brand-navy mt-0.5">{{ $task->title }}</h3>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $task->status === 'IN_PROGRESS' ? 'bg-cyan-100 text-cyan-800' : 'bg-slate-100 text-slate-700' }}">
                            {{ $task->status === 'IN_PROGRESS' ? 'Dalam Proses' : 'Baru Diterima' }}
                        </span>
                    </div>

                    <div class="mt-4 p-3.5 bg-brand-bg/50 rounded-xl space-y-1.5 text-xs">
                        <div class="flex items-center justify-between">
                            <span class="text-brand-secondary">Item Produk:</span>
                            <span class="font-semibold text-slate-900">{{ $task->orderItem->item_name ?? 'Produksi umum' }}</span>
                        </div>
                        @if($task->orderItem)
                            <div class="flex items-center justify-between">
                                <span class="text-brand-secondary">Target Jumlah:</span>
                                <span class="font-bold text-brand-navy">{{ $task->orderItem->quantity }} pcs</span>
                            </div>
                        @endif
                        <div class="flex items-center justify-between">
                            <span class="text-brand-secondary">Tenggat Waktu:</span>
                            <span class="font-bold {{ $task->deadline->isPast() ? 'text-rose-600' : 'text-slate-800' }}">
                                {{ $task->deadline->format('d F Y') }} ({{ $task->deadline->diffForHumans() }})
                            </span>
                        </div>
                    </div>

                    @if($task->instructions)
                        <div class="mt-3 text-xs text-slate-600 italic bg-amber-50/60 p-2.5 rounded-lg border border-amber-200/60">
                            <strong>Instruksi Bu Endang:</strong> {{ $task->instructions }}
                        </div>
                    @endif
                </div>

                <div class="pt-3 border-t border-brand-border space-y-3">
                    <div>
                        <div class="flex items-center justify-between text-xs mb-1">
                            <span class="text-brand-secondary">Progres Pengerjaan</span>
                            <span class="font-extrabold text-brand-navy">{{ $task->progress_percent }}%</span>
                        </div>
                        <div class="w-full bg-slate-100 rounded-full h-2.5 overflow-hidden">
                            <div class="bg-brand-cyan h-full rounded-full transition-all" style="width: {{ $task->progress_percent }}%"></div>
                        </div>
                    </div>

                    <a href="{{ route('worker.tasks.show', $task->id) }}" class="w-full py-2.5 px-4 bg-brand-navy hover:bg-brand-ocean text-white rounded-xl text-xs font-semibold shadow-sm transition-colors flex items-center justify-center gap-2">
                        <i data-lucide="edit-3" class="w-4 h-4"></i> Buka & Perbarui Progres
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-full py-16 text-center text-brand-secondary bg-white rounded-2xl border border-brand-border">
                <i data-lucide="check-circle-2" class="w-12 h-12 mx-auto mb-3 text-emerald-400"></i>
                <h4 class="font-heading font-bold text-slate-800">Tidak Ada Tugas Aktif</h4>
                <p class="text-xs mt-1">Saat ini belum ada tugas produksi yang diberikan oleh Bu Endang.</p>
            </div>
        @endforelse
    </div>

    @if($tasks->hasPages())
        <div class="p-4 bg-white rounded-2xl border border-brand-border shadow-sm">
            {{ $tasks->links() }}
        </div>
    @endif
</div>
@endsection

