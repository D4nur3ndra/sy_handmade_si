@extends('layouts.admin')

@section('title', 'Tugas Pekerja - SY Handmade')
@section('page-title', 'Tugas Pekerja Produksi')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-heading font-bold text-brand-navy">Monitoring Tugas Pekerja</h2>
            <p class="text-xs text-brand-secondary mt-1">Pantau progres pengerjaan pesanan rajutan handmade dan catering oleh para staf.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-xl text-emerald-800 text-sm flex items-center gap-2">
            <i data-lucide="check-circle" class="w-5 h-5 flex-shrink-0 text-emerald-600"></i>
            {{ session('success') }}
        </div>
    @endif

    {{-- Filter Bar --}}
    <div class="bg-white rounded-2xl border border-brand-border shadow-sm p-4">
        <form method="GET" action="{{ route('admin.tasks.index') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div>
                <label class="block text-[11px] font-semibold text-brand-secondary mb-1">Status Pengerjaan</label>
                <select name="status" class="w-full px-3 py-2 rounded-xl border border-brand-border text-xs focus:ring-2 focus:ring-brand-cyan/20">
                    <option value="">Semua Status</option>
                    <option value="ASSIGNED" {{ request('status') === 'ASSIGNED' ? 'selected' : '' }}>Ditugaskan (Belum Mulai)</option>
                    <option value="IN_PROGRESS" {{ request('status') === 'IN_PROGRESS' ? 'selected' : '' }}>Sedang Dikerjakan</option>
                    <option value="COMPLETED" {{ request('status') === 'COMPLETED' ? 'selected' : '' }}>Selesai</option>
                </select>
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-brand-secondary mb-1">Filter Pekerja</label>
                <select name="worker_id" class="w-full px-3 py-2 rounded-xl border border-brand-border text-xs focus:ring-2 focus:ring-brand-cyan/20">
                    <option value="">Semua Pekerja</option>
                    @foreach($workers as $w)
                        <option value="{{ $w->id }}" {{ request('worker_id') == $w->id ? 'selected' : '' }}>{{ $w->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 py-2 px-3 bg-brand-navy hover:bg-brand-ocean text-white rounded-xl text-xs font-semibold transition-colors">
                    Filter Tugas
                </button>
                <a href="{{ route('admin.tasks.index') }}" class="py-2 px-3 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-semibold transition-colors">
                    Reset
                </a>
            </div>
        </form>
    </div>

    {{-- Tabel Tugas --}}
    <div class="bg-white rounded-2xl border border-brand-border shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-brand-bg/60 border-b border-brand-border text-xs uppercase tracking-wider text-brand-secondary font-semibold">
                    <tr>
                        <th class="py-3.5 px-4">Judul Tugas & Pesanan</th>
                        <th class="py-3.5 px-4">Pekerja Ditugaskan</th>
                        <th class="py-3.5 px-4">Tenggat Waktu</th>
                        <th class="py-3.5 px-4">Progres</th>
                        <th class="py-3.5 px-4 text-center">Status</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-brand-border">
                    @forelse($tasks as $task)
                        <tr class="hover:bg-brand-bg/30 transition-colors">
                            <td class="py-4 px-4">
                                <div class="font-semibold text-brand-navy">{{ $task->title }}</div>
                                <div class="text-xs text-brand-secondary mt-0.5">
                                    Pesanan: <a href="{{ route('admin.orders.show', $task->order_id) }}" class="text-brand-cyan font-medium hover:underline">#{{ $task->order->order_number ?? '-' }}</a>
                                    &bull; Item: {{ $task->orderItem->item_name ?? 'Item umum' }}
                                </div>
                            </td>
                            <td class="py-4 px-4">
                                <div class="font-medium text-slate-900">{{ $task->worker->name ?? 'Belum Ditugaskan' }}</div>
                                <div class="text-xs text-slate-500">{{ $task->worker->phone ?? '' }}</div>
                            </td>
                            <td class="py-4 px-4 text-xs">
                                <div class="{{ $task->deadline->isPast() && $task->status !== 'COMPLETED' ? 'text-rose-600 font-bold' : 'text-slate-700' }}">
                                    {{ $task->deadline->format('d M Y') }}
                                </div>
                                <span class="text-[10px] text-slate-400">
                                    {{ $task->deadline->diffForHumans() }}
                                </span>
                            </td>
                            <td class="py-4 px-4 w-44">
                                <div class="space-y-1">
                                    <div class="flex items-center justify-between text-xs">
                                        <span class="font-semibold text-slate-700">{{ $task->progress_percent }}%</span>
                                        @if($task->progress_notes)
                                            <span class="text-[10px] text-slate-400 truncate max-w-[100px]" title="{{ $task->progress_notes }}">{{ $task->progress_notes }}</span>
                                        @endif
                                    </div>
                                    <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                                        <div class="bg-brand-cyan h-full rounded-full transition-all" style="width: {{ $task->progress_percent }}%"></div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-4 text-center">
                                @php
                                    $statusBadge = [
                                        'ASSIGNED' => 'bg-slate-100 text-slate-700 border-slate-200',
                                        'IN_PROGRESS' => 'bg-cyan-50 text-cyan-800 border-cyan-200',
                                        'COMPLETED' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                                    ];
                                    $statusText = [
                                        'ASSIGNED' => 'Ditugaskan',
                                        'IN_PROGRESS' => 'Sedang Dibuat',
                                        'COMPLETED' => 'Selesai',
                                    ];
                                @endphp
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold border {{ $statusBadge[$task->status] ?? 'bg-slate-100' }}">
                                    {{ $statusText[$task->status] ?? $task->status }}
                                </span>
                            </td>
                            <td class="py-4 px-4 text-right">
                                <a href="{{ route('admin.tasks.show', $task->id) }}" class="inline-flex items-center gap-1 px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-xs font-semibold transition-colors">
                                    Detail & Reassign
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-brand-secondary">
                                Tidak ada data tugas pengerjaan yang sesuai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($tasks->hasPages())
            <div class="p-4 border-t border-brand-border">
                {{ $tasks->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

