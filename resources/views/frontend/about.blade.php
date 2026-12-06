@extends('layouts.frontend')

@section('title', 'Tentang SY Handmade & Bu Endang')

@section('content')
<!-- Header Banner with Highlighted Background Color -->
<div class="relative overflow-hidden bg-gradient-to-r from-[#051226] via-[#123B78] to-[#0A2540] py-14 sm:py-16 border-b border-brand-cyan/30 text-center shadow-lg">
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_top,_rgba(53,184,227,0.18)_0%,_transparent_70%)] pointer-events-none"></div>
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 space-y-3">
        <h1 class="font-heading font-black text-3xl sm:text-4xl lg:text-5xl text-white tracking-tight drop-shadow-md">
            Tentang <span class="bg-gradient-to-r from-brand-cyan via-brand-lightblue to-white bg-clip-text text-transparent">SY Handmade</span> & Catering
        </h1>
    </div>
</div>

<!-- Main Story Section — Split Layout (Left: Text, Right: Photo with Center Fade Out) -->
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="rounded-3xl overflow-hidden border-2 border-brand-cyan/40 shadow-2xl shadow-cyan-950/50 bg-[#051226] grid grid-cols-1 lg:grid-cols-12 relative">
        
        <!-- Left Column: Story Text -->
        <div class="lg:col-span-7 p-7 sm:p-10 lg:p-12 space-y-6 flex flex-col justify-center relative z-10 bg-[#051226]">
            <!-- Header with Logo -->
            <div class="flex items-center gap-4 sm:gap-5 pb-5 border-b border-white/10">
                <img src="{{ asset('images/logo.png') }}" alt="Bu Endang SY Handmade" class="w-14 h-14 sm:w-16 sm:h-16 rounded-2xl object-contain bg-white/95 p-2 border-2 border-brand-cyan shadow-lg shadow-cyan-500/20 shrink-0">
                <div>
                    <h2 class="font-heading font-black text-xl sm:text-2xl lg:text-3xl text-white tracking-tight drop-shadow-sm">
                        Dedikasi Dapur & Rajutan Bu Endang
                    </h2>
                    <p class="text-xs sm:text-sm text-brand-cyan font-bold tracking-wide mt-1 flex items-center gap-2">
                        <span>Kreativitas Lokal</span>
                        <span class="text-white/40">•</span>
                        <span>Cita Rasa Otentik Rumahan</span>
                    </p>
                </div>
            </div>

            <!-- Paragraphs -->
            <div class="space-y-4 text-xs sm:text-sm text-slate-200 leading-relaxed font-normal">
                <p>
                    <strong class="text-white font-bold">SY Handmade</strong> berawal dari ketekunan dan kecintaan <strong class="text-brand-cyan font-bold">Bu Endang</strong> terhadap seni kerajinan rajut <em>(crochet)</em> serta kepiawaiannya dalam meracik resep aneka jajanan pasar dan kue tradisional nusantara.
                </p>
                <p>
                    Berangkat dari pesanan tetangga untuk acara arisan RT dan pertemuan keluarga, kualitas anyaman benang yang rapi, jahitan yang kuat, serta cita rasa snack yang gurih dan lezat membuat produk Bu Endang semakin dikenal luas dari mulut ke mulut.
                </p>
                <p>
                    Kini, SY Handmade hadir dengan platform website modern untuk memudahkan pelanggan melihat katalog, menentukan kombinasi pesanan snack tanpa repot, serta memesan karya rajut unik dengan pilihan warna dan ukuran custom sesuai kepribadian masing-masing.
                </p>
            </div>
        </div>

        <!-- Right Column: Photo with Center Gradient Fade Out -->
        <div class="lg:col-span-5 relative min-h-[320px] lg:min-h-full overflow-hidden bg-[#051226]">
            <!-- Image -->
            <img src="{{ asset('images/bg-pillars.jpg') }}" 
                 alt="Dedikasi Dapur & Rajutan Bu Endang" 
                 class="w-full h-full object-cover object-center scale-105 hover:scale-110 transition-transform duration-700">

            <!-- Desktop Center Dividing Line Gradient Fade Out (Left Edge of Photo) -->
            <div class="hidden lg:block absolute inset-y-0 left-0 w-32 xl:w-44 bg-gradient-to-r from-[#051226] via-[#051226]/80 to-transparent pointer-events-none"></div>

            <!-- Mobile Dividing Line Gradient Fade Out (Top Edge of Photo) -->
            <div class="lg:hidden absolute inset-x-0 top-0 h-24 bg-gradient-to-b from-[#051226] via-[#051226]/80 to-transparent pointer-events-none"></div>

            <!-- Subtle Vignette / Edge Shadow -->
            <div class="absolute inset-0 bg-gradient-to-t from-[#051226]/40 via-transparent to-[#051226]/20 pointer-events-none"></div>
        </div>

    </div>
</div>
@endsection
