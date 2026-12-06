@extends('layouts.frontend')

@section('title', 'Katalog Snack Catering - SY Handmade')

@section('content')
<div class="bg-amber-50/60 border-b border-amber-200/60 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="font-heading font-extrabold text-2xl sm:text-3xl text-brand-navy">Katalog Layanan Snack Catering</h1>
        <p class="text-xs sm:text-sm text-brand-secondary mt-1">
            Aneka pilihan kue basah, gorengan gurih, dan pastry mini higienis khas resep Bu Endang. Bebas pilih dan padukan dalam 1 pesanan acara.
        </p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        <!-- Sidebar Filters -->
        <div class="lg:col-span-1 space-y-6">
            <div class="bg-white rounded-2xl border border-brand-border p-5 shadow-xs">
                <h3 class="font-heading font-bold text-sm text-brand-navy mb-4 flex items-center gap-2">
                    <i data-lucide="filter" class="w-4 h-4 text-amber-600"></i> Kategori Snack
                </h3>
                <div class="space-y-1.5 text-xs">
                    <a href="{{ route('catalog.snack') }}" class="block px-3 py-2 rounded-xl transition-colors {{ !request('category') ? 'bg-amber-500 text-white font-bold' : 'text-brand-text hover:bg-amber-50' }}">
                        Semua Pilihan Snack
                    </a>
                    @foreach($categories as $cat)
                        <a href="{{ route('catalog.snack', ['category' => $cat->slug]) }}" class="block px-3 py-2 rounded-xl transition-colors {{ request('category') === $cat->slug ? 'bg-amber-500 text-white font-bold' : 'text-brand-text hover:bg-amber-50' }}">
                            {{ $cat->name }}
                        </a>
                    @endforeach
                </div>
            </div>

            <!-- Search Form -->
            <div class="bg-white rounded-2xl border border-brand-border p-5 shadow-xs">
                <h3 class="font-heading font-bold text-sm text-brand-navy mb-3 flex items-center gap-2">
                    <i data-lucide="search" class="w-4 h-4 text-amber-600"></i> Cari Snack
                </h3>
                <form action="{{ route('catalog.snack') }}" method="GET" class="space-y-2">
                    @if(request('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                    @endif
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Misal: Risoles, Lemper..."
                           class="w-full px-3 py-2 rounded-xl border border-brand-border text-xs outline-none focus:border-amber-500">
                    <button type="submit" class="w-full py-2 bg-amber-600 hover:bg-amber-700 text-white font-bold text-xs rounded-xl transition-colors">
                        Terapkan
                    </button>
                </form>
            </div>
        </div>

        <!-- Snacks Grid -->
        <div class="lg:col-span-3">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4 mb-6 pb-4 border-b border-brand-border/60">
                <span class="text-xs text-brand-secondary">
                    Menampilkan <strong>{{ $snacks->total() }}</strong> pilihan menu snack catering
                </span>

                <form action="{{ route('catalog.snack') }}" method="GET" class="flex items-center gap-2 text-xs">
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

            @if($snacks->isEmpty())
                <div class="bg-white rounded-2xl border border-brand-border p-12 text-center text-brand-secondary">
                    <i data-lucide="utensils-crossed" class="w-12 h-12 mx-auto text-gray-300 mb-3"></i>
                    <p class="font-bold text-sm text-brand-navy">Belum ada menu snack yang cocok</p>
                    <p class="text-xs mt-1">Coba gunakan kata kunci lain atau pilih kategori yang berbeda.</p>
                </div>
            @else
                <div class="motion-grid grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($snacks as $snk)
                        <div class="motion-card group bg-white rounded-3xl border border-slate-200/90 shadow-md hover:shadow-2xl hover:border-amber-400 hover:-translate-y-2 transition-all duration-300 flex flex-col relative overflow-hidden">
                            <a href="{{ route('catalog.snack.show', $snk->slug) }}" class="relative aspect-square overflow-hidden bg-gradient-to-br from-amber-50 to-orange-50 block">
                                <img src="{{ $snk->photo_url }}" alt="{{ $snk->name }}" class="img-zoom-hover w-full h-full object-cover">
                                <span class="absolute top-3 left-3 px-3 py-1 rounded-full text-[11px] font-bold bg-white/95 backdrop-blur-md text-amber-800 shadow-xs border border-amber-200">
                                    {{ $snk->category->name }}
                                </span>
                                <span class="absolute bottom-3 right-3 px-2.5 py-1 rounded-full text-[10px] font-bold bg-gradient-to-r from-amber-500 to-orange-500 text-white shadow-xs">
                                    Min. {{ $snk->min_quantity }} pcs
                                </span>
                            </a>

                            <div class="p-5 flex-1 flex flex-col justify-between">
                                <div>
                                    <h3 class="font-heading font-bold text-base text-brand-navy line-clamp-1 group-hover:text-amber-700 transition-colors">
                                        <a href="{{ route('catalog.snack.show', $snk->slug) }}">{{ $snk->name }}</a>
                                    </h3>
                                    <p class="text-xs text-brand-secondary line-clamp-2 mt-1.5 leading-relaxed">{{ $snk->description }}</p>
                                </div>

                                <div class="mt-4 pt-3.5 border-t border-slate-100 flex items-center justify-between">
                                    <div>
                                        @if($snk->estimated_price > 0)
                                            <span class="text-[10px] text-slate-400 block uppercase tracking-wider font-bold">Harga satuan</span>
                                            <span class="font-heading font-extrabold text-base text-brand-navy">{{ $snk->formatted_price }} <span class="text-[10px] font-normal text-gray-500">/ pcs</span></span>
                                        @else
                                            <span class="text-[10px] text-slate-400 block uppercase tracking-wider font-bold">Pemesanan Catering</span>
                                            <span class="font-heading font-bold text-xs text-amber-700 bg-amber-50 px-2 py-0.5 rounded-md border border-amber-200 inline-block mt-0.5">Sesuai Permintaan</span>
                                        @endif
                                    </div>
                                    <a href="{{ route('catalog.snack.show', $snk->slug) }}" 
                                       class="px-3.5 py-2 rounded-xl bg-gradient-to-r from-amber-50 to-orange-100/60 hover:from-amber-500 hover:to-orange-500 hover:text-white text-amber-700 font-bold text-xs shadow-xs hover:shadow-md transition-all duration-300 flex items-center gap-1 group-hover:scale-105">
                                        Pesan <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-8">
                    {{ $snacks->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

