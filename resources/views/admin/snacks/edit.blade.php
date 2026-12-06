@extends('layouts.admin')

@section('title', 'Edit Menu Snack - ' . $snack->name)
@section('header_title', 'Edit Menu Snack Catering')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-3xl border border-brand-border p-6 sm:p-8 shadow-xs">
        <form action="{{ route('admin.snacks.update', $snack->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="name" class="block text-xs font-bold text-brand-navy mb-1">
                        Nama Menu Snack <span class="text-rose-500">*</span>
                    </label>
                    <input id="name" name="name" type="text" required value="{{ old('name', $snack->name) }}"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-brand-border focus:border-brand-ocean text-xs outline-none">
                </div>

                <div>
                    <label for="category_id" class="block text-xs font-bold text-brand-navy mb-1">
                        Kategori Snack <span class="text-rose-500">*</span>
                    </label>
                    <select id="category_id" name="category_id" required
                            class="w-full px-3.5 py-2.5 rounded-xl border border-brand-border focus:border-brand-ocean text-xs outline-none bg-white">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id', $snack->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="estimated_price" class="block text-xs font-bold text-brand-navy mb-1">
                        Harga per Satuan (Rp/pcs) <span class="text-rose-500">*</span>
                    </label>
                    <input id="estimated_price" name="estimated_price" type="number" required min="0" value="{{ old('estimated_price', (int)$snack->estimated_price) }}"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-brand-border focus:border-brand-ocean text-xs outline-none">
                </div>

                <div>
                    <label for="min_quantity" class="block text-xs font-bold text-brand-navy mb-1">
                        Minimal Pemesanan (pcs) <span class="text-rose-500">*</span>
                    </label>
                    <input id="min_quantity" name="min_quantity" type="number" required min="1" value="{{ old('min_quantity', $snack->min_quantity) }}"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-brand-border focus:border-brand-ocean text-xs outline-none">
                </div>
            </div>

            <div>
                <label for="description" class="block text-xs font-bold text-brand-navy mb-1">
                    Deskripsi Lengkap & Isian Snack <span class="text-rose-500">*</span>
                </label>
                <textarea id="description" name="description" rows="4" required
                          class="w-full px-3.5 py-2.5 rounded-xl border border-brand-border focus:border-brand-ocean text-xs outline-none">{{ old('description', $snack->description) }}</textarea>
            </div>

            <div class="flex items-center gap-4">
                <img src="{{ $snack->photo_url }}" alt="Preview" class="w-14 h-14 rounded-xl object-cover bg-brand-iceblue border border-brand-border shrink-0">
                <div class="flex-1">
                    <label for="photo" class="block text-xs font-bold text-brand-navy mb-1">
                        Ganti Foto Snack (Biarkan kosong jika tidak diubah)
                    </label>
                    <input id="photo" name="photo" type="file" accept="image/jpeg,image/png,image/jpg"
                           class="w-full px-3.5 py-2 rounded-xl border border-brand-border text-xs outline-none bg-gray-50">
                </div>
            </div>

            <div class="flex items-center gap-6 pt-2">
                <label class="flex items-center gap-2 text-xs font-bold text-brand-navy cursor-pointer">
                    <input type="checkbox" name="is_available" value="1" {{ $snack->is_available ? 'checked' : '' }} class="rounded border-brand-border text-brand-ocean">
                    <span>Menu Tersedia</span>
                </label>

                <label class="flex items-center gap-2 text-xs font-bold text-brand-navy cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" {{ $snack->is_active ? 'checked' : '' }} class="rounded border-brand-border text-brand-ocean">
                    <span>Publikasikan di Etalase</span>
                </label>
            </div>

            <div class="pt-4 flex items-center justify-between border-t border-gray-100">
                <a href="{{ route('admin.snacks.index') }}" class="px-4 py-2 rounded-xl border border-brand-border text-xs font-bold text-brand-secondary hover:bg-brand-iceblue">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white font-bold text-xs shadow-xs transition-all flex items-center gap-2">
                    <i data-lucide="save" class="w-4 h-4"></i> Simpan Perubahan Snack
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

