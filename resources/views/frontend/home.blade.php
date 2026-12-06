@extends('layouts.frontend')

@section('title', 'SY Handmade & Snack Catering - Kerajinan Rajut & Catering Bu Endang')

@section('content')
<!-- Cinematic Photo Gradient Hero Section -->
<x-hero-cinematic 
    title-line1="Kreasi Tangan"
    title-line2="Dibuat Sepenuh <span class='bg-gradient-to-r from-brand-cyan via-brand-lightblue to-white bg-clip-text text-transparent'>Keikhlasan</span>"
    cta-primary-text="Lihat Kreasi"
    :business-phone="$businessPhone"
/>

<!-- Dinevo-Inspired Infinite Marquee Ticker -->
<div class="border-y border-brand-border/80 bg-white/95 py-3.5 overflow-hidden shadow-xs relative">
    <div class="marquee-wrapper">
        <div class="marquee-content flex items-center gap-0 text-xs sm:text-sm font-extrabold text-brand-navy tracking-wider uppercase whitespace-nowrap">
            <span class="flex items-center gap-2 text-brand-ocean px-6">
                <span class="inline-block w-1.5 h-1.5 rounded-full bg-brand-cyan shrink-0"></span>
                <span>Rajutan Aksesoris dan Snack</span>
            </span>
            <span class="flex items-center gap-2 text-brand-navy px-6">
                <span class="inline-block w-1.5 h-1.5 rounded-full bg-amber-400 shrink-0"></span>
                <span>Pesan Sekarang Untuk Setiap Acara Berharga Anda!</span>
            </span>
            <span class="flex items-center gap-2 text-brand-ocean px-6">
                <span class="inline-block w-1.5 h-1.5 rounded-full bg-brand-cyan shrink-0"></span>
                <span>Rajutan Aksesoris dan Snack</span>
            </span>
            <span class="flex items-center gap-2 text-brand-navy px-6">
                <span class="inline-block w-1.5 h-1.5 rounded-full bg-amber-400 shrink-0"></span>
                <span>Pesan Sekarang Untuk Setiap Acara Berharga Anda!</span>
            </span>
        </div>

        <!-- Duplicate track for seamless infinite marquee loop -->
        <div class="marquee-content flex items-center gap-0 text-xs sm:text-sm font-extrabold text-brand-navy tracking-wider uppercase whitespace-nowrap" aria-hidden="true">
            <span class="flex items-center gap-2 text-brand-ocean px-6">
                <span class="inline-block w-1.5 h-1.5 rounded-full bg-brand-cyan shrink-0"></span>
                <span>Rajutan Aksesoris dan Snack</span>
            </span>
            <span class="flex items-center gap-2 text-brand-navy px-6">
                <span class="inline-block w-1.5 h-1.5 rounded-full bg-amber-400 shrink-0"></span>
                <span>Pesan Sekarang Untuk Setiap Acara Berharga Anda!</span>
            </span>
            <span class="flex items-center gap-2 text-brand-ocean px-6">
                <span class="inline-block w-1.5 h-1.5 rounded-full bg-brand-cyan shrink-0"></span>
                <span>Rajutan Aksesoris dan Snack</span>
            </span>
            <span class="flex items-center gap-2 text-brand-navy px-6">
                <span class="inline-block w-1.5 h-1.5 rounded-full bg-amber-400 shrink-0"></span>
                <span>Pesan Sekarang Untuk Setiap Acara Berharga Anda!</span>
            </span>
        </div>
    </div>
</div>

