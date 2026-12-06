@extends('layouts.frontend')

@section('title', $product->name . ' - SY Handmade')
@section('meta_description', Str::limit(strip_tags($product->description), 150))

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <!-- Breadcrumb -->
    <nav class="flex items-center gap-2 text-xs text-brand-secondary mb-6">
        <a href="{{ route('home') }}" class="hover:underline">Beranda</a>
        <span>/</span>
        <a href="{{ route('catalog.handmade') }}" class="hover:underline">Handmade Rajut</a>
        <span>/</span>
        <a href="{{ route('catalog.handmade', ['category' => $product->category->slug]) }}" class="hover:underline">{{ $product->category->name }}</a>
        <span>/</span>
        <span class="text-brand-navy font-semibold">{{ $product->name }}</span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
        <!-- Product Photo -->
        <div class="lg:col-span-5">
            <div class="sticky top-28 bg-white rounded-3xl border border-brand-border p-4 shadow-sm overflow-hidden">
                <div class="aspect-square rounded-2xl overflow-hidden bg-brand-iceblue">
                    <img src="{{ $product->photo_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                </div>
            </div>
        </div>

        <!-- Product Details & Order Customization Form -->
        <div class="lg:col-span-7 space-y-6">
            <div>
                <span class="inline-block px-3 py-1 rounded-full text-xs font-bold bg-brand-iceblue text-brand-ocean mb-2">
                    {{ $product->category->name }}
                </span>
                <h1 class="font-heading font-extrabold text-2xl sm:text-3xl text-brand-navy">{{ $product->name }}</h1>
                <div class="flex items-baseline gap-2 mt-2">
                    @if($product->estimated_price > 0)
                        <span class="font-heading font-extrabold text-2xl sm:text-3xl text-brand-ocean">{{ $product->formatted_price }}</span>
                        <span class="text-xs text-brand-secondary font-medium">(Harga Estimasi)</span>
                    @else
                        <span class="font-heading font-extrabold text-xl sm:text-2xl text-brand-ocean">Made-to-Order</span>
                        <span class="text-xs text-brand-secondary font-medium">(Konsultasi Model & Warna Langsung ke Bu Endang)</span>
                    @endif
                </div>
            </div>

            <!-- Lead Time & Policy Notice -->
            <div class="grid grid-cols-2 gap-3 p-4 rounded-2xl bg-brand-iceblue/60 border border-brand-cyan/30 text-xs">
                <div class="flex items-start gap-2">
                    <i data-lucide="clock" class="w-4 h-4 text-brand-ocean shrink-0 mt-0.5"></i>
                    <div>
                        <span class="font-bold text-brand-navy block">Estimasi Pengerjaan</span>
                        <span class="text-brand-secondary">Sekitar {{ $product->estimated_days }} hari kerja</span>
                    </div>
                </div>
                <div class="flex items-start gap-2">
                    <i data-lucide="map-pin" class="w-4 h-4 text-brand-ocean shrink-0 mt-0.5"></i>
                    <div>
                        <span class="font-bold text-brand-navy block">Metode Pengambilan</span>
                        <span class="text-brand-secondary">Pickup langsung di rumah produksi</span>
                    </div>
                </div>
            </div>

            <!-- Description -->
            <div>
                <h3 class="font-heading font-bold text-sm text-brand-navy mb-2">Deskripsi Produk</h3>
                <p class="text-xs sm:text-sm text-brand-text leading-relaxed whitespace-pre-line">{{ $product->description }}</p>
            </div>

            <!-- Add to Cart Form -->
            <form action="{{ route('cart.add') }}" method="POST" class="bg-white p-6 rounded-2xl border border-brand-border shadow-xs space-y-4">
                @csrf
                <input type="hidden" name="type" value="handmade">
                <input type="hidden" name="id" value="{{ $product->id }}">

                <!-- Color Options -->
                @if(!empty($product->variation_options['colors']))
                    <div>
                        <label class="block text-xs font-bold text-brand-navy mb-1.5">
                            Pilih Pilihan Warna:
                        </label>
                        <div class="flex flex-wrap gap-2">
                            @foreach($product->variation_options['colors'] as $index => $color)
                                <label class="cursor-pointer">
                                    <input type="radio" name="color" value="{{ $color }}" {{ $index === 0 ? 'checked' : '' }} class="peer hidden">
                                    <span class="inline-block px-3.5 py-1.5 rounded-xl border border-brand-border text-xs font-semibold peer-checked:bg-brand-ocean peer-checked:text-white peer-checked:border-brand-ocean transition-all">
                                        {{ $color }}
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Size Options -->
                @if(!empty($product->variation_options['sizes']))
                    <div>
                        <label class="block text-xs font-bold text-brand-navy mb-1.5">
                            Pilih Ukuran / Dimensi:
                        </label>
                        <div class="flex flex-wrap gap-2">
                            @foreach($product->variation_options['sizes'] as $index => $size)
                                <label class="cursor-pointer">
                                    <input type="radio" name="size" value="{{ $size }}" {{ $index === 0 ? 'checked' : '' }} class="peer hidden">
                                    <span class="inline-block px-3.5 py-1.5 rounded-xl border border-brand-border text-xs font-semibold peer-checked:bg-brand-ocean peer-checked:text-white peer-checked:border-brand-ocean transition-all">
                                        {{ $size }}
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Custom Request Notes -->
                <div>
                    <label for="custom_request" class="block text-xs font-bold text-brand-navy mb-1">
                        Permintaan Khusus / Catatan Tambahan (Opsional):
                    </label>
                    <textarea id="custom_request" name="custom_request" rows="2"
                              class="w-full px-3 py-2 rounded-xl border border-brand-border text-xs outline-none focus:border-brand-ocean"
                              placeholder="Misal: Mohon tambahkan rumbai samping warna cokelat muda, atau request inisial nama..."></textarea>
                </div>

                <!-- Quantity and Submit Button -->
                <div class="flex flex-col sm:flex-row items-center gap-4 pt-2">
                    <div class="w-full sm:w-auto">
                        <label class="block text-xs font-bold text-brand-navy mb-1">Jumlah</label>
                        <div class="flex items-center border border-brand-border rounded-xl overflow-hidden" x-data="{ qty: 1 }">
                            <button type="button" @click="if(qty > 1) qty--"
                                    class="px-3 py-2.5 bg-gray-50 hover:bg-gray-100 text-brand-navy font-bold text-base transition-colors border-r border-brand-border select-none">
                                −
                            </button>
                            <input name="quantity" type="number" x-model.number="qty" min="1" max="99" required
                                   class="w-14 py-2.5 text-center font-bold text-sm outline-none appearance-none [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none [-moz-appearance:textfield]">
                            <button type="button" @click="if(qty < 99) qty++"
                                    class="px-3 py-2.5 bg-gray-50 hover:bg-gray-100 text-brand-navy font-bold text-base transition-colors border-l border-brand-border select-none">
                                +
                            </button>
                        </div>
                    </div>

                    <div class="w-full sm:flex-1 pt-0 sm:pt-5">
                        <button type="submit" class="w-full py-3 px-6 rounded-xl bg-brand-ocean hover:bg-brand-navy text-white font-bold text-sm shadow-md transition-all flex items-center justify-center gap-2">
                            <i data-lucide="shopping-bag" class="w-4 h-4"></i> Masukkan ke Keranjang
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Related Products -->
    @if($relatedProducts->isNotEmpty())
        <div class="mt-16 pt-10 border-t border-brand-border/60">
            <h2 class="font-heading font-bold text-xl text-brand-navy mb-6">Karya Rajut Terkait Lainnya</h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                @foreach($relatedProducts as $rel)
                    <div class="bg-white rounded-2xl border border-brand-border overflow-hidden shadow-xs hover:shadow-md transition-all flex flex-col group">
                        <a href="{{ route('catalog.handmade.show', $rel->slug) }}" class="relative aspect-square overflow-hidden bg-brand-iceblue block">
                            <img src="{{ $rel->photo_url }}" alt="{{ $rel->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        </a>
                        <div class="p-4 flex-1 flex flex-col justify-between">
                            <h3 class="font-heading font-bold text-xs text-brand-navy line-clamp-1 group-hover:text-brand-ocean">
                                <a href="{{ route('catalog.handmade.show', $rel->slug) }}">{{ $rel->name }}</a>
                            </h3>
                            <div class="mt-2 flex items-center justify-between">
                                @if($rel->estimated_price > 0)
                                    <span class="font-heading font-bold text-xs text-brand-ocean">{{ $rel->formatted_price }}</span>
                                @else
                                    <span class="font-heading font-bold text-[11px] text-brand-ocean">Made-to-Order</span>
                                @endif
                                <a href="{{ route('catalog.handmade.show', $rel->slug) }}" class="text-[11px] font-bold text-brand-secondary hover:text-brand-ocean">
                                    Lihat Detail
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection

