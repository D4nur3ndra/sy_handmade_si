@extends('layouts.worker')

@section('title', 'Riwayat Tugas Selesai - SY Handmade')
@section('page-title', 'Riwayat Tugas Produksi')

@section('content')
<div class="space-y-6">
    <div class="flex items-center gap-3">
        <a href="{{ route('worker.tasks.index') }}" class="p-2 rounded-xl bg-white border border-brand-border text-brand-secondary hover:text-brand-navy transition-colors">
            <i data-lucide="arrow-left" class="w-5 h-5"></i>
        </a>
        <div>
            <h2 class="text-xl font-heading font-bold text-brand-navy">Riwayat Tugas yang Telah Diselesaikan</h2>
            <p class="text-xs text-brand-secondary">Daftar seluruh tugas produksi yang berhasil kamu selesaikan 100%.</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-brand-border shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-brand-bg/60 border-b border-brand-border text-xs uppercase tracking-wider text-brand-secondary font-semibold">
                    <tr>
                        <th class="py-3.5 px-4">Judul Tugas</th>
                        <th class="py-3.5 px-4">Pesanan</th>
                        <th class="py-3.5 px-4">Target Item</th>
                        <th class="py-3.5 px-4">Tanggal Selesai</th>
                        <th class="py-3.5 px-4 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-brand-border">
                    @forelse($tasks as $task)
                        <tr class="hover:bg-brand-bg/30 transition-colors">
                            <td class="py-4 px-4 font-semibold text-brand-navy">
                                {{ $task->title }}
                                @if($task->progress_notes)
                                    <div class="text-xs text-slate-500 font-normal italic mt-0.5">{{ $task->progress_notes }}</div>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-xs">
                                <span class="font-medium text-brand-cyan">#{{ $task->order->order_number ?? '-' }}</span>
                                <div class="text-slate-500">{{ $task->order->customer_name ?? '-' }}</div>
                            </td>
                            <td class="py-4 px-4 text-xs font-medium text-slate-800">
                                {{ $task->orderItem->item_name ?? 'Produksi umum' }}
                                @if($task->orderItem)
                                    <span class="text-brand-secondary block text-[11px]">Qty: {{ $task->orderItem->quantity }} pcs</span>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-xs text-slate-700">
                                {{ $task->completed_at ? $task->completed_at->format('d M Y, H:i') : $task->updated_at->format('d M Y') }}
                            </td>
                            <td class="py-4 px-4 text-center">
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    <i data-lucide="check" class="w-3.5 h-3.5"></i> Selesai
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-brand-secondary">
                                <i data-lucide="inbox" class="w-10 h-10 mx-auto mb-2 text-slate-300"></i>
                                <p>Belum ada riwayat tugas yang selesai.</p>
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

