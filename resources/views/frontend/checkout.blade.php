@extends('layouts.frontend')

@section('title', 'Formulir Pemesanan & Checkout - SY Handmade')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10" x-data="{ submitting: false }">
    <div class="mb-8">
        <h1 class="font-heading font-extrabold text-2xl sm:text-3xl text-brand-navy">Formulir Checkout Pesanan</h1>
        <p class="text-xs sm:text-sm text-brand-secondary mt-1">Lengkapi informasi kebutuhan dan jadwal pengambilan pesanan Anda di Rumah Produksi Bu Endang.</p>
    </div>

    <form action="{{ route('checkout.process') }}" method="POST" @submit="submitting = true">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <!-- Left: Checkout Information Form -->
            <div class="lg:col-span-7 space-y-6">
                <!-- Customer Contact Details -->
                <div class="bg-white rounded-3xl border border-brand-border p-6 sm:p-8 shadow-xs space-y-4">
                    <h3 class="font-heading font-bold text-base text-brand-navy flex items-center gap-2 pb-3 border-b border-gray-100">
                        <i data-lucide="user" class="w-4 h-4 text-brand-ocean"></i> Informasi Pemesan
                    </h3>

                    @guest
                        <div class="p-3 rounded-xl bg-brand-iceblue text-xs text-brand-ocean flex items-center justify-between">
                            <span>Memesan sebagai Tamu (Guest). Anda tidak wajib memiliki akun.</span>
                            <a href="{{ route('member.login') }}" class="font-bold underline ml-2">Sudah punya akun? Masuk</a>
                        </div>
                    @endguest

                    <div>
                        <label for="customer_name" class="block text-xs font-bold text-brand-navy mb-1">
                            Nama Lengkap Pemesan <span class="text-rose-500">*</span>
                        </label>
                        <input id="customer_name" name="customer_name" type="text" required
                               value="{{ old('customer_name', $user ? $user->name : '') }}"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-brand-border focus:border-brand-ocean focus:ring-2 focus:ring-brand-ocean/20 text-sm outline-none transition-all"
                               placeholder="Contoh: Ibu Ratna Hendrawan">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="customer_phone" class="block text-xs font-bold text-brand-navy mb-1">
                                Nomor WhatsApp / HP <span class="text-rose-500">*</span>
                            </label>
                            <input id="customer_phone" name="customer_phone" type="text" required
                                   value="{{ old('customer_phone', $user ? $user->phone : '') }}"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-brand-border focus:border-brand-ocean focus:ring-2 focus:ring-brand-ocean/20 text-sm outline-none transition-all"
                                   placeholder="085866824857">
                            <p class="text-[10px] text-gray-400 mt-1">Digunakan untuk konfirmasi pesanan ke Bu Endang (085866824857)</p>
                        </div>

                        <div>
                            <label for="customer_email" class="block text-xs font-bold text-brand-navy mb-1">
                                Alamat Email (Opsional)
                            </label>
                            <input id="customer_email" name="customer_email" type="email"
                                   value="{{ old('customer_email', $user ? $user->email : '') }}"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-brand-border focus:border-brand-ocean focus:ring-2 focus:ring-brand-ocean/20 text-sm outline-none transition-all"
                                   placeholder="nama@email.com">
                        </div>
                    </div>
                </div>

                <!-- Pickup Schedule Details -->
                <div class="bg-white rounded-3xl border border-brand-border p-6 sm:p-8 shadow-xs space-y-4">
                    <h3 class="font-heading font-bold text-base text-brand-navy flex items-center gap-2 pb-3 border-b border-gray-100">
                        <i data-lucide="calendar" class="w-4 h-4 text-brand-ocean"></i> Jadwal Pengambilan (Pickup)
                    </h3>

                    <div class="p-3.5 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-900 leading-relaxed space-y-1.5">
                        <div class="flex items-start gap-1.5">
                            <i data-lucide="alert-triangle" class="w-4 h-4 shrink-0 text-amber-600 mt-0.5"></i>
                            <div>
                                <strong>Ketentuan Pemesanan & Pengambilan:</strong>
                                <ul class="list-disc list-inside mt-1 space-y-0.5 text-[11px]">
                                    <li>Layanan <strong>Menerima Pesanan 24 Jam</strong>.</li>
                                    <li><strong>Maksimal Hari Order catering H-3</strong> sebelum hari acara.</li>
                                    <li><strong>Maksimal Hari Order Souvenir</strong> dibicarakan lanjut oleh Bu Endang.</li>
                                    <li>Pengambilan sendiri (pickup) di: <em>Jl. Lamper Mijen No.334a, Lamper Tengah, Kec. Semarang Sel., Kota Semarang</em>.</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="requested_date" class="block text-xs font-bold text-brand-navy mb-1">
                                Tanggal Kebutuhan / Pickup <span class="text-rose-500">*</span>
                            </label>
                            <input id="requested_date" name="requested_date" type="date" required
                                   min="{{ date('Y-m-d') }}"
                                   value="{{ old('requested_date', date('Y-m-d', strtotime('+3 days'))) }}"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-brand-border focus:border-brand-ocean focus:ring-2 focus:ring-brand-ocean/20 text-sm outline-none transition-all">
                        </div>

                        <div>
                            <label for="pickup_time" class="block text-xs font-bold text-brand-navy mb-1">
                                Jam Perkiraan Pengambilan <span class="text-rose-500">*</span>
                            </label>
                            <select id="pickup_time" name="pickup_time" required
                                    class="w-full px-3.5 py-2.5 rounded-xl border border-brand-border focus:border-brand-ocean focus:ring-2 focus:ring-brand-ocean/20 text-sm outline-none bg-white transition-all">
                                <option value="08:00 - 09:00">Pagi (08:00 - 09:00 WIB)</option>
                                <option value="09:00 - 10:00" selected>Pagi (09:00 - 10:00 WIB)</option>
                                <option value="10:00 - 11:00">Pagi (10:00 - 11:00 WIB)</option>
                                <option value="11:00 - 12:00">Siang (11:00 - 12:00 WIB)</option>
                                <option value="13:00 - 14:00">Siang (13:00 - 14:00 WIB)</option>
                                <option value="14:00 - 15:00">Sore (14:00 - 15:00 WIB)</option>
                                <option value="15:00 - 16:00">Sore (15:00 - 16:00 WIB)</option>
                                <option value="16:00 - 17:00">Sore (16:00 - 17:00 WIB)</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="notes" class="block text-xs font-bold text-brand-navy mb-1">
                            Catatan Acara / Pesan Tambahan (Opsional):
                        </label>
                        <textarea id="notes" name="notes" rows="3"
                                  class="w-full px-3.5 py-2.5 rounded-xl border border-brand-border focus:border-brand-ocean focus:ring-2 focus:ring-brand-ocean/20 text-xs outline-none transition-all"
                                  placeholder="Contoh: Untuk konsumsi arisan warga RT 03 hari Sabtu pagi. Mohon kardus snack diberi label.">{{ old('notes') }}</textarea>
                    </div>

                    <div class="pt-2 text-xs text-brand-secondary">
                        <span class="font-bold text-brand-navy block">Alamat Rumah Produksi Bu Endang:</span>
                        <span>{{ $businessAddress }}</span>
                    </div>
                </div>
            </div>

            <!-- Right: Order Items Review & Submit -->
            <div class="lg:col-span-5">
                <div class="bg-white rounded-3xl border border-brand-border p-6 shadow-sm space-y-5 sticky top-28">
                    <h3 class="font-heading font-bold text-base text-brand-navy pb-3 border-b border-gray-100 flex items-center justify-between">
                        <span>Detail Item ({{ count($cart) }})</span>
                        <a href="{{ route('cart.index') }}" class="text-xs text-brand-ocean font-normal hover:underline">Edit Keranjang</a>
                    </h3>

                    <!-- Mini Cart List -->
                    <div class="space-y-3 max-h-72 overflow-y-auto pr-1 text-xs custom-scrollbar">
                        @foreach($cart as $item)
                            <div class="flex items-center justify-between gap-3 pb-2 border-b border-gray-100">
                                <div class="flex items-center gap-2 min-w-0">
                                    <img src="{{ $item['photo_url'] }}" alt="{{ $item['name'] }}" class="w-10 h-10 rounded-lg object-cover bg-brand-iceblue shrink-0">
                                    <div class="min-w-0">
                                        <p class="font-bold text-brand-navy truncate">{{ $item['name'] }}</p>
                                        <p class="text-[11px] text-gray-500">
                                            @if($item['price'] > 0)
                                                {{ $item['quantity'] }}x @ Rp {{ number_format($item['price'], 0, ',', '.') }}
                                            @else
                                                {{ $item['quantity'] }} pcs
                                            @endif
                                        </p>
                                    </div>
                                </div>
                                <span class="font-bold text-brand-navy shrink-0">
                                    @if(($item['price'] * $item['quantity']) > 0)
                                        Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}
                                    @else
                                        <span class="text-amber-700 text-xs font-bold">Via WA</span>
                                    @endif
                                </span>
                            </div>
                        @endforeach
                    </div>

                    <!-- Total Breakdown -->
                    <div class="pt-3 border-t border-gray-100 space-y-2 text-xs">
                        <div class="flex justify-between text-brand-secondary">
                            <span>Layanan Pengambilan</span>
                            <span class="font-bold text-emerald-600">Ambil Sendiri (Gratis)</span>
                        </div>
                        <div class="pt-2 flex justify-between items-baseline">
                            <div>
                                <span class="font-heading font-extrabold text-sm text-brand-navy block">Estimasi Total</span>
                                <span class="text-[10px] text-brand-secondary">Belum termasuk revisi khusus Bu Endang</span>
                            </div>
                            <span class="font-heading font-extrabold text-xl text-brand-ocean">
                                @if($total > 0)
                                    Rp {{ number_format($total, 0, ',', '.') }}
                                @else
                                    <span class="text-base text-amber-700">Konfirmasi via WA</span>
                                @endif
                            </span>
                        </div>
                    </div>

                    <div class="p-3 rounded-xl bg-brand-iceblue border border-brand-cyan/30 text-[11px] text-brand-navy">
                        <p class="font-semibold mb-1">Langkah Selanjutnya:</p>
                        <p class="text-brand-secondary leading-relaxed">
                            Setelah tombol ditekan, pesanan akan tersimpan di database dan membuka WhatsApp untuk konfirmasi langsung ke Bu Endang.
                        </p>
                    </div>

                    <button type="submit" :disabled="submitting"
                            class="w-full py-3.5 px-4 rounded-xl bg-brand-ocean hover:bg-brand-navy text-white font-bold text-sm shadow-md transition-all flex items-center justify-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed">
                        <span x-show="!submitting" class="flex items-center gap-2">
                            <i data-lucide="check-circle" class="w-4 h-4"></i> Buat Pesanan & Buka WhatsApp
                        </span>
                        <span x-show="submitting" x-cloak class="flex items-center gap-2">
                            <i data-lucide="loader-2" class="w-4 h-4 animate-spin"></i> Menyimpan Pesanan...
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