<!-- Two Business Pillars Section with Full Atmospheric Photo Background -->
<section class="py-24 relative overflow-hidden border-b border-brand-border/80">
    <!-- Atmospheric Workshop Photo Background with Deep Navy Overlay -->
    <div class="absolute inset-0 z-0 overflow-hidden">
        <img src="{{ asset('images/bg-pillars.jpg') }}" 
             alt="SY Handmade Artisan Workshop" 
             class="w-full h-full object-cover object-center scale-105 will-change-transform motion-parallax"
             data-parallax="8">
        <div class="absolute inset-0 bg-gradient-to-b from-[#051226]/88 via-[#051226]/78 to-[#051226]/92"></div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="motion-section-header text-center max-w-2xl mx-auto mb-14">
            <h2 class="motion-title font-heading font-black text-3xl sm:text-4xl text-white tracking-tight drop-shadow-md">
                Dua Keunggulan Produk SY Handmade
            </h2>
            <p class="motion-desc text-sm sm:text-base text-slate-200 mt-3 font-medium">
                Dibuat khusus untuk memenuhi selera estetika dan sajian lezat Anda
            </p>
        </div>

        <div class="motion-grid grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Pillar 1: Handmade (Cyan Card floating on atmospheric background) -->
            <div class="motion-card group relative p-8 sm:p-10 rounded-3xl bg-[#051226]/75 backdrop-blur-xl border-2 border-brand-cyan/70 shadow-2xl shadow-cyan-950/60 hover:shadow-brand-cyan/30 hover:border-brand-cyan hover:-translate-y-2 transition-all duration-500 overflow-hidden">
                <div class="absolute top-0 left-0 right-0 h-2 bg-gradient-to-r from-brand-ocean via-brand-cyan to-brand-ocean"></div>
            
                <h3 class="font-heading font-bold text-2xl text-white mb-2 group-hover:text-brand-cyan transition-colors">
                    Kerajinan Rajutan Handmade
                </h3>
                <p class="text-sm text-slate-200 leading-relaxed mb-6 font-medium">
                    Setiap produk dirajut manual oleh tangan terampil dengan bahan benang berkualitas. Anda dapat memilih warna favorit, ukuran custom, atau menambahkan permintaan khusus. Sistem <em>Pre-Order</em> menjamin keunikan setiap karya.
                </p>
                <div class="flex items-center justify-between pt-5 border-t border-brand-cyan/30">
                    <a href="{{ route('catalog.handmade') }}" class="font-black text-xs text-brand-cyan hover:text-white flex items-center gap-1 group-hover:translate-x-1.5 transition-transform">
                        Buka Katalog Rajut <i data-lucide="chevron-right" class="w-4 h-4"></i>
                    </a>
                </div>
            </div>

            <!-- Pillar 2: Snack Catering (Warm Amber Card floating on atmospheric background) -->
            <div class="motion-card group relative p-8 sm:p-10 rounded-3xl bg-[#1a0a00]/75 backdrop-blur-xl border-2 border-amber-400/70 shadow-2xl shadow-amber-950/60 hover:shadow-amber-400/30 hover:border-amber-400 hover:-translate-y-2 transition-all duration-500 overflow-hidden">
                <div class="absolute top-0 left-0 right-0 h-2 bg-gradient-to-r from-amber-400 via-orange-500 to-amber-500"></div>
                <h3 class="font-heading font-bold text-2xl text-white mb-2 group-hover:text-amber-300 transition-colors">
                    Snack Catering Acara
                </h3>
                <p class="text-sm text-slate-200 leading-relaxed mb-6 font-medium">
                    Pilihan cemilan gurih dan kue basah tradisional favorit untuk arisan RT, rapat instansi, hajatan, atau ulang tahun. Anda dapat memadukan beragam jenis snack (risoles, pastel, lemper, bolu kukus) dalam satu pesanan hemat.
                </p>
                <div class="flex items-center justify-between pt-5 border-t border-amber-400/40">
                    <a href="{{ route('catalog.snack') }}" class="font-black text-xs text-amber-300 hover:text-white flex items-center gap-1 group-hover:translate-x-1.5 transition-transform">
                        Buka Menu Catering <i data-lucide="chevron-right" class="w-4 h-4"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Handmade Products (Standout Cards with Smooth Hover Zoom) -->
