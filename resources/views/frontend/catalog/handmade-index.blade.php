@extends('layouts.frontend')

@section('title', 'Katalog Kerajinan Rajut Handmade - SY Handmade')

@section('content')
<div class="bg-brand-iceblue/40 border-b border-brand-border py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="font-heading font-extrabold text-2xl sm:text-3xl text-brand-navy">Katalog Kerajinan Rajut Handmade</h1>
        <p class="text-xs sm:text-sm text-brand-secondary mt-1">
            Produk rajutan manual <em>Made-to-Order</em> berkualitas tinggi. Pilih model favorit Anda dan pesan dengan warna/ukuran custom.
        </p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        <!-- Sidebar Filters -->
        <div class="lg:col-span-1 space-y-6">
            <div class="bg-white rounded-2xl border border-brand-border p-5 shadow-xs">
                <h3 class="font-heading font-bold text-sm text-brand-navy mb-4 flex items-center gap-2">
                    <i data-lucide="filter" class="w-4 h-4 text-brand-ocean"></i> Kategori Rajut
                </h3>
                <div class="space-y-1.5 text-xs">
                    <a href="{{ route('catalog.handmade') }}" class="block px-3 py-2 rounded-xl transition-colors {{ !request('category') ? 'bg-brand-ocean text-white font-bold' : 'text-brand-text hover:bg-brand-iceblue' }}">
                        Semua Kategori
                    </a>
                    @foreach($categories as $cat)
                        <a href="{{ route('catalog.handmade', ['category' => $cat->slug]) }}" class="block px-3 py-2 rounded-xl transition-colors {{ request('category') === $cat->slug ? 'bg-brand-ocean text-white font-bold' : 'text-brand-text hover:bg-brand-iceblue' }}">
                            {{ $cat->name }}
                        </a>
                    @endforeach
                </div>
            </div>

            <!-- Search Form -->
            <div class="bg-white rounded-2xl border border-brand-border p-5 shadow-xs">
                <h3 class="font-heading font-bold text-sm text-brand-navy mb-3 flex items-center gap-2">
                    <i data-lucide="search" class="w-4 h-4 text-brand-ocean"></i> Cari Produk
                </h3>
                <form action="{{ route('catalog.handmade') }}" method="GET" class="space-y-2">
                    @if(request('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                    @endif
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Ketik nama produk..."
                           class="w-full px-3 py-2 rounded-xl border border-brand-border text-xs outline-none focus:border-brand-ocean">
                    <button type="submit" class="w-full py-2 bg-brand-navy hover:bg-brand-ocean text-white font-bold text-xs rounded-xl transition-colors">
                        Terapkan
                    </button>
                </form>
            </div>
        </div>

        <!-- Products Grid -->
        <div class="lg:col-span-3">
            <!-- Sort & Counter Header -->
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4 mb-6 pb-4 border-b border-brand-border/60">
                <span class="text-xs text-brand-secondary">
                    Menampilkan <strong>{{ $products->total() }}</strong> produk rajutan handmade
                </span>

                <form action="{{ route('catalog.handmade') }}" method="GET" class="flex items-center gap-2 text-xs">
                    @if(request('category')) <input type="hidden" name="category" value="{{ request('category') }}"> @endif
                    @if(request('q')) <input type="hidden" name="q" value="{{ request('q') }}"> @endif
                    <label for="sort" class="text-brand-secondary font-medium">Urutkan:</label>
                    <select id="sort" name="sort" onchange="this.form.submit()" class="px-2.5 py-1.5 rounded-xl border border-brand-border bg-white text-xs outline-none">
                        <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Terbaru</option>
                        <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Harga Terendah</option>
                        <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Harga Tertinggi</option>
                    </select>
                </form>
            </div>

            @if($products->isEmpty())
                <div class="bg-white rounded-2xl border border-brand-border p-12 text-center text-brand-secondary">
                    <i data-lucide="package-open" class="w-12 h-12 mx-auto text-gray-300 mb-3"></i>
                    <p class="font-bold text-sm text-brand-navy">Belum ada produk yang cocok</p>
                    <p class="text-xs mt-1">Coba gunakan kata kunci pencarian lain atau pilih kategori berbeda.</p>
                </div>
            @else
                <div class="motion-grid grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($products as $prod)
                        <div class="motion-card group bg-white rounded-3xl border border-slate-200/90 shadow-md hover:shadow-2xl hover:border-brand-cyan hover:-translate-y-2 transition-all duration-300 overflow-hidden flex flex-col relative">
                            <a href="{{ route('catalog.handmade.show', $prod->slug) }}" class="relative aspect-square overflow-hidden bg-gradient-to-br from-brand-iceblue to-cyan-50/50 block">
                                <img src="{{ $prod->photo_url }}" alt="{{ $prod->name }}" class="img-zoom-hover w-full h-full object-cover">
                                <span class="absolute top-3 left-3 px-3 py-1 rounded-full text-[11px] font-bold bg-white/95 backdrop-blur-md text-brand-ocean shadow-xs border border-brand-cyan/20">
                                    {{ $prod->category->name }}
                                </span>
                                <span class="absolute bottom-3 right-3 px-2.5 py-1 rounded-full text-[10px] font-semibold bg-brand-navy/85 backdrop-blur-xs text-white shadow-xs">
                                    ~{{ $prod->estimated_days }} hari
                                </span>
                            </a>

                            <div class="p-5 flex-1 flex flex-col justify-between">
                                <div>
                                    <h3 class="font-heading font-bold text-base text-brand-navy line-clamp-1 group-hover:text-brand-ocean transition-colors">
                                        <a href="{{ route('catalog.handmade.show', $prod->slug) }}">{{ $prod->name }}</a>
                                    </h3>
                                    <p class="text-xs text-brand-secondary line-clamp-2 mt-1.5 leading-relaxed">{{ $prod->description }}</p>
                                </div>

                                <div class="mt-4 pt-3.5 border-t border-slate-100 flex items-center justify-between">
                                    <div>
                                        @if($prod->estimated_price > 0)
                                            <span class="text-[10px] text-slate-400 block uppercase tracking-wider font-bold">Harga Estimasi</span>
                                            <span class="font-heading font-extrabold text-base text-brand-ocean">{{ $prod->formatted_price }}</span>
                                        @else
                                            <span class="text-[10px] text-slate-400 block uppercase tracking-wider font-bold">Model Pemesanan</span>
                                            <span class="font-heading font-bold text-xs text-brand-ocean bg-brand-iceblue px-2.5 py-0.5 rounded-md border border-brand-cyan/30 inline-block mt-0.5">Made-to-Order</span>
                                        @endif
                                    </div>
                                    <a href="{{ route('catalog.handmade.show', $prod->slug) }}" 
                                       class="px-3.5 py-2 rounded-xl bg-gradient-to-r from-brand-iceblue to-cyan-100/60 hover:from-brand-ocean hover:to-brand-cyan hover:text-white text-brand-ocean font-bold text-xs shadow-xs hover:shadow-md transition-all duration-300 flex items-center gap-1 group-hover:scale-105">
                                        Pesan <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-8">
                    {{ $products->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

