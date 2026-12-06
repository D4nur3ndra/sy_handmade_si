@extends('layouts.frontend')

@section('title', 'Galeri Karya Produksi - SY Handmade')

@section('content')
<div class="bg-brand-iceblue/40 border-b border-brand-border py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="font-heading font-extrabold text-2xl sm:text-3xl text-brand-navy">Galeri Dokumentasi Hasil Produksi</h1>
        <p class="text-xs sm:text-sm text-brand-secondary mt-1">
            Kumpulan potret nyata hasil kerajinan rajutan tangan dan penyajian snack catering untuk berbagai acara.
        </p>

        <!-- Category Filter Tabs -->
        <div class="flex flex-wrap gap-2 mt-6">
            <a href="{{ route('gallery') }}" class="px-4 py-1.5 rounded-full text-xs font-bold transition-all {{ empty($type) ? 'bg-brand-ocean text-white shadow-xs' : 'bg-white text-brand-navy border border-brand-border hover:bg-brand-iceblue' }}">
                Semua Koleksi
            </a>
            <a href="{{ route('gallery', ['type' => 'handmade']) }}" class="px-4 py-1.5 rounded-full text-xs font-bold transition-all {{ $type === 'handmade' ? 'bg-brand-ocean text-white shadow-xs' : 'bg-white text-brand-navy border border-brand-border hover:bg-brand-iceblue' }}">
                Karya Rajut
            </a>
            <a href="{{ route('gallery', ['type' => 'snack']) }}" class="px-4 py-1.5 rounded-full text-xs font-bold transition-all {{ $type === 'snack' ? 'bg-brand-ocean text-white shadow-xs' : 'bg-white text-brand-navy border border-brand-border hover:bg-brand-iceblue' }}">
                Snack & Kue
            </a>
            <a href="{{ route('gallery', ['type' => 'event']) }}" class="px-4 py-1.5 rounded-full text-xs font-bold transition-all {{ $type === 'event' ? 'bg-brand-ocean text-white shadow-xs' : 'bg-white text-brand-navy border border-brand-border hover:bg-brand-iceblue' }}">
                Dokumentasi Acara
            </a>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    @if($galleries->isEmpty())
        <div class="bg-white rounded-3xl border border-brand-border p-12 text-center text-brand-secondary">
            <i data-lucide="image" class="w-12 h-12 mx-auto text-gray-300 mb-2"></i>
            <p class="font-bold text-sm text-brand-navy">Belum ada foto galeri untuk kategori ini</p>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($galleries as $gal)
                <div class="bg-white rounded-2xl border border-brand-border overflow-hidden shadow-xs hover:shadow-md transition-all group">
                    <div class="aspect-4/3 overflow-hidden bg-brand-iceblue relative">
                        <img src="{{ $gal->image_url }}" alt="{{ $gal->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        <span class="absolute top-2.5 left-2.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-brand-navy/80 text-white capitalize">
                            {{ $gal->category_type }}
                        </span>
                    </div>
                    <div class="p-3.5">
                        <h3 class="font-heading font-bold text-xs text-brand-navy truncate">{{ $gal->title }}</h3>
                        @if($gal->description)
                            <p class="text-[11px] text-brand-secondary line-clamp-2 mt-1">{{ $gal->description }}</p>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $galleries->links() }}
        </div>
    @endif
</div>
@endsection