<section class="py-16 bg-brand-bg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="motion-section-header flex flex-col sm:flex-row items-center justify-between gap-4 mb-10">
            <div>
                <h2 class="motion-title font-heading font-extrabold text-2xl sm:text-3xl text-brand-navy">Produk Rajutan Handmade Pilihan</h2>
            </div>
            <a href="{{ route('catalog.handmade') }}" class="text-xs font-bold text-brand-ocean hover:text-brand-navy flex items-center gap-1 group">
                <span>Lihat Seluruh Produk Rajut</span>
                <i data-lucide="arrow-right" class="w-4 h-4 group-hover:translate-x-1 transition-transform"></i>
            </a>
        </div>

        <div class="motion-grid grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($featuredProducts as $prod)
                <div class="motion-card group bg-white rounded-3xl border border-slate-200/90 shadow-md hover:shadow-2xl hover:border-brand-cyan hover:-translate-y-2.5 transition-all duration-300 overflow-hidden flex flex-col relative">
                    <a href="{{ route('catalog.handmade.show', $prod->slug) }}" class="relative aspect-square overflow-hidden bg-gradient-to-br from-brand-iceblue to-cyan-50/50 block">
                        <img src="{{ $prod->photo_url }}" alt="{{ $prod->name }}" class="img-zoom-hover w-full h-full object-cover">
                        <span class="absolute top-3 left-3 px-3 py-1 rounded-full text-xs font-bold bg-white/95 backdrop-blur-md text-brand-ocean shadow-xs border border-brand-cyan/20">
                            {{ $prod->category->name }}
                        </span>
                        <span class="absolute bottom-3 right-3 px-2.5 py-1 rounded-full text-[10px] font-semibold bg-brand-navy/85 backdrop-blur-xs text-white shadow-xs">
                            Estimasi ~{{ $prod->estimated_days }} hari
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
                                    <span class="font-heading font-bold text-xs text-brand-ocean bg-brand-iceblue px-2 py-0.5 rounded-md border border-brand-cyan/30 inline-block mt-0.5">Made-to-Order</span>
                                @endif
                            </div>
                            <a href="{{ route('catalog.handmade.show', $prod->slug) }}" 
                               class="p-2.5 rounded-xl bg-gradient-to-br from-brand-iceblue to-cyan-100/60 hover:from-brand-ocean hover:to-brand-cyan hover:text-white text-brand-ocean shadow-xs hover:shadow-md group-hover:scale-105 transition-all duration-300" 
                               title="Pilih Variasi & Pesan">
                                <i data-lucide="plus" class="w-4 h-4"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Featured Snacks Catering (Appetizing Warm Cards with Motion) -->
<section class="py-16 bg-white border-t border-brand-border/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="motion-section-header flex flex-col sm:flex-row items-center justify-between gap-4 mb-10">
            <div>
                <h2 class="motion-title font-heading font-extrabold text-2xl sm:text-3xl text-brand-navy">Snack Catering Nusantara</h2>
            </div>
            <a href="{{ route('catalog.snack') }}" class="text-xs font-bold text-amber-700 hover:text-amber-900 flex items-center gap-1 group">
                <span>Lihat Seluruh Pilihan Snack</span>
                <i data-lucide="arrow-right" class="w-4 h-4 group-hover:translate-x-1 transition-transform"></i>
            </a>
        </div>

        <div class="motion-grid grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($featuredSnacks as $snk)
                <div class="motion-card group bg-white rounded-3xl border border-slate-200/90 shadow-md hover:shadow-2xl hover:border-amber-400 hover:-translate-y-2.5 transition-all duration-300 flex flex-col relative overflow-hidden">
                    <a href="{{ route('catalog.snack.show', $snk->slug) }}" class="relative aspect-square overflow-hidden bg-gradient-to-br from-amber-50 to-orange-50 block">
                        <img src="{{ $snk->photo_url }}" alt="{{ $snk->name }}" class="img-zoom-hover w-full h-full object-cover">
                        <span class="absolute top-3 left-3 px-3 py-1 rounded-full text-xs font-bold bg-white/95 backdrop-blur-md text-amber-800 shadow-xs border border-amber-200">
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
                                    <span class="text-[10px] text-slate-400 block uppercase tracking-wider font-bold">Harga per satuan</span>
                                    <span class="font-heading font-extrabold text-base text-brand-navy">{{ $snk->formatted_price }} <span class="text-[10px] font-normal text-gray-500">/ pcs</span></span>
                                @else
                                    <span class="text-[10px] text-slate-400 block uppercase tracking-wider font-bold">Pemesanan Catering</span>
                                    <span class="font-heading font-bold text-xs text-amber-700 bg-amber-50 px-2 py-0.5 rounded-md border border-amber-200 inline-block mt-0.5">Sesuai Permintaan</span>
                                @endif
                            </div>
                            <a href="{{ route('catalog.snack.show', $snk->slug) }}" 
                               class="p-2.5 rounded-xl bg-gradient-to-br from-amber-50 to-orange-100/60 hover:from-amber-500 hover:to-orange-500 hover:text-white text-amber-700 shadow-xs hover:shadow-md group-hover:scale-105 transition-all duration-300" 
                               title="Pesan Snack">
                                <i data-lucide="plus" class="w-4 h-4"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- How to Order Section with Full Atmospheric Photo Background -->
