@extends('layouts.worker')

@section('title', 'Katalog Produk Rajutan - Worker Panel')
@section('header_title', 'Katalog Produk Rajutan (Handmade)')

@section('content')
<div class="space-y-6">
    {{-- Info Card --}}
    <div class="p-4 sm:p-5 rounded-2xl bg-brand-iceblue/60 border border-brand-cyan/30 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-xl bg-brand-ocean text-white flex items-center justify-center shrink-0">
                <i data-lucide="sparkles" class="w-5 h-5"></i>
            </div>
            <div>
                <strong class="text-brand-navy block font-heading text-sm">Upload Langsung Tanpa Konfirmasi</strong>
                <span class="text-brand-secondary">Setiap produk rajut baru yang Anda unggah akan langsung aktif dan terbit di etalase toko pelanggan.</span>
            </div>
        </div>
        <a href="{{ route('worker.products.create') }}" class="px-4 py-2 rounded-xl bg-brand-ocean hover:bg-brand-navy text-white font-bold text-xs shadow-xs transition-all flex items-center gap-2 shrink-0 self-start sm:self-auto">
            <i data-lucide="plus" class="w-4 h-4"></i> + Upload Produk Baru
        </a>
    </div>

    <!-- Filter & Action Bar -->
    <div class="flex flex-col sm:flex-row items-center justify-between gap-4 bg-white p-4 sm:p-6 rounded-2xl border border-brand-border shadow-xs">
        <form action="{{ route('worker.products.index') }}" method="GET" class="flex flex-wrap items-center gap-3 w-full sm:w-auto">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama produk rajut..."
                   class="px-3.5 py-2 rounded-xl border border-brand-border text-xs outline-none focus:border-brand-ocean w-full sm:w-60">

            <select name="category_id" onchange="this.form.submit()" class="px-3 py-2 rounded-xl border border-brand-border text-xs outline-none bg-white">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>

            <select name="status" onchange="this.form.submit()" class="px-3 py-2 rounded-xl border border-brand-border text-xs outline-none bg-white">
                <option value="">Semua Status Etalase</option>
                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Tampil di Etalase</option>
                <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Disembunyikan</option>
            </select>

            <button type="submit" class="px-4 py-2 rounded-xl bg-brand-navy hover:bg-brand-ocean text-white font-bold text-xs transition-colors">
                Cari
            </button>
            @if(request()->anyFilled(['q', 'category_id', 'status']))
                <a href="{{ route('worker.products.index') }}" class="px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-semibold">
                    Reset
                </a>
            @endif
        </form>

        <a href="{{ route('worker.products.create') }}" class="px-5 py-2.5 rounded-xl bg-brand-ocean hover:bg-brand-navy text-white font-bold text-xs shadow-xs transition-all flex items-center gap-2 shrink-0">
            <i data-lucide="plus-circle" class="w-4 h-4"></i> Tambah Rajutan Baru
        </a>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center gap-2">
            <i data-lucide="check-circle" class="w-4 h-4 shrink-0 text-emerald-600"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Products Table -->
    <div class="bg-white rounded-3xl border border-brand-border overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-brand-iceblue/50 border-b border-brand-border text-brand-navy font-bold uppercase tracking-wider">
                    <tr>
                        <th class="py-3 px-4">Foto</th>
                        <th class="py-3 px-4">Nama Produk</th>
                        <th class="py-3 px-4">Kategori</th>
                        <th class="py-3 px-4">Harga Estimasi</th>
                        <th class="py-3 px-4">Pengerjaan</th>
                        <th class="py-3 px-4 text-center">Tampil di Etalase</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($products as $prod)
                        <tr class="hover:bg-brand-bg/60 transition-colors">
                            <td class="py-3 px-4">
                                @if($prod->photo_path)
                                    <img src="{{ asset($prod->photo_path) }}" alt="{{ $prod->name }}" class="w-12 h-12 rounded-xl object-cover bg-brand-iceblue border border-brand-border">
                                @else
                                    <div class="w-12 h-12 rounded-xl bg-slate-100 flex items-center justify-center text-slate-300 border border-brand-border">
                                        <i data-lucide="image" class="w-5 h-5"></i>
                                    </div>
                                @endif
                            </td>
                            <td class="py-3 px-4 font-bold text-brand-navy">
                                <span class="block">{{ $prod->name }}</span>
                                <span class="text-[10px] text-gray-400 font-normal">Slug: {{ $prod->slug }}</span>
                            </td>
                            <td class="py-3 px-4 text-brand-secondary">
                                {{ $prod->category->name ?? '-' }}
                            </td>
                            <td class="py-3 px-4 font-bold text-brand-ocean">
                                Rp {{ number_format($prod->estimated_price, 0, ',', '.') }}
                            </td>
                            <td class="py-3 px-4 text-brand-secondary">
                                ± {{ $prod->estimated_days }} hari
                            </td>
                            <td class="py-3 px-4 text-center">
                                <form action="{{ route('worker.products.toggle', $prod->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold transition-all {{ $prod->is_active ? 'bg-emerald-100 text-emerald-800 hover:bg-emerald-200' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}" title="Klik untuk mengubah tampil / sembunyikan">
                                        <span class="w-2 h-2 rounded-full {{ $prod->is_active ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
                                        {{ $prod->is_active ? 'Tampil' : 'Tersembunyi' }}
                                    </button>
                                </form>
                            </td>
                            <td class="py-3 px-4 text-right">
                                <div class="inline-flex items-center gap-1">
                                    <a href="{{ route('worker.products.edit', $prod->id) }}" class="p-2 text-brand-ocean hover:bg-brand-iceblue rounded-lg transition-colors" title="Edit Produk">
                                        <i data-lucide="edit-3" class="w-4 h-4"></i>
                                    </a>
                                    <form action="{{ route('worker.products.destroy', $prod->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk {{ $prod->name }}?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 text-rose-500 hover:bg-rose-50 rounded-lg transition-colors" title="Hapus Produk">
                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-gray-400">
                                Tidak ada produk rajutan yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($products->hasPages())
            <div class="p-4 border-t border-brand-border">
                {{ $products->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
