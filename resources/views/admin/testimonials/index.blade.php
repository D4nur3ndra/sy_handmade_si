@extends('layouts.admin')

@section('title', 'Manajemen Testimoni - SY Handmade')
@section('page-title', 'Testimoni Pelanggan')

@section('content')
<div class="space-y-6" x-data="{ createModal: false }">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-heading font-bold text-brand-navy">Ulasan & Testimoni Pelanggan</h2>
            <p class="text-xs text-brand-secondary mt-1">Ulasan dari pelanggan yang memesan produk rajutan dan snack catering SY Handmade.</p>
        </div>
        <button @click="createModal = true" class="inline-flex items-center gap-2 px-4 py-2.5 bg-brand-cyan hover:bg-brand-ocean text-white rounded-xl text-sm font-semibold shadow-sm transition-colors">
            <i data-lucide="plus" class="w-4 h-4"></i> Tambah Testimoni Manual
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

    {{-- Grid Testimoni --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($testimonials as $testi)
            <div class="bg-white rounded-2xl border border-brand-border shadow-sm p-5 flex flex-col justify-between space-y-4">
                <div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-1 text-amber-400">
                            @for($i = 1; $i <= 5; $i++)
                                <i data-lucide="star" class="w-4 h-4 {{ $i <= $testi->rating ? 'fill-current' : 'text-slate-200' }}"></i>
                            @endfor
                        </div>
                        <div class="flex items-center gap-1.5">
                            @if($testi->is_featured)
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800">Unggulan</span>
                            @endif
                            @if($testi->is_approved)
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">Tampil</span>
                            @else
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700">Draf</span>
                            @endif
                        </div>
                    </div>

                    <p class="text-xs text-slate-700 italic mt-3 line-clamp-4">
                        "{{ $testi->content }}"
                    </p>
                </div>

                <div class="pt-3 border-t border-brand-border">
                    <div class="flex items-center justify-between text-xs">
                        <div>
                            <span class="font-bold text-brand-navy block">{{ $testi->customer_name }}</span>
                            <span class="text-[11px] text-brand-secondary">{{ $testi->event_type ?? 'Pelanggan SY Handmade' }}</span>
                        </div>
                        <span class="text-[10px] text-slate-400">{{ $testi->created_at->format('d M Y') }}</span>
                    </div>

                    <div class="flex items-center justify-between pt-3 mt-2 border-t border-brand-border/60 text-xs">
                        <form action="{{ route('admin.testimonials.toggle-featured', $testi->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="text-slate-600 hover:text-amber-600 font-medium">
                                {{ $testi->is_featured ? 'Batal Unggulan' : 'Jadikan Unggulan' }}
                            </button>
                        </form>
                        <div class="flex items-center gap-2">
                            <form action="{{ route('admin.testimonials.toggle-approval', $testi->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="font-medium {{ $testi->is_approved ? 'text-amber-700' : 'text-emerald-700' }}">
                                    {{ $testi->is_approved ? 'Sembunyikan' : 'Setujui' }}
                                </button>
                            </form>
                            <form action="{{ route('admin.testimonials.destroy', $testi->id) }}" method="POST" onsubmit="return confirm('Hapus testimoni ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-600 hover:text-rose-700 font-medium">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full py-12 text-center text-brand-secondary bg-white rounded-2xl border border-brand-border">
                <i data-lucide="message-square" class="w-12 h-12 mx-auto mb-3 text-slate-300"></i>
                <p>Belum ada testimoni pelanggan.</p>
            </div>
        @endforelse
    </div>

    @if($testimonials->hasPages())
        <div class="p-4 bg-white rounded-2xl border border-brand-border shadow-sm">
            {{ $testimonials->links() }}
        </div>
    @endif

    {{-- Modal Tambah Testimoni --}}
    <div x-show="createModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm">
        <div @click.away="createModal = false" class="bg-white rounded-2xl max-w-md w-full p-6 space-y-4 shadow-xl">
            <div class="flex items-center justify-between border-b border-brand-border pb-3">
                <h3 class="font-heading font-bold text-brand-navy">Tambah Testimoni Baru</h3>
                <button @click="createModal = false" class="text-slate-400 hover:text-slate-600">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <form action="{{ route('admin.testimonials.store') }}" method="POST" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-brand-navy mb-1">Nama Pelanggan *</label>
                    <input type="text" name="customer_name" placeholder="Contoh: Ibu Rina Hartono" required class="w-full px-3 py-2 rounded-xl border border-brand-border text-xs focus:ring-2 focus:ring-brand-cyan/20">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-brand-navy mb-1">Jenis Acara / Pesanan</label>
                    <input type="text" name="event_type" placeholder="Contoh: Arisan Keluarga / Souvenir Pernikahan" class="w-full px-3 py-2 rounded-xl border border-brand-border text-xs">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-brand-navy mb-1">Bintang Penilaian (Rating) *</label>
                    <select name="rating" required class="w-full px-3 py-2 rounded-xl border border-brand-border text-xs">
                        <option value="5">★★★★★ (5 Bintang - Sangat Puas)</option>
                        <option value="4">★★★★☆ (4 Bintang - Puas)</option>
                        <option value="3">★★★☆☆ (3 Bintang - Cukup)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-brand-navy mb-1">Ulasan / Testimoni *</label>
                    <textarea name="content" rows="3" placeholder="Pesan kesan pelanggan terhadap rajutan atau snack Bu Endang..." required class="w-full px-3 py-2 rounded-xl border border-brand-border text-xs"></textarea>
                </div>

                <div class="flex items-center gap-2 pt-1">
                    <input type="checkbox" name="is_featured" id="is_featured" value="1" class="rounded text-brand-cyan focus:ring-brand-cyan/20">
                    <label for="is_featured" class="text-xs text-brand-navy font-medium">Tampilkan di Halaman Depan (Unggulan)</label>
                </div>

                <div class="flex justify-end gap-2 pt-2 border-t border-brand-border">
                    <button type="button" @click="createModal = false" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-semibold">
                        Batal
                    </button>
                    <button type="submit" class="px-4 py-2 bg-brand-cyan hover:bg-brand-ocean text-white rounded-xl text-xs font-semibold flex items-center gap-1.5 shadow-sm">
                        <i data-lucide="check" class="w-4 h-4"></i> Simpan Testimoni
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

