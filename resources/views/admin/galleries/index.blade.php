@extends('layouts.admin')

@section('title', 'Manajemen Galeri - SY Handmade')
@section('page-title', 'Galeri Karya & Acara')

@section('content')
<div class="space-y-6" x-data="{ uploadModal: false }">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-heading font-bold text-brand-navy">Galeri Dokumentasi & Produk</h2>
            <p class="text-xs text-brand-secondary mt-1">Foto dokumentasi hasil kerajinan rajut, paket snack arisan, dan suasana acara pelanggan.</p>
        </div>
        <button @click="uploadModal = true" class="inline-flex items-center gap-2 px-4 py-2.5 bg-brand-cyan hover:bg-brand-ocean text-white rounded-xl text-sm font-semibold shadow-sm transition-colors">
            <i data-lucide="upload" class="w-4 h-4"></i> Upload Foto Galeri Baru
        </button>
    </div>

    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-xl text-emerald-800 text-sm flex items-center gap-2">
            <i data-lucide="check-circle" class="w-5 h-5 flex-shrink-0 text-emerald-600"></i>
            {{ session('success') }}
        </div>
    @endif
    @if($errors->any())
        <div class="p-4 bg-rose-50 border border-rose-200 rounded-xl text-rose-800 text-sm">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Grid Foto Galeri --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @forelse($galleries as $gallery)
            <div class="bg-white rounded-2xl border border-brand-border shadow-sm overflow-hidden flex flex-col group">
                <div class="relative h-48 bg-slate-100 overflow-hidden">
                    <img src="{{ asset($gallery->image_path) }}" alt="{{ $gallery->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    <div class="absolute top-2.5 left-2.5">
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-white/90 backdrop-blur-sm text-brand-navy shadow-sm">
                            {{ $gallery->category_type }}
                        </span>
                    </div>
                    <div class="absolute top-2.5 right-2.5">
                        @if($gallery->is_active)
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-500 text-white shadow-sm">Aktif</span>
                        @else
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-slate-500 text-white shadow-sm">Sembunyi</span>
                        @endif
                    </div>
                </div>

                <div class="p-4 flex-1 flex flex-col justify-between">
                    <div>
                        <h4 class="font-heading font-bold text-brand-navy text-sm">{{ $gallery->title }}</h4>
                        @if($gallery->description)
                            <p class="text-xs text-brand-secondary mt-1 line-clamp-2">{{ $gallery->description }}</p>
                        @endif
                    </div>

                    <div class="pt-3 mt-3 border-t border-brand-border flex items-center justify-between">
                        <form action="{{ route('admin.galleries.toggle', $gallery->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="text-xs font-semibold {{ $gallery->is_active ? 'text-amber-700 hover:text-amber-800' : 'text-emerald-700 hover:text-emerald-800' }}">
                                {{ $gallery->is_active ? 'Sembunyikan' : 'Tampilkan' }}
                            </button>
                        </form>
                        <form action="{{ route('admin.galleries.destroy', $gallery->id) }}" method="POST" onsubmit="return confirm('Hapus foto ini dari galeri?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs text-rose-600 hover:text-rose-700 font-semibold">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full py-12 text-center text-brand-secondary bg-white rounded-2xl border border-brand-border">
                <i data-lucide="image" class="w-12 h-12 mx-auto mb-3 text-slate-300"></i>
                <p>Belum ada foto dalam galeri. Klik <strong>Upload Foto Galeri Baru</strong> untuk menambahkan.</p>
            </div>
        @endforelse
    </div>

    @if($galleries->hasPages())
        <div class="p-4 bg-white rounded-2xl border border-brand-border shadow-sm">
            {{ $galleries->links() }}
        </div>
    @endif

    {{-- Modal Upload Galeri --}}
    <div x-show="uploadModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm">
        <div @click.away="uploadModal = false" class="bg-white rounded-2xl max-w-md w-full p-6 space-y-4 shadow-xl">
            <div class="flex items-center justify-between border-b border-brand-border pb-3">
                <h3 class="font-heading font-bold text-brand-navy">Upload Foto Galeri Baru</h3>
                <button @click="uploadModal = false" class="text-slate-400 hover:text-slate-600">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <form action="{{ route('admin.galleries.store') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-brand-navy mb-1">Judul / Nama Foto *</label>
                    <input type="text" name="title" placeholder="Contoh: Paket Snack Box Arisan RT 04" required class="w-full px-3 py-2 rounded-xl border border-brand-border text-xs focus:ring-2 focus:ring-brand-cyan/20">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-brand-navy mb-1">Kategori Galeri *</label>
                    <select name="category_type" required class="w-full px-3 py-2 rounded-xl border border-brand-border text-xs focus:ring-2 focus:ring-brand-cyan/20">
                        <option value="handmade">Kerajinan Rajutan (Handmade)</option>
                        <option value="snack">Snack Box & Kue Catering</option>
                        <option value="event">Suasana Acara Pelanggan</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-brand-navy mb-1">Pilih File Foto (JPG/PNG, Max 2MB) *</label>
                    <input type="file" name="image" accept=".jpg,.jpeg,.png" required class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-brand-cyan/10 file:text-brand-ocean hover:file:bg-brand-cyan/20">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-brand-navy mb-1">Deskripsi Singkat</label>
                    <textarea name="description" rows="2" placeholder="Keterangan singkat karya atau momen acara..." class="w-full px-3 py-2 rounded-xl border border-brand-border text-xs"></textarea>
                </div>

                <div class="flex justify-end gap-2 pt-2 border-t border-brand-border">
                    <button type="button" @click="uploadModal = false" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-semibold">
                        Batal
                    </button>
                    <button type="submit" class="px-4 py-2 bg-brand-cyan hover:bg-brand-ocean text-white rounded-xl text-xs font-semibold flex items-center gap-1.5 shadow-sm">
                        <i data-lucide="upload" class="w-4 h-4"></i> Upload Sekarang
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

