@extends('layouts.admin')

@section('title', 'Tambah Produk Handmade Baru')
@section('header_title', 'Tambah Produk Kerajinan Rajut')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-3xl border border-brand-border p-6 sm:p-8 shadow-xs">
        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="name" class="block text-xs font-bold text-brand-navy mb-1">
                        Nama Produk Rajut <span class="text-rose-500">*</span>
                    </label>
                    <input id="name" name="name" type="text" required value="{{ old('name') }}"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-brand-border focus:border-brand-ocean text-xs outline-none"
                           placeholder="Contoh: Tas Rajut Bohemian Katun">
                </div>

                <div>
                    <label for="category_id" class="block text-xs font-bold text-brand-navy mb-1">
                        Kategori Rajut <span class="text-rose-500">*</span>
                    </label>
                    <select id="category_id" name="category_id" required
                            class="w-full px-3.5 py-2.5 rounded-xl border border-brand-border focus:border-brand-ocean text-xs outline-none bg-white">
                        <option value="">Pilih Kategori...</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="estimated_price" class="block text-xs font-bold text-brand-navy mb-1">
                        Harga Estimasi (Rp) <span class="text-rose-500">*</span>
                    </label>
                    <input id="estimated_price" name="estimated_price" type="number" required min="0" value="{{ old('estimated_price', 150000) }}"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-brand-border focus:border-brand-ocean text-xs outline-none">
                </div>

                <div>
                    <label for="estimated_days" class="block text-xs font-bold text-brand-navy mb-1">
                        Estimasi Waktu Pengerjaan (Hari) <span class="text-rose-500">*</span>
                    </label>
                    <input id="estimated_days" name="estimated_days" type="number" required min="1" value="{{ old('estimated_days', 4) }}"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-brand-border focus:border-brand-ocean text-xs outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="colors" class="block text-xs font-bold text-brand-navy mb-1">
                        Pilihan Warna (Pisahkan dengan koma)
                    </label>
                    <input id="colors" name="colors" type="text" value="{{ old('colors', 'Natural Beige, Sage Green, Dusty Rose, Navy') }}"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-brand-border focus:border-brand-ocean text-xs outline-none"
                           placeholder="Merah, Biru, Hijau, Cream...">
                </div>

                <div>
                    <label for="sizes" class="block text-xs font-bold text-brand-navy mb-1">
                        Pilihan Ukuran (Pisahkan dengan koma)
                    </label>
                    <input id="sizes" name="sizes" type="text" value="{{ old('sizes', 'Regular, Large') }}"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-brand-border focus:border-brand-ocean text-xs outline-none"
                           placeholder="Small, Medium, Large, All Size...">
                </div>
            </div>

            <div>
                <label for="description" class="block text-xs font-bold text-brand-navy mb-1">
                    Deskripsi Lengkap Produk <span class="text-rose-500">*</span>
                </label>
                <textarea id="description" name="description" rows="4" required
                          class="w-full px-3.5 py-2.5 rounded-xl border border-brand-border focus:border-brand-ocean text-xs outline-none"
                          placeholder="Jelaskan jenis benang, keunggulan rajutan, kerapian anyaman...">{{ old('description') }}</textarea>
            </div>

            <div>
                <label for="photo" class="block text-xs font-bold text-brand-navy mb-1">
                    Foto Produk (JPG/PNG, Maks. 2 MB)
                </label>
                <input id="photo" name="photo" type="file" accept="image/jpeg,image/png,image/jpg"
                       class="w-full px-3.5 py-2 rounded-xl border border-brand-border text-xs outline-none bg-gray-50">
            </div>

            <div class="flex items-center gap-6 pt-2">
                <label class="flex items-center gap-2 text-xs font-bold text-brand-navy cursor-pointer">
                    <input type="checkbox" name="is_available" value="1" checked class="rounded border-brand-border text-brand-ocean">
                    <span>Stok Bahan Tersedia</span>
                </label>

                <label class="flex items-center gap-2 text-xs font-bold text-brand-navy cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" checked class="rounded border-brand-border text-brand-ocean">
                    <span>Publikasikan Langsung ke Etalase</span>
                </label>
            </div>

            <div class="pt-4 flex items-center justify-between border-t border-gray-100">
                <a href="{{ route('admin.products.index') }}" class="px-4 py-2 rounded-xl border border-brand-border text-xs font-bold text-brand-secondary hover:bg-brand-iceblue">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-brand-ocean hover:bg-brand-navy text-white font-bold text-xs shadow-xs transition-all flex items-center gap-2">
                    <i data-lucide="check" class="w-4 h-4"></i> Simpan Produk
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

