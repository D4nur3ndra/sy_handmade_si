@extends('layouts.admin')

@section('title', 'Detail Tugas Produksi: ' . $task->title . ' - SY Handmade')
@section('page-title', 'Detail Tugas Produksi')

@section('content')
<div class="space-y-6">
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.tasks.index') }}" class="p-2 rounded-xl bg-white border border-brand-border text-brand-secondary hover:text-brand-navy transition-colors">
            <i data-lucide="arrow-left" class="w-5 h-5"></i>
        </a>
        <div>
            <h2 class="text-xl font-heading font-bold text-brand-navy">Detail Tugas: {{ $task->title }}</h2>
            <p class="text-xs text-brand-secondary">Informasi spesifikasi produksi, alur progres, dan opsi reassign pekerja.</p>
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
        {{-- Kolom Kiri: Detail Tugas & Timeline Log --}}
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-2xl border border-brand-border shadow-sm p-6 space-y-4">
                <div class="flex items-center justify-between border-b border-brand-border pb-4">
                    <div>
                        <span class="text-xs text-brand-secondary uppercase tracking-wider block font-semibold">Tugas Produksi</span>
                        <h3 class="font-heading font-bold text-lg text-brand-navy mt-0.5">{{ $task->title }}</h3>
                    </div>
                    @php
                        $statusBadge = [
                            'ASSIGNED' => 'bg-slate-100 text-slate-700',
                            'IN_PROGRESS' => 'bg-cyan-100 text-cyan-800',
                            'COMPLETED' => 'bg-emerald-100 text-emerald-800',
                        ];
                    @endphp
                    <span class="px-3 py-1 rounded-full text-xs font-bold {{ $statusBadge[$task->status] ?? 'bg-slate-100' }}">
                        {{ $task->status }}
                    </span>
                </div>

                {{-- Progres Saat Ini --}}
                <div class="p-4 bg-brand-bg/50 rounded-xl border border-brand-border/70 space-y-2">
                    <div class="flex items-center justify-between text-xs">
                        <span class="font-semibold text-brand-navy">Progres Pengerjaan Saat Ini</span>
                        <span class="font-extrabold text-brand-ocean text-sm">{{ $task->progress_percent }}%</span>
                    </div>
                    <div class="w-full bg-white rounded-full h-3 overflow-hidden border border-brand-border">
                        <div class="bg-brand-cyan h-full rounded-full transition-all" style="width: {{ $task->progress_percent }}%"></div>
                    </div>
                    @if($task->progress_notes)
                        <div class="text-xs text-slate-600 italic mt-1">Catatan Pekerja: "{{ $task->progress_notes }}"</div>
                    @endif
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs pt-2">
                    <div>
                        <span class="text-brand-secondary block">Pesanan Terkait:</span>
                        <a href="{{ route('admin.orders.show', $task->order_id) }}" class="font-semibold text-brand-cyan hover:underline text-sm">
                            #{{ $task->order->order_number ?? '-' }}
                        </a>
                        <div class="text-slate-500 mt-0.5">Pelanggan: {{ $task->order->customer_name ?? '-' }}</div>
                    </div>
                    <div>
                        <span class="text-brand-secondary block">Item Spesifik:</span>
                        <span class="font-semibold text-slate-800 text-sm">{{ $task->orderItem->item_name ?? 'Item umum' }}</span>
                        @if($task->orderItem)
                            <div class="text-slate-500 mt-0.5">Jumlah: {{ $task->orderItem->quantity }} pcs</div>
                        @endif
                    </div>
                    <div>
                        <span class="text-brand-secondary block">Tenggat Waktu (Deadline):</span>
                        <span class="font-semibold text-sm {{ $task->deadline->isPast() && $task->status !== 'COMPLETED' ? 'text-rose-600' : 'text-slate-800' }}">
                            {{ $task->deadline->format('d F Y') }}
                        </span>
                    </div>
                    <div>
                        <span class="text-brand-secondary block">Instruksi Khusus dari Bu Endang:</span>
                        <div class="p-2 bg-slate-50 rounded-lg text-slate-700 italic mt-1">
                            {{ $task->instructions ?? 'Tidak ada instruksi khusus.' }}
                        </div>
                    </div>
                </div>
            </div>

            {{-- Log Riwayat Progres Pekerja --}}
            <div class="bg-white rounded-2xl border border-brand-border shadow-sm p-6 space-y-4">
                <h4 class="font-heading font-bold text-brand-navy text-sm uppercase tracking-wider flex items-center gap-2">
                    <i data-lucide="history" class="w-4 h-4 text-brand-cyan"></i>
                    Riwayat Aktivitas & Pembaruan Progres
                </h4>

                <div class="space-y-3">
                    @forelse($task->logs as $log)
                        <div class="p-3 bg-brand-bg/40 rounded-xl border border-brand-border/60 flex items-start gap-3">
                            <div class="w-8 h-8 rounded-full bg-brand-cyan/20 text-brand-navy flex items-center justify-center font-bold text-xs flex-shrink-0 mt-0.5">
                                <i data-lucide="check" class="w-4 h-4 text-brand-ocean"></i>
                            </div>
                            <div class="flex-1 text-xs">
                                <div class="flex items-center justify-between">
                                    <span class="font-semibold text-brand-navy">{{ $log->user->name ?? 'Sistem' }}</span>
                                    <span class="text-[10px] text-slate-400">{{ $log->created_at->format('d M Y, H:i') }} WIB</span>
                                </div>
                                <div class="text-slate-700 mt-1 font-medium">{{ $log->notes }}</div>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-brand-secondary italic text-center py-4">Belum ada riwayat aktivitas pada tugas ini.</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Form Reassign Pekerja --}}
        <div class="space-y-6">
            <div class="bg-white rounded-2xl border border-brand-border shadow-sm p-6 space-y-4">
                <h4 class="font-heading font-bold text-brand-navy flex items-center gap-2">
                    <i data-lucide="user-check" class="w-4 h-4 text-brand-ocean"></i>
                    Pekerja Saat Ini
                </h4>

                <div class="p-3 bg-brand-bg rounded-xl flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-brand-ocean text-white flex items-center justify-center font-bold text-sm">
                        {{ strtoupper(substr($task->worker->name ?? 'NA', 0, 2)) }}
                    </div>
                    <div>
                        <div class="font-semibold text-brand-navy text-sm">{{ $task->worker->name ?? 'Belum Ditugaskan' }}</div>
                        <div class="text-xs text-brand-secondary">{{ $task->worker->phone ?? $task->worker->email }}</div>
                    </div>
                </div>

                <hr class="border-brand-border">

                <h4 class="font-heading font-semibold text-brand-navy text-xs uppercase tracking-wider">Alihkan Tugas (Reassign)</h4>
                <p class="text-[11px] text-brand-secondary">Pindahkan penugasan ini ke pekerja lain jika staf berhalangan atau kuota penuh.</p>

                <form action="{{ route('admin.tasks.reassign', $task->id) }}" method="POST" class="space-y-3">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-brand-navy mb-1">Pilih Pekerja Baru *</label>
                        <select name="worker_id" required class="w-full px-3 py-2 rounded-xl border border-brand-border text-xs focus:ring-2 focus:ring-brand-cyan/20">
                            @foreach($workers as $worker)
                                <option value="{{ $worker->id }}" {{ $task->worker_id === $worker->id ? 'selected' : '' }}>
                                    {{ $worker->name }} ({{ $worker->phone ?? $worker->email }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-brand-navy mb-1">Alasan / Catatan Reassign</label>
                        <textarea name="notes" rows="2" placeholder="Alasan pengalihan tugas..." class="w-full px-3 py-2 rounded-xl border border-brand-border text-xs"></textarea>
                    </div>

                    <button type="submit" class="w-full py-2.5 px-4 bg-brand-navy hover:bg-brand-ocean text-white rounded-xl text-xs font-semibold shadow-sm transition-colors flex items-center justify-center gap-2">
                        <i data-lucide="refresh-cw" class="w-4 h-4"></i> Simpan Reassign
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

