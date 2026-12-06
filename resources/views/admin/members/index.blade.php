@extends('layouts.admin')

@section('title', 'Manajemen Member - SY Handmade')
@section('page-title', 'Manajemen Member')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-heading font-bold text-brand-navy">Daftar Member Terdaftar</h2>
            <p class="text-xs text-brand-secondary mt-1">Pelanggan yang telah membuat akun melalui website atau Google OAuth.</p>
        </div>
        <form method="GET" action="{{ route('admin.members.index') }}" class="flex items-center gap-2">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama, email, nomor HP..." class="px-3.5 py-2 rounded-xl border border-brand-border text-xs focus:ring-2 focus:ring-brand-cyan/20 w-64">
            <button type="submit" class="px-3.5 py-2 rounded-xl bg-brand-navy text-white text-xs font-semibold hover:bg-brand-ocean transition-colors">
                Cari
            </button>
        </form>
    </div>

    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-xl text-emerald-800 text-sm flex items-center gap-2">
            <i data-lucide="check-circle" class="w-5 h-5 flex-shrink-0 text-emerald-600"></i>
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-brand-border shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-brand-bg/60 border-b border-brand-border text-xs uppercase tracking-wider text-brand-secondary font-semibold">
                    <tr>
                        <th class="py-3.5 px-4">Member</th>
                        <th class="py-3.5 px-4">Kontak</th>
                        <th class="py-3.5 px-4 text-center">Registrasi Via</th>
                        <th class="py-3.5 px-4 text-center">Jumlah Pesanan</th>
                        <th class="py-3.5 px-4 text-center">Status</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-brand-border">
                    @forelse($members as $member)
                        <tr class="hover:bg-brand-bg/30 transition-colors">
                            <td class="py-4 px-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-brand-cyan/20 text-brand-navy flex items-center justify-center font-bold text-sm flex-shrink-0 overflow-hidden">
                                        @if($member->hasProfilePhoto())
                                            <img src="{{ route('profile.photo', $member->id) }}" alt="{{ $member->name }}" class="w-full h-full object-cover">
                                        @else
                                            {{ strtoupper(substr($member->name, 0, 2)) }}
                                        @endif
                                    </div>
                                    <div>
                                        <div class="font-semibold text-brand-navy">{{ $member->name }}</div>
                                        <div class="text-xs text-brand-secondary">Bergabung: {{ $member->created_at->format('d M Y') }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-4">
                                <div class="text-xs text-slate-800 font-medium">{{ $member->email }}</div>
                                <div class="text-xs text-brand-cyan font-medium flex items-center gap-1 mt-0.5">
                                    <i data-lucide="phone" class="w-3 h-3"></i> {{ $member->phone ?? 'Belum isi no. HP' }}
                                </div>
                            </td>
                            <td class="py-4 px-4 text-center">
                                @if($member->google_id)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-red-50 text-red-700 border border-red-200">
                                        Google
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">
                                        Email
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-center">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-cyan-50 text-cyan-700">
                                    {{ $member->orders_count ?? 0 }} Pesanan
                                </span>
                            </td>
                            <td class="py-4 px-4 text-center">
                                @if($member->is_active)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span> Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-600"></span> Dinonaktifkan
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    <form action="{{ route('admin.members.toggle', $member->id) }}" method="POST" class="inline" onsubmit="return confirm('Ubah status aktif member ini?');">
                                        @csrf
                                        <button type="submit" class="px-2.5 py-1.5 rounded-lg text-xs font-semibold {{ $member->is_active ? 'bg-amber-50 hover:bg-amber-100 text-amber-700' : 'bg-emerald-50 hover:bg-emerald-100 text-emerald-700' }} transition-colors">
                                            {{ $member->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>

                                    <form action="{{ route('admin.members.destroy', $member->id) }}" method="POST" class="inline" onsubmit="return confirm('PERINGATAN: Apakah Anda yakin ingin MENGHAPUS PERMANEN akun member {{ $member->name }} ({{ $member->email }})? Tindakan ini tidak dapat dibatalkan.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 transition-colors" title="Hapus Akun Member">
                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-brand-secondary">
                                Tidak ada data member yang sesuai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($members->hasPages())
            <div class="p-4 border-t border-brand-border">
                {{ $members->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

