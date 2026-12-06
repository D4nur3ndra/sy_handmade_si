@extends('layouts.worker')

@section('title', 'Detail & Update Tugas: ' . $task->title . ' - SY Handmade')
@section('page-title', 'Pembaruan Progres Tugas')

@section('content')
<div class="space-y-6" x-data="{ currentPercent: {{ $task->progress_percent }} }">
    <div class="flex items-center gap-3">
        <a href="{{ route('worker.tasks.index') }}" class="p-2 rounded-xl bg-white border border-brand-border text-brand-secondary hover:text-brand-navy transition-colors">
            <i data-lucide="arrow-left" class="w-5 h-5"></i>
        </a>
        <div>
            <h2 class="text-xl font-heading font-bold text-brand-navy">Tugas: {{ $task->title }}</h2>
            <p class="text-xs text-brand-secondary">Laporkan persentase progres dan catatan hasil produksi kepada Bu Endang.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-xl text-emerald-800 text-sm flex items-center gap-2">
            <i data-lucide="check-circle" class="w-5 h-5 flex-shrink-0 text-emerald-600"></i>
            {{ session('success') }}
        </div>
    @endif
    @if($errors->any())
        <div class="p-4 bg-rose-50 border border-rose-200 rounded-xl text-rose-800 text-sm">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Kolom Kiri: Form Update Progres Pengerjaan --}}
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-2xl border border-brand-border shadow-sm p-6 space-y-5">
                <div class="flex items-center justify-between border-b border-brand-border pb-3">
                    <h3 class="font-heading font-bold text-brand-navy flex items-center gap-2">
                        <i data-lucide="sliders" class="w-5 h-5 text-brand-cyan"></i>
                        Form Lapor Progres Pengerjaan
                    </h3>
                    <span class="text-xs font-bold text-brand-ocean bg-brand-iceblue/50 px-3 py-1 rounded-full">
                        Status Saat Ini: {{ $task->status }}
                    </span>
                </div>

                <form action="{{ route('worker.tasks.progress', $task->id) }}" method="POST" class="space-y-5">
                    @csrf

                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <label class="text-xs font-semibold text-brand-navy">Persentase Selesai:</label>
                            <span class="text-lg font-extrabold text-brand-ocean" x-text="currentPercent + '%'"></span>
                        </div>
                        <input type="range" name="progress_percent" min="0" max="100" step="5" x-model.number="currentPercent" class="w-full accent-brand-cyan h-2 bg-slate-200 rounded-lg cursor-pointer">
                        <div class="flex justify-between text-[10px] text-brand-secondary mt-1">
                            <span>0% (Belum mulai)</span>
                            <span>25%</span>
                            <span>50% (Separuh jalan)</span>
                            <span>75%</span>
                            <span>100% (Selesai penuh)</span>
                        </div>
                        <template x-if="currentPercent == 100">
                            <div class="mt-2 p-2.5 bg-emerald-50 border border-emerald-200 rounded-lg text-emerald-800 text-xs font-semibold flex items-center gap-2">
                                <i data-lucide="check-circle" class="w-4 h-4 text-emerald-600"></i>
                                Memilih 100% akan menandai tugas ini SELESAI dan mengirim notifikasi langsung ke Bu Endang!
                            </div>
                        </template>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-brand-navy mb-1.5">Catatan Perkembangan / Kendala *</label>
                        <textarea name="progress_notes" rows="3" required placeholder="Contoh: Sudah selesai merajut 8 tas dari target 10 pcs. Tinggal memasang ritsleting dan label SY..." class="w-full px-3.5 py-2.5 rounded-xl border border-brand-border text-xs focus:ring-2 focus:ring-brand-cyan/20">{{ old('progress_notes', $task->progress_notes) }}</textarea>
                    </div>

                    <div class="flex justify-end pt-2">
                        <button type="submit" class="px-5 py-2.5 bg-brand-navy hover:bg-brand-ocean text-white rounded-xl text-xs font-semibold shadow-sm transition-colors flex items-center gap-2">
                            <i data-lucide="save" class="w-4 h-4"></i> Simpan & Kirim Laporan
                        </button>
                    </div>
                </form>
            </div>

            {{-- Riwayat Aktivitas Tugas Ini --}}
            <div class="bg-white rounded-2xl border border-brand-border shadow-sm p-6 space-y-4">
                <h4 class="font-heading font-bold text-brand-navy text-sm uppercase tracking-wider flex items-center gap-2">
                    <i data-lucide="clock" class="w-4 h-4 text-brand-cyan"></i>
                    Riwayat Laporan Sebelumnya
                </h4>

                <div class="space-y-3">
                    @forelse($task->logs as $log)
                        <div class="p-3 bg-brand-bg/40 rounded-xl border border-brand-border/60 text-xs">
                            <div class="flex items-center justify-between text-slate-500">
                                <span class="font-semibold text-brand-navy">{{ $log->user->name ?? 'Saya' }}</span>
                                <span class="text-[10px]">{{ $log->created_at->format('d M Y, H:i') }} WIB</span>
                            </div>
                            <div class="mt-1 text-slate-700 font-medium">{{ $log->notes }}</div>
                        </div>
                    @empty
                        <p class="text-xs text-brand-secondary italic text-center py-4">Belum ada riwayat update.</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Rincian Instruksi & Target --}}
        <div class="space-y-6">
            <div class="bg-white rounded-2xl border border-brand-border shadow-sm p-6 space-y-4">
                <h4 class="font-heading font-bold text-brand-navy text-sm uppercase tracking-wider flex items-center gap-2">
                    <i data-lucide="info" class="w-4 h-4 text-brand-ocean"></i>
                    Spesifikasi Tugas
                </h4>

                <div class="space-y-3 text-xs">
                    <div>
                        <span class="text-brand-secondary block">Pesanan Induk:</span>
                        <span class="font-semibold text-brand-navy text-sm">#{{ $task->order->order_number ?? '-' }}</span>
                        <div class="text-slate-500 mt-0.5">Pelanggan: {{ $task->order->customer_name ?? '-' }}</div>
                    </div>

                    <div>
                        <span class="text-brand-secondary block">Item yang Dikerjakan:</span>
                        <span class="font-semibold text-slate-900">{{ $task->orderItem->item_name ?? 'Item umum' }}</span>
                        @if($task->orderItem)
                            <div class="text-brand-cyan font-bold mt-0.5">Target: {{ $task->orderItem->quantity }} pcs</div>
                        @endif
                    </div>

                    <div>
                        <span class="text-brand-secondary block">Tenggat Waktu Selesai (Deadline):</span>
                        <span class="font-bold text-sm {{ $task->deadline->isPast() ? 'text-rose-600' : 'text-slate-800' }}">
                            {{ $task->deadline->format('d F Y') }}
                        </span>
                    </div>

                    <div>
                        <span class="text-brand-secondary block">Instruksi Khusus dari Bu Endang:</span>
                        <div class="p-3 bg-amber-50 rounded-xl border border-amber-200 text-slate-700 italic mt-1 leading-relaxed">
                            {{ $task->instructions ?? 'Ikuti standar kualitas bahan dan kebersihan terbaik SY Handmade.' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

