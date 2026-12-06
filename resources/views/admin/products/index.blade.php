@extends('layouts.admin')

@section('title', 'Kelola Produk Handmade - Admin')
@section('header_title', 'Katalog Kerajinan Rajut Handmade')

@section('content')
<div class="space-y-6">
    <!-- Top Action Bar -->
    <div class="flex flex-col sm:flex-row items-center justify-between gap-4 bg-white p-4 sm:p-6 rounded-2xl border border-brand-border shadow-xs">
        <form action="{{ route('admin.products.index') }}" method="GET" class="flex flex-wrap items-center gap-3 w-full sm:w-auto">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama rajut..."
                   class="px-3.5 py-2 rounded-xl border border-brand-border text-xs outline-none focus:border-brand-ocean w-full sm:w-60">

            <select name="category_id" onchange="this.form.submit()" class="px-3 py-2 rounded-xl border border-brand-border text-xs outline-none bg-white">
                <option value="">Semua Kategori Rajut</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>

            <button type="submit" class="px-4 py-2 rounded-xl bg-brand-navy hover:bg-brand-ocean text-white font-bold text-xs transition-colors">
                Filter
            </button>
        </form>

        <a href="{{ route('admin.products.create') }}" class="px-5 py-2.5 rounded-xl bg-brand-ocean hover:bg-brand-navy text-white font-bold text-xs shadow-xs transition-all flex items-center gap-2 shrink-0">
            <i data-lucide="plus-circle" class="w-4 h-4"></i> Tambah Produk Rajut
        </a>
    </div>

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
                        <th class="py-3 px-4">Estimasi Hari</th>
                        <th class="py-3 px-4">Ketersediaan</th>
                        <th class="py-3 px-4">Status Etalase</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($products as $prod)
                        <tr class="hover:bg-brand-bg/60 transition-colors">
                            <td class="py-3 px-4">
                                <img src="{{ $prod->photo_url }}" alt="{{ $prod->name }}" class="w-12 h-12 rounded-xl object-cover bg-brand-iceblue border border-brand-border">
                            </td>
                            <td class="py-3 px-4 font-bold text-brand-navy">
                                <span class="block">{{ $prod->name }}</span>
                                <span class="text-[10px] text-gray-400 font-normal">Slug: {{ $prod->slug }}</span>
                            </td>
                            <td class="py-3 px-4 text-brand-secondary">
                                {{ $prod->category->name }}
                            </td>
                            <td class="py-3 px-4 font-bold text-brand-ocean">
                                {{ $prod->formatted_price }}
                            </td>
                            <td class="py-3 px-4 text-slate-600">
                                ~{{ $prod->estimated_days }} hari
                            </td>
                            <td class="py-3 px-4">
                                <span class="inline-block px-2 py-0.5 rounded-full text-[10px] font-bold {{ $prod->is_available ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-600' }}">
                                    {{ $prod->is_available ? 'Tersedia' : 'Kosong' }}
                                </span>
                            </td>
                            <td class="py-3 px-4">
                                <form action="{{ route('admin.products.toggle', $prod->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="px-2.5 py-1 rounded-full text-[10px] font-bold transition-all {{ $prod->is_active ? 'bg-emerald-100 text-emerald-800 hover:bg-emerald-200' : 'bg-rose-100 text-rose-800 hover:bg-rose-200' }}">
                                        {{ $prod->is_active ? 'Aktif di Etalase' : 'Nonaktif (Disembunyikan)' }}
                                    </button>
                                </form>
                            </td>
                            <td class="py-3 px-4 text-right">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route('admin.products.edit', $prod->id) }}" class="p-1.5 rounded-lg text-brand-ocean hover:bg-brand-iceblue" title="Edit">
                                        <i data-lucide="edit-3" class="w-4 h-4"></i>
                                    </a>
                                    <form action="{{ route('admin.products.destroy', $prod->id) }}" method="POST" onsubmit="return confirm('Hapus produk ini dari katalog?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 rounded-lg text-rose-500 hover:bg-rose-50" title="Hapus">
                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-8 text-center text-gray-400">Belum ada produk rajutan dalam katalog</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-gray-100">
            {{ $products->links() }}
        </div>
    </div>
</div>
@endsection

