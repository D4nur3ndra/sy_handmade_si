@extends('layouts.admin')

@section('title', 'Manajemen Pekerja - SY Handmade')
@section('page-title', 'Manajemen Pekerja')

@section('content')
<div class="space-y-6">
    {{-- Header & Tombol Tambah --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-heading font-bold text-brand-navy">Daftar Pekerja (Produksi & Pengrajin)</h2>
            <p class="text-xs text-brand-secondary mt-1">Kelola akun pekerja, penugasan tugas produksi, dan pengajuan katalog produk.</p>
        </div>
        <a href="{{ route('admin.workers.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-brand-cyan hover:bg-brand-ocean text-white rounded-xl text-sm font-semibold shadow-sm transition-colors self-start sm:self-auto">
            <i data-lucide="user-plus" class="w-4 h-4"></i> Tambah Pekerja Baru
        </a>
    </div>

    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-xl text-emerald-800 text-sm flex items-center gap-2">
            <i data-lucide="check-circle" class="w-5 h-5 flex-shrink-0 text-emerald-600"></i>
            {{ session('success') }}
        </div>
    @endif

    {{-- Tabel Pekerja --}}
    <div class="bg-white rounded-2xl border border-brand-border shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-brand-bg/60 border-b border-brand-border text-xs uppercase tracking-wider text-brand-secondary font-semibold">
                    <tr>
                        <th class="py-3.5 px-4">Pekerja</th>
                        <th class="py-3.5 px-4">Kontak</th>
                        <th class="py-3.5 px-4 text-center">Status</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-brand-border">
                    @forelse($workers as $worker)
                        <tr class="hover:bg-brand-bg/30 transition-colors">
                            <td class="py-4 px-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-brand-ocean text-white flex items-center justify-center font-bold text-sm shadow-sm flex-shrink-0 overflow-hidden">
                                        @if($worker->hasProfilePhoto())
                                            <img src="{{ route('profile.photo', $worker->id) }}" alt="{{ $worker->name }}" class="w-full h-full object-cover">
                                        @else
                                            {{ strtoupper(substr($worker->name, 0, 2)) }}
                                        @endif
                                    </div>
                                    <div>
                                        <div class="font-semibold text-brand-navy">{{ $worker->name }}</div>
                                        <div class="text-xs text-brand-secondary">Bergabung: {{ $worker->created_at->format('d M Y') }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-4">
                                <div class="text-xs text-slate-800 font-medium">{{ $worker->email }}</div>
                                <div class="text-xs text-brand-cyan font-medium flex items-center gap-1 mt-0.5">
                                    <i data-lucide="phone" class="w-3 h-3"></i> {{ $worker->phone ?? '-' }}
                                </div>
                            </td>
                            <td class="py-4 px-4 text-center">
                                @if($worker->is_active)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span> Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-600"></span> Nonaktif
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.workers.edit', $worker->id) }}" class="p-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 transition-colors" title="Edit Pekerja">
                                        <i data-lucide="edit" class="w-4 h-4"></i>
                                    </a>
                                    <form action="{{ route('admin.workers.toggle', $worker->id) }}" method="POST" class="inline" onsubmit="return confirm('Ubah status aktif pekerja ini?');">
                                        @csrf
                                        <button type="submit" class="p-2 rounded-lg {{ $worker->is_active ? 'bg-amber-50 hover:bg-amber-100 text-amber-700' : 'bg-emerald-50 hover:bg-emerald-100 text-emerald-700' }} transition-colors" title="{{ $worker->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                                            <i data-lucide="{{ $worker->is_active ? 'user-x' : 'user-check' }}" class="w-4 h-4"></i>
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.workers.destroy', $worker->id) }}" method="POST" class="inline" onsubmit="return confirm('PERINGATAN: Apakah Anda yakin ingin MENGHAPUS PERMANEN akun pekerja {{ $worker->name }} ({{ $worker->email }})? Tindakan ini tidak dapat dibatalkan.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 transition-colors" title="Hapus Akun Pekerja">
                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-brand-secondary">
                                Belum ada akun pekerja. Klik <strong>Tambah Pekerja Baru</strong> untuk menambahkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($workers->hasPages())
            <div class="p-4 border-t border-brand-border">
                {{ $workers->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