<section class="py-24 relative overflow-hidden border-t border-brand-border/80">
    <!-- Atmospheric Order Workshop Photo Background with Navy Overlay -->
    <div class="absolute inset-0 z-0 overflow-hidden">
        <img src="{{ asset('images/bg-process.jpg') }}" 
             alt="SY Handmade Order Process Workshop" 
             class="w-full h-full object-cover object-center scale-105 will-change-transform motion-parallax"
             data-parallax="8">
        <div class="absolute inset-0 bg-gradient-to-b from-[#051226]/90 via-[#061938]/82 to-[#051226]/92"></div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="motion-section-header text-center max-w-2xl mx-auto mb-14">
            <h2 class="motion-title font-heading font-black text-3xl sm:text-4xl text-white tracking-tight drop-shadow-md">
                Cara Mudah Memesan di SY Handmade
            </h2>
            <p class="motion-desc text-sm sm:text-base text-slate-200 mt-3 font-medium">
                Tanpa harus mendaftar akun, Anda bisa langsung memesan
            </p>
        </div>

        <div class="motion-grid grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
            <!-- Step 1 (Cyan/Sky process highlight card) -->
            <div class="motion-card group bg-[#051226]/75 backdrop-blur-xl p-7 rounded-3xl border-2 border-brand-cyan/70 shadow-2xl shadow-cyan-950/50 hover:shadow-brand-cyan/30 hover:border-brand-cyan hover:-translate-y-2 transition-all duration-300 text-center relative overflow-hidden">
                <div class="absolute top-0 left-0 right-0 h-2 bg-gradient-to-r from-brand-ocean to-brand-cyan"></div>
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-brand-ocean to-brand-cyan text-white font-heading font-black text-lg flex items-center justify-center mx-auto mb-4 shadow-lg shadow-brand-ocean/30 group-hover:scale-110 transition-transform duration-300">1</div>
                <h3 class="font-heading font-bold text-base text-white mb-2 group-hover:text-brand-cyan transition-colors">Pilih Produk</h3>
                <p class="text-xs text-slate-200 font-medium leading-relaxed">Tentukan kerajinan rajut favorit atau kombinasi beragam snack catering.</p>
            </div>

            <!-- Step 2 (Ocean/Blue process highlight card) -->
            <div class="motion-card group bg-[#051226]/75 backdrop-blur-xl p-7 rounded-3xl border-2 border-brand-ocean/70 shadow-2xl shadow-blue-950/50 hover:shadow-blue-400/30 hover:border-brand-navy hover:-translate-y-2 transition-all duration-300 text-center relative overflow-hidden">
                <div class="absolute top-0 left-0 right-0 h-2 bg-gradient-to-r from-brand-ocean to-blue-600"></div>
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-brand-ocean to-blue-600 text-white font-heading font-black text-lg flex items-center justify-center mx-auto mb-4 shadow-lg shadow-brand-ocean/30 group-hover:scale-110 transition-transform duration-300">2</div>
                <h3 class="font-heading font-bold text-base text-white mb-2 group-hover:text-brand-cyan transition-colors">Isi Data Checkout</h3>
                <p class="text-xs text-slate-200 font-medium leading-relaxed">Pilih tanggal kebutuhan dan jam pengambilan (pickup) di rumah produksi.</p>
            </div>

            <!-- Step 3 (Indigo/Blue process highlight card) -->
            <div class="motion-card group bg-[#051226]/75 backdrop-blur-xl p-7 rounded-3xl border-2 border-indigo-400/70 shadow-2xl shadow-indigo-950/50 hover:shadow-indigo-400/30 hover:border-indigo-600 hover:-translate-y-2 transition-all duration-300 text-center relative overflow-hidden">
                <div class="absolute top-0 left-0 right-0 h-2 bg-gradient-to-r from-blue-600 to-indigo-600"></div>
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-600 to-indigo-600 text-white font-heading font-black text-lg flex items-center justify-center mx-auto mb-4 shadow-lg shadow-indigo-500/30 group-hover:scale-110 transition-transform duration-300">3</div>
                <h3 class="font-heading font-bold text-base text-white mb-2 group-hover:text-brand-cyan transition-colors">Konfirmasi WhatsApp</h3>
                <p class="text-xs text-slate-200 font-medium leading-relaxed">Sistem otomatis menyiapkan chat konfirmasi langsung ke WhatsApp Bu Endang.</p>
            </div>

            <!-- Step 4 (Emerald/Teal process highlight card) -->
            <div class="motion-card group bg-[#051226]/75 backdrop-blur-xl p-7 rounded-3xl border-2 border-emerald-400/70 shadow-2xl shadow-emerald-950/50 hover:shadow-emerald-400/30 hover:border-emerald-600 hover:-translate-y-2 transition-all duration-300 text-center relative overflow-hidden">
                <div class="absolute top-0 left-0 right-0 h-2 bg-gradient-to-r from-emerald-500 to-teal-600"></div>
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-emerald-500 to-teal-600 text-white font-heading font-black text-lg flex items-center justify-center mx-auto mb-4 shadow-lg shadow-emerald-500/30 group-hover:scale-110 transition-transform duration-300">4</div>
                <h3 class="font-heading font-bold text-base text-white mb-2 group-hover:text-brand-cyan transition-colors">Produksi & Pickup</h3>
                <p class="text-xs text-slate-200 font-medium leading-relaxed">Pesanan diproduksi dan siap Anda ambil sesuai jadwal yang disetujui.</p>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Section with Highlighted Gradient Cards -->
