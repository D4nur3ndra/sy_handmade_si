@extends('layouts.worker')

@section('title', 'Edit Pengajuan: ' . $submission->proposed_name . ' - SY Handmade')
@section('page-title', 'Edit Pengajuan Produk')

@section('content')
<div class="max-w-3xl mx-auto space-y-6" x-data="{ productType: '{{ $submission->product_type }}', photoPreview: null }">
    <div class="flex items-center gap-3">
        <a href="{{ route('worker.submissions.show', $submission->id) }}" class="p-2 rounded-xl bg-white border border-brand-border text-brand-secondary hover:text-brand-navy transition-colors">
            <i data-lucide="arrow-left" class="w-5 h-5"></i>
        </a>
        <div>
            <h2 class="text-xl font-heading font-bold text-brand-navy">Edit Pengajuan Produk</h2>
            <p class="text-xs text-brand-secondary">Perbarui informasi sebelum ditinjau lebih lanjut oleh Bu Endang.</p>
        </div>
    </div>

    @if($errors->any())
        <div class="p-4 bg-rose-50 border border-rose-200 rounded-xl text-rose-800 text-sm">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-brand-border shadow-sm p-6">
        <form action="{{ route('worker.submissions.update', $submission->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            {{-- Pilihan Jenis Produk --}}
            <div>
                <label class="block text-xs font-semibold text-brand-navy mb-2">Jenis Produk yang Diajukan *</label>
                <div class="grid grid-cols-2 gap-3">
                    <label class="flex items-center gap-3 p-3.5 rounded-xl border-2 cursor-pointer transition-colors" :class="productType === 'handmade' ? 'border-brand-cyan bg-brand-cyan/5' : 'border-brand-border hover:bg-slate-50'">
                        <input type="radio" name="product_type" value="handmade" x-model="productType" class="text-brand-cyan focus:ring-brand-cyan/20">
                        <div>
                            <span class="font-bold text-sm text-brand-navy block">Rajutan Handmade</span>
                            <span class="text-[11px] text-brand-secondary">Tas, taplak, dompet, dll</span>
                        </div>
                    </label>

                    <label class="flex items-center gap-3 p-3.5 rounded-xl border-2 cursor-pointer transition-colors" :class="productType === 'snack' ? 'border-brand-ocean bg-brand-ocean/5' : 'border-brand-border hover:bg-slate-50'">
                        <input type="radio" name="product_type" value="snack" x-model="productType" class="text-brand-ocean focus:ring-brand-ocean/20">
                        <div>
                            <span class="font-bold text-sm text-brand-navy block">Snack Catering</span>
                            <span class="text-[11px] text-brand-secondary">Kue basah, snack box, dll</span>
                        </div>
                    </label>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-brand-navy mb-1.5">Nama Produk *</label>
                    <input type="text" name="proposed_name" value="{{ old('proposed_name', $submission->proposed_name) }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-brand-border text-sm focus:ring-2 focus:ring-brand-cyan/20">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-brand-navy mb-1.5">Kategori Produk *</label>
                    <select name="proposed_category_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-brand-border text-sm focus:ring-2 focus:ring-brand-cyan/20">
                        @foreach($categories as $type => $group)
                            <optgroup label="Kategori {{ ucfirst($type) }}">
                                @foreach($group as $cat)
                                    <option value="{{ $cat->id }}" {{ old('proposed_category_id', $submission->proposed_category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-brand-navy mb-1.5">Usulan Harga (Rp) *</label>
                    <input type="number" name="proposed_price" value="{{ old('proposed_price', $submission->proposed_price) }}" min="1000" step="500" required class="w-full px-3.5 py-2.5 rounded-xl border border-brand-border text-sm font-semibold">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-brand-navy mb-1.5">Minimal Order (Qty)</label>
                    <input type="number" name="proposed_minimum_quantity" value="{{ old('proposed_minimum_quantity', $submission->proposed_minimum_quantity ?? 1) }}" min="1" class="w-full px-3.5 py-2.5 rounded-xl border border-brand-border text-sm">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-brand-navy mb-1.5">Estimasi Waktu Buat</label>
                    <input type="text" name="proposed_production_time" value="{{ old('proposed_production_time', $submission->proposed_production_time) }}" class="w-full px-3.5 py-2.5 rounded-xl border border-brand-border text-sm">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-brand-navy mb-1.5">Deskripsi Produk *</label>
                <textarea name="proposed_description" rows="3" required class="w-full px-3.5 py-2.5 rounded-xl border border-brand-border text-xs focus:ring-2 focus:ring-brand-cyan/20">{{ old('proposed_description', $submission->proposed_description) }}</textarea>
            </div>

            <div>
                <label class="block text-xs font-semibold text-brand-navy mb-1.5">Ganti Foto Contoh Produk (Opsional)</label>
                @if($submission->proposed_photo_path)
                    <div class="mb-2 flex items-center gap-3">
                        <img src="{{ asset($submission->proposed_photo_path) }}" class="h-20 w-20 rounded-xl object-cover border border-brand-border">
                        <span class="text-xs text-brand-secondary">Foto saat ini terpasang. Unggah foto baru jika ingin mengganti.</span>
                    </div>
                @endif
                <input type="file" name="photo" accept=".jpg,.jpeg,.png" @change="const file = $event.target.files[0]; if(file) { const reader = new FileReader(); reader.onload = (e) => { photoPreview = e.target.result; }; reader.readAsDataURL(file); }" class="w-full text-xs text-slate-500 file:mr-3 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-brand-cyan/10 file:text-brand-ocean hover:file:bg-brand-cyan/20">

                <div x-show="photoPreview" class="mt-3">
                    <span class="text-[11px] text-brand-secondary block mb-1">Pratinjau Foto Baru:</span>
                    <img :src="photoPreview" class="h-40 rounded-xl object-cover border border-brand-border shadow-xs">
                </div>
            </div>

            <div class="pt-4 flex items-center justify-end gap-3 border-t border-brand-border">
                <a href="{{ route('worker.submissions.show', $submission->id) }}" class="px-4 py-2.5 rounded-xl border border-brand-border text-slate-700 text-sm font-semibold hover:bg-slate-50 transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-brand-navy hover:bg-brand-ocean text-white text-sm font-semibold shadow-sm transition-colors flex items-center gap-2">
                    <i data-lucide="check" class="w-4 h-4"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

