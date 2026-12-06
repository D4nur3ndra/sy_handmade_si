@extends('layouts.frontend')

@section('title', 'Testimoni Pelanggan - SY Handmade')

@section('content')
<div class="bg-brand-iceblue/40 border-b border-brand-border py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="font-heading font-extrabold text-2xl sm:text-3xl text-brand-navy">Ulasan & Testimoni Pelanggan</h1>
        <p class="text-xs sm:text-sm text-brand-secondary mt-1">
            Pengalaman nyata ibu-ibu arisan, panitia rapat, dan pelanggan setia Bu Endang.
        </p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    @if($testimonials->isEmpty())
        <div class="bg-white rounded-3xl border border-brand-border p-12 text-center text-brand-secondary">
            <i data-lucide="message-square" class="w-12 h-12 mx-auto text-gray-300 mb-2"></i>
            <p class="font-bold text-sm text-brand-navy">Belum ada testimoni yang dipublikasikan</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($testimonials as $testi)
                <div class="bg-white p-6 rounded-2xl border border-brand-border shadow-xs flex flex-col justify-between">
                    <div>
                        <div class="flex items-center gap-1 text-amber-400 mb-3">
                            @for($i=1; $i<=$testi->rating; $i++)
                                <i data-lucide="star" class="w-4 h-4 fill-amber-400"></i>
                            @endfor
                        </div>
                        <p class="text-xs sm:text-sm text-brand-text leading-relaxed italic mb-4">
                            "{{ $testi->content }}"
                        </p>
                    </div>

                    <div class="pt-3 border-t border-brand-border/60">
                        <span class="block font-heading font-bold text-xs text-brand-navy">{{ $testi->customer_name }}</span>
                        <span class="text-[11px] text-brand-secondary">{{ $testi->event_type ?: 'Pelanggan Setia' }}</span>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $testimonials->links() }}
        </div>
    @endif
</div>
@endsection

