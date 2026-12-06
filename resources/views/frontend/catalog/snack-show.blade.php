@extends('layouts.frontend')

@section('title', $snack->name . ' - Snack Catering Bu Endang')
@section('meta_description', Str::limit(strip_tags($snack->description), 150))

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10" x-data="{ qty: {{ $snack->min_quantity }}, unitPrice: {{ $snack->estimated_price }} }">
    <!-- Breadcrumb -->
    <nav class="flex items-center gap-2 text-xs text-brand-secondary mb-6">
        <a href="{{ route('home') }}" class="hover:underline">Beranda</a>
        <span>/</span>
        <a href="{{ route('catalog.snack') }}" class="hover:underline">Snack Catering</a>
        <span>/</span>
        <a href="{{ route('catalog.snack', ['category' => $snack->category->slug]) }}" class="hover:underline">{{ $snack->category->name }}</a>
        <span>/</span>
        <span class="text-brand-navy font-semibold">{{ $snack->name }}</span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
        <!-- Snack Photo -->
        <div class="lg:col-span-5">
            <div class="sticky top-28 bg-white rounded-3xl border border-brand-border p-4 shadow-sm overflow-hidden">
                <div class="aspect-square rounded-2xl overflow-hidden bg-brand-iceblue">
                    <img src="{{ $snack->photo_url }}" alt="{{ $snack->name }}" class="w-full h-full object-cover">
                </div>
            </div>
        </div>

        <!-- Snack Details & Order Form -->
        <div class="lg:col-span-7 space-y-6">
            <div>
                <span class="inline-block px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 mb-2">
                    {{ $snack->category->name }}
                </span>
                <h1 class="font-heading font-extrabold text-2xl sm:text-3xl text-brand-navy">{{ $snack->name }}</h1>
                @if($snack->estimated_price > 0)
                    <div class="flex items-baseline gap-2 mt-2">
                        <span class="font-heading font-extrabold text-2xl sm:text-3xl text-brand-navy">{{ $snack->formatted_price }}</span>
                        <span class="text-xs text-brand-secondary font-medium">/ pcs (satuan)</span>
                    </div>
                @else
                    <div class="mt-2">
                        <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-amber-50 border border-amber-300 text-amber-800 font-bold text-xs sm:text-sm">
                            <i data-lucide="tag" class="w-4 h-4 text-amber-600"></i>
                            Harga Sesuai Pesanan (Konsultasi Langsung Bu Endang)
                        </span>
                    </div>
                @endif
            </div>

            <!-- Minimum Order Notice -->
            <div class="p-4 rounded-2xl bg-amber-50/80 border border-amber-200 text-xs text-amber-900 space-y-1">
                <div class="font-bold flex items-center gap-1.5">
                    <i data-lucide="info" class="w-4 h-4 text-amber-600"></i> Ketentuan Minimum Pemesanan
                </div>
                <p>Snack ini memiliki minimal pemesanan <strong>{{ $snack->min_quantity }} pcs</strong> per pesanan untuk menjaga kesegaran produksi dapur.</p>
            </div>

            <!-- Description -->
            <div>
                <h3 class="font-heading font-bold text-sm text-brand-navy mb-2">Deskripsi & Cita Rasa</h3>
                <p class="text-xs sm:text-sm text-brand-text leading-relaxed whitespace-pre-line">{{ $snack->description }}</p>
            </div>

            <!-- Add to Cart Form -->
            <form action="{{ route('cart.add') }}" method="POST" class="bg-white p-6 rounded-2xl border border-brand-border shadow-xs space-y-4">
                @csrf
                <input type="hidden" name="type" value="snack">
                <input type="hidden" name="id" value="{{ $snack->id }}">

                <!-- Custom Request Notes -->
                <div>
                    <label for="custom_request" class="block text-xs font-bold text-brand-navy mb-1">
                        Catatan Khusus untuk Dapur (Opsional):
                    </label>
                    <textarea id="custom_request" name="custom_request" rows="2"
                              class="w-full px-3 py-2 rounded-xl border border-brand-border text-xs outline-none focus:border-brand-ocean"
                              placeholder="Misal: Pisahkan cabe rawit, minta kemasan mika satuan, digoreng dadakan saat pickup..."></textarea>
                </div>

                <!-- Quantity & Price Preview -->
                @if($snack->estimated_price > 0)
                    <div class="p-4 rounded-xl bg-brand-iceblue/50 border border-brand-border flex items-center justify-between text-xs">
                        <span class="text-brand-secondary">Estimasi Subtotal (<span x-text="qty"></span> pcs):</span>
                        <span class="font-heading font-extrabold text-base text-brand-ocean" x-text="'Rp ' + (qty * unitPrice).toLocaleString('id-ID')"></span>
                    </div>
                @else
                    <div class="p-4 rounded-xl bg-amber-50/70 border border-amber-200/80 flex items-center justify-between text-xs">
                        <span class="text-slate-600 font-medium">Jumlah Pesanan (<span x-text="qty" class="font-bold text-amber-800"></span> pcs):</span>
                        <span class="font-heading font-bold text-xs text-amber-800">Harga Dikonfirmasi via WA</span>
                    </div>
                @endif

                <div class="flex flex-col sm:flex-row items-center gap-4 pt-2">
                    <div class="w-full sm:w-44">
                        <label for="quantity" class="block text-xs font-bold text-brand-navy mb-1">
                            Jumlah (Min. {{ $snack->min_quantity }})
                        </label>
                        <div class="flex items-center">
                            <button type="button" @click="if (qty > {{ $snack->min_quantity }}) qty--"
                                    class="p-2.5 rounded-l-xl border border-r-0 border-brand-border bg-gray-50 hover:bg-gray-100 text-brand-navy font-bold">
                                -
                            </button>
                            <input id="quantity" name="quantity" type="number" x-model.number="qty" min="{{ $snack->min_quantity }}" required
                                   class="w-full py-2 border-y border-brand-border text-center font-bold text-sm outline-none appearance-none [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none [-moz-appearance:textfield]">
                            <button type="button" @click="qty++"
                                    class="p-2.5 rounded-r-xl border border-l-0 border-brand-border bg-gray-50 hover:bg-gray-100 text-brand-navy font-bold">
                                +
                            </button>
                        </div>
                    </div>

                    <div class="w-full sm:flex-1 pt-0 sm:pt-5">
                        <button type="submit" class="w-full py-3 px-6 rounded-xl bg-amber-600 hover:bg-amber-700 text-white font-bold text-sm shadow-md transition-all flex items-center justify-center gap-2">
                            <i data-lucide="shopping-bag" class="w-4 h-4"></i> Tambahkan ke Keranjang
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Related Snacks -->
    @if($relatedSnacks->isNotEmpty())
        <div class="mt-16 pt-10 border-t border-brand-border/60">
            <h2 class="font-heading font-bold text-xl text-brand-navy mb-6">Pilihan Snack Lainnya</h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                @foreach($relatedSnacks as $rel)
                    <div class="bg-white rounded-2xl border border-brand-border overflow-hidden shadow-xs hover:shadow-md transition-all flex flex-col group">
                        <a href="{{ route('catalog.snack.show', $rel->slug) }}" class="relative aspect-square overflow-hidden bg-brand-iceblue block">
                            <img src="{{ $rel->photo_url }}" alt="{{ $rel->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        </a>
                        <div class="p-4 flex-1 flex flex-col justify-between">
                            <h3 class="font-heading font-bold text-xs text-brand-navy line-clamp-1 group-hover:text-amber-700">
                                <a href="{{ route('catalog.snack.show', $rel->slug) }}">{{ $rel->name }}</a>
                            </h3>
                            <div class="mt-2 flex items-center justify-between">
                                <span class="font-heading font-bold text-xs text-brand-navy">{{ $rel->formatted_price }}</span>
                                <a href="{{ route('catalog.snack.show', $rel->slug) }}" class="text-[11px] font-bold text-brand-secondary hover:text-amber-700">
                                    Pilih Menu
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