<section class="py-16 bg-white border-t border-brand-border/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="motion-section-header text-center max-w-2xl mx-auto mb-12">
            <h2 class="motion-title font-heading font-extrabold text-2xl sm:text-3xl text-brand-navy">Kata Pelanggan Kami</h2>
        </div>

        <div class="motion-grid grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($testimonials as $testi)
                <div class="motion-card group bg-white p-7 rounded-3xl border border-slate-200/90 shadow-md hover:shadow-xl hover:border-brand-ocean/40 hover:-translate-y-1.5 transition-all duration-300 flex flex-col justify-between relative overflow-hidden">
                    <div class="absolute top-0 left-0 right-0 h-1.5 bg-gradient-to-r from-brand-cyan via-brand-ocean to-amber-400"></div>
                    <div>
                        <div class="flex items-center gap-1 text-amber-400 mb-3">
                            @for($i=1; $i<=$testi->rating; $i++)
                                <i data-lucide="star" class="w-4 h-4 fill-amber-400"></i>
                            @endfor
                        </div>
                        <p class="text-xs sm:text-sm text-slate-700 leading-relaxed italic mb-4">
                            "{{ $testi->content }}"
                        </p>
                    </div>

                    <div class="pt-4 border-t border-slate-100">
                        <span class="block font-heading font-bold text-sm text-brand-navy group-hover:text-brand-ocean transition-colors">{{ $testi->customer_name }}</span>
                        <span class="text-xs text-brand-secondary font-medium">{{ $testi->event_type ?: 'Pelanggan Setia' }}</span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Call to Action Banner (Radiant Gradient with Ambient Glow) -->
<section class="py-16 bg-gradient-to-r from-brand-navy via-brand-ocean to-brand-navy text-white text-center relative overflow-hidden shadow-2xl">
    <div class="hero-orb absolute -top-12 -left-12 w-80 h-80 bg-brand-cyan/20 rounded-full blur-3xl pointer-events-none animate-float"></div>
    <div class="hero-orb absolute -bottom-12 -right-12 w-80 h-80 bg-amber-400/15 rounded-full blur-3xl pointer-events-none animate-float-delayed"></div>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5 relative z-10">
        <h2 class="font-heading font-extrabold text-2xl sm:text-4xl tracking-tight">Punya Acara Penting dalam Waktu Dekat?</h2>
        <p class="text-sm sm:text-base text-brand-lightblue/90 max-w-xl mx-auto leading-relaxed">
            Pesan snack catering gurih dan manis atau hadiah kerajinan rajut cantik untuk orang tersayang langsung dari ahlinya.
        </p>
        <div class="pt-4 flex flex-wrap justify-center gap-4">
            <a href="{{ route('catalog.snack') }}" 
               class="px-8 py-3.5 rounded-full bg-gradient-to-r from-brand-cyan to-white hover:from-white hover:to-brand-cyan text-brand-navy font-extrabold text-xs transition-all shadow-lg hover:shadow-cyan-400/40 hover:scale-105 duration-300">
                Pesan Snack Sekarang
            </a>
            <a href="https://api.whatsapp.com/send?phone={{ preg_replace('/[^0-9]/', '', $businessPhone) }}" target="_blank" 
               class="px-8 py-3.5 rounded-full bg-white/10 hover:bg-white/20 border-2 border-white/40 text-white font-bold text-xs transition-all hover:scale-105 duration-300 flex items-center gap-2">
                <i data-lucide="message-circle" class="w-4 h-4 text-emerald-400"></i>
                <span>Hubungi Bu Endang via WhatsApp</span>
            </a>
        </div>
    </div>
</section>
@endsection





