@extends('layouts.admin')

@section('title', 'Tambah Menu Snack Catering')
@section('header_title', 'Tambah Menu Snack Baru')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-3xl border border-brand-border p-6 sm:p-8 shadow-xs">
        <form action="{{ route('admin.snacks.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="name" class="block text-xs font-bold text-brand-navy mb-1">
                        Nama Menu Snack <span class="text-rose-500">*</span>
                    </label>
                    <input id="name" name="name" type="text" required value="{{ old('name') }}"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-brand-border focus:border-brand-ocean text-xs outline-none"
                           placeholder="Contoh: Risoles Rogout Ayam Sayur">
                </div>

                <div>
                    <label for="category_id" class="block text-xs font-bold text-brand-navy mb-1">
                        Kategori Snack <span class="text-rose-500">*</span>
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
                        Harga per Satuan (Rp/pcs) <span class="text-rose-500">*</span>
                    </label>
                    <input id="estimated_price" name="estimated_price" type="number" required min="0" value="{{ old('estimated_price', 3500) }}"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-brand-border focus:border-brand-ocean text-xs outline-none">
                </div>

                <div>
                    <label for="min_quantity" class="block text-xs font-bold text-brand-navy mb-1">
                        Minimal Pemesanan (pcs) <span class="text-rose-500">*</span>
                    </label>
                    <input id="min_quantity" name="min_quantity" type="number" required min="1" value="{{ old('min_quantity', 20) }}"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-brand-border focus:border-brand-ocean text-xs outline-none">
                    <p class="text-[10px] text-gray-400 mt-1">Sistem otomatis memvalidasi jumlah ini di keranjang belanja</p>
                </div>
            </div>

            <div>
                <label for="description" class="block text-xs font-bold text-brand-navy mb-1">
                    Deskripsi Lengkap & Isian Snack <span class="text-rose-500">*</span>
                </label>
                <textarea id="description" name="description" rows="4" required
                          class="w-full px-3.5 py-2.5 rounded-xl border border-brand-border focus:border-brand-ocean text-xs outline-none"
                          placeholder="Jelaskan cita rasa, tekstur, bahan isian, dan keunggulan snack...">{{ old('description') }}</textarea>
            </div>

            <div>
                <label for="photo" class="block text-xs font-bold text-brand-navy mb-1">
                    Foto Snack (JPG/PNG, Maks. 2 MB)
                </label>
                <input id="photo" name="photo" type="file" accept="image/jpeg,image/png,image/jpg"
                       class="w-full px-3.5 py-2 rounded-xl border border-brand-border text-xs outline-none bg-gray-50">
            </div>

            <div class="flex items-center gap-6 pt-2">
                <label class="flex items-center gap-2 text-xs font-bold text-brand-navy cursor-pointer">
                    <input type="checkbox" name="is_available" value="1" checked class="rounded border-brand-border text-brand-ocean">
                    <span>Menu Tersedia untuk Dipesan</span>
                </label>

                <label class="flex items-center gap-2 text-xs font-bold text-brand-navy cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" checked class="rounded border-brand-border text-brand-ocean">
                    <span>Tampilkan di Etalase Publik</span>
                </label>
            </div>

            <div class="pt-4 flex items-center justify-between border-t border-gray-100">
                <a href="{{ route('admin.snacks.index') }}" class="px-4 py-2 rounded-xl border border-brand-border text-xs font-bold text-brand-secondary hover:bg-brand-iceblue">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white font-bold text-xs shadow-xs transition-all flex items-center gap-2">
                    <i data-lucide="check" class="w-4 h-4"></i> Simpan Menu Snack
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

