@extends('layouts.admin')

@section('title', 'Detail Pesanan #' . $order->order_number . ' - SY Handmade')
@section('page-title', 'Detail Pesanan')

@section('content')
<div class="space-y-6" x-data="{ cancelModal: false }">
    {{-- Header & Navigation --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.orders.index') }}" class="p-2 rounded-xl bg-white border border-brand-border text-brand-secondary hover:text-brand-navy hover:bg-brand-bg transition-colors shadow-sm">
                <i data-lucide="arrow-left" class="w-5 h-5"></i>
            </a>
            <div>
                <div class="flex items-center gap-3">
                    <h2 class="text-xl font-heading font-bold text-brand-navy">Pesanan #{{ $order->order_number }}</h2>
                    @php
                        $statusClasses = [
                            'PENDING_CONFIRMATION' => 'bg-amber-100 text-amber-800 border-amber-200',
                            'WAITING_CUSTOMER_APPROVAL' => 'bg-purple-100 text-purple-800 border-purple-200',
                            'CONFIRMED' => 'bg-blue-100 text-blue-800 border-blue-200',
                            'IN_PRODUCTION' => 'bg-cyan-100 text-cyan-800 border-cyan-200',
                            'READY_FOR_PICKUP' => 'bg-indigo-100 text-indigo-800 border-indigo-200',
                            'COMPLETED' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                            'CANCELLED' => 'bg-rose-100 text-rose-800 border-rose-200',
                        ];
                        $statusLabels = [
                            'PENDING_CONFIRMATION' => 'Menunggu Review Bu Endang',
                            'WAITING_CUSTOMER_APPROVAL' => 'Menunggu Persetujuan Pelanggan',
                            'CONFIRMED' => 'Dikonfirmasi',
                            'IN_PRODUCTION' => 'Sedang Diproduksi',
                            'READY_FOR_PICKUP' => 'Siap Diambil di Toko',
                            'COMPLETED' => 'Selesai',
                            'CANCELLED' => 'Dibatalkan',
                        ];
                    @endphp
                    <span class="px-3 py-1 text-xs font-semibold rounded-full border {{ $statusClasses[$order->status] ?? 'bg-slate-100 text-slate-800' }}">
                        {{ $statusLabels[$order->status] ?? $order->status }}
                    </span>
                </div>
                <p class="text-xs text-brand-secondary mt-0.5">Dibuat pada {{ $order->created_at->format('d M Y, H:i') }} WIB</p>
            </div>
        </div>

        <div class="flex items-center gap-2">
            @if($order->customer_phone)
                @php
                    $cleanPhone = preg_replace('/^0/', '62', preg_replace('/[^\d]/', '', $order->customer_phone));
                    $waText = urlencode("Halo {$order->customer_name}, kami dari SY Handmade ingin mengonfirmasi pesanan #{$order->order_number}.");
                @endphp
                <a href="https://wa.me/{{ $cleanPhone }}?text={{ $waText }}" target="_blank" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium transition-colors shadow-sm">
                    <i data-lucide="message-circle" class="w-4 h-4"></i> Hubungi via WhatsApp
                </a>
            @endif

            @if(in_array($order->status, ['PENDING_CONFIRMATION', 'WAITING_CUSTOMER_APPROVAL', 'CONFIRMED']))
                <button @click="cancelModal = true" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-sm font-medium transition-colors">
                    <i data-lucide="x-circle" class="w-4 h-4"></i> Batalkan
                </button>
            @endif

            @if($order->status === 'CANCELLED')
                <form action="{{ route('admin.orders.destroy', $order->id) }}" method="POST" onsubmit="return confirm('PERINGATAN: Apakah Anda yakin ingin MENGHAPUS PERMANEN pesanan {{ $order->order_number }} dari database? Tindakan ini tidak dapat dibatalkan.');" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-sm font-bold transition-colors shadow-sm">
                        <i data-lucide="trash-2" class="w-4 h-4"></i> Hapus dari Database
                    </button>
                </form>
            @endif
        </div>
    </div>

    {{-- Alert Messages --}}
    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-xl text-emerald-800 text-sm flex items-center gap-2">
            <i data-lucide="check-circle" class="w-5 h-5 flex-shrink-0 text-emerald-600"></i>
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="p-4 bg-rose-50 border border-rose-200 rounded-xl text-rose-800 text-sm flex items-center gap-2">
            <i data-lucide="alert-circle" class="w-5 h-5 flex-shrink-0 text-rose-600"></i>
            {{ session('error') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Kolom Kiri & Tengah: Detail Item & Alur --}}
        <div class="lg:col-span-2 space-y-6">
            {{-- Daftar Produk yang Dipesan --}}
            <div class="bg-white rounded-2xl border border-brand-border shadow-sm p-6">
                <h3 class="font-heading font-bold text-brand-navy mb-4 flex items-center gap-2">
                    <i data-lucide="shopping-bag" class="w-5 h-5 text-brand-cyan"></i>
                    Daftar Produk Pesanan ({{ $order->items->count() }} item)
                </h3>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-brand-border text-left text-xs uppercase tracking-wider text-brand-secondary bg-brand-bg/50">
                                <th class="py-3 px-3">Produk</th>
                                <th class="py-3 px-3">Kustomisasi / Opsi</th>
                                <th class="py-3 px-3 text-center">Jumlah</th>
                                <th class="py-3 px-3 text-right">Harga Satuan</th>
                                <th class="py-3 px-3 text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-brand-border">
                            @foreach($order->items as $item)
                                <tr>
                                    <td class="py-3.5 px-3">
                                        <div class="font-medium text-brand-navy">{{ $item->item_name }}</div>
                                        <span class="inline-block mt-0.5 px-2 py-0.5 text-[10px] font-semibold uppercase rounded {{ $item->item_type === 'handmade' ? 'bg-cyan-50 text-brand-cyan' : 'bg-amber-50 text-amber-700' }}">
                                            {{ $item->item_type }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-3 text-xs text-brand-secondary">
                                        @if($item->item_options)
                                            @foreach($item->item_options as $key => $val)
                                                <div><span class="font-medium text-slate-700 capitalize">{{ str_replace('_', ' ', $key) }}:</span> {{ is_array($val) ? implode(', ', $val) : $val }}</div>
                                            @endforeach
                                        @else
                                            <span class="text-slate-400">-</span>
                                        @endif
                                        @if($item->notes)
                                            <div class="mt-1 italic text-slate-500">Catatan: {{ $item->notes }}</div>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-3 text-center font-medium">{{ $item->quantity }}</td>
                                    <td class="py-3.5 px-3 text-right">Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                                    <td class="py-3.5 px-3 text-right font-semibold text-brand-navy">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="border-t-2 border-brand-border">
                                <td colspan="4" class="py-3 px-3 text-right font-medium text-brand-secondary">Estimasi Awal:</td>
                                <td class="py-3 px-3 text-right font-semibold text-brand-secondary">Rp {{ number_format($order->estimated_total, 0, ',', '.') }}</td>
                            </tr>
                            @if($order->final_total)
                                <tr class="bg-brand-iceblue/30">
                                    <td colspan="4" class="py-3 px-3 text-right font-bold text-brand-navy text-base">Total Akhir Disepakati:</td>
                                    <td class="py-3 px-3 text-right font-extrabold text-brand-navy text-lg">Rp {{ number_format($order->final_total, 0, ',', '.') }}</td>
                                </tr>
                            @endif
                        </tfoot>
                    </table>
                </div>
            </div>

            {{-- Konfirmasi Harga & Tanggal Ambil (Khusus Bu Endang) --}}
            <div class="bg-gradient-to-br from-brand-iceblue/50 to-white rounded-2xl border border-brand-border shadow-sm p-6">
                <div class="flex items-center gap-2 mb-3">
                    <i data-lucide="calculator" class="w-5 h-5 text-brand-ocean"></i>
                    <h3 class="font-heading font-bold text-brand-navy">Konfirmasi Harga Final & Tanggal Selesai</h3>
                </div>
                <p class="text-xs text-brand-secondary mb-4">
                    Tinjau rincian di atas, hitung biaya produksi, dan masukkan harga final resmi. Setelah dikonfirmasi, status pesanan akan berubah menjadi <strong>Menunggu Persetujuan Pelanggan</strong>.
                </p>

                <form action="{{ route('admin.orders.pricing', $order->id) }}" method="POST" class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-end">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-brand-navy mb-1">Total Harga Final (Rp) *</label>
                        <input type="number" name="final_total" value="{{ old('final_total', $order->final_total ?? $order->estimated_total) }}" min="0" step="500" required class="w-full px-3.5 py-2.5 rounded-xl border border-brand-border focus:ring-2 focus:ring-brand-cyan/20 focus:border-brand-cyan text-sm font-semibold">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-brand-navy mb-1">Tanggal Siap Diambil *</label>
                        <input type="date" name="approved_date" value="{{ old('approved_date', $order->approved_date ? $order->approved_date->format('Y-m-d') : ($order->requested_date ? $order->requested_date->format('Y-m-d') : now()->addDays(3)->format('Y-m-d'))) }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-brand-border focus:ring-2 focus:ring-brand-cyan/20 focus:border-brand-cyan text-sm">
                    </div>
                    <div>
                        <button type="submit" class="w-full py-2.5 px-4 bg-brand-navy hover:bg-brand-ocean text-white rounded-xl text-sm font-semibold shadow-sm transition-colors flex items-center justify-center gap-2">
                            <i data-lucide="check" class="w-4 h-4"></i> Konfirmasi Harga
                        </button>
                    </div>
                </form>
            </div>

            {{-- Riwayat Pembayaran --}}
            <div class="bg-white rounded-2xl border border-brand-border shadow-sm p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-heading font-bold text-brand-navy flex items-center gap-2">
                        <i data-lucide="receipt" class="w-5 h-5 text-emerald-600"></i>
                        Riwayat Pembayaran ({{ $order->payments->count() }})
                    </h3>
                    <a href="{{ route('admin.payments.index') }}" class="text-xs text-brand-cyan hover:underline font-medium">Catat Pembayaran Baru</a>
                </div>

                @if($order->payments->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full text-xs">
                            <thead>
                                <tr class="border-b border-brand-border text-left uppercase text-brand-secondary bg-slate-50">
                                    <th class="py-2.5 px-3">No. Kwitansi</th>
                                    <th class="py-2.5 px-3">Tanggal</th>
                                    <th class="py-2.5 px-3">Metode</th>
                                    <th class="py-2.5 px-3">No. Referensi</th>
                                    <th class="py-2.5 px-3 text-right">Jumlah</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-brand-border">
                                @foreach($order->payments as $pmt)
                                    <tr>
                                        <td class="py-2.5 px-3 font-semibold text-brand-navy">{{ $pmt->payment_number }}</td>
                                        <td class="py-2.5 px-3">{{ $pmt->payment_date->format('d M Y') }}</td>
                                        <td class="py-2.5 px-3 uppercase font-medium">{{ $pmt->payment_method }}</td>
                                        <td class="py-2.5 px-3 text-slate-500">{{ $pmt->reference_number ?? '-' }}</td>
                                        <td class="py-2.5 px-3 text-right font-bold text-emerald-700">Rp {{ number_format($pmt->amount, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-xs text-slate-400 italic text-center py-3">Belum ada pembayaran yang dicatat untuk pesanan ini.</p>
                @endif
            </div>
        </div>

        {{-- Kolom Kanan: Info Pelanggan, Update Status, & Catatan --}}
        <div class="space-y-6">
            {{-- Update Status Pesanan --}}
            <div class="bg-white rounded-2xl border border-brand-border shadow-sm p-6">
                <h3 class="font-heading font-bold text-brand-navy mb-3 flex items-center gap-2">
                    <i data-lucide="refresh-cw" class="w-4 h-4 text-brand-ocean"></i>
                    Update Status Pesanan
                </h3>

                <form action="{{ route('admin.orders.status', $order->id) }}" method="POST" class="space-y-3">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-brand-secondary mb-1">Ubah Status Menjadi:</label>
                        <select name="status" class="w-full px-3.5 py-2.5 rounded-xl border border-brand-border text-sm font-medium focus:ring-2 focus:ring-brand-cyan/20">
                            @foreach([
                                'PENDING_CONFIRMATION' => '1. Menunggu Review Bu Endang',
                                'WAITING_CUSTOMER_APPROVAL' => '2. Menunggu Persetujuan Pelanggan',
                                'CONFIRMED' => '3. Dikonfirmasi (Siap Produksi)',
                                'IN_PRODUCTION' => '4. Sedang Diproduksi',
                                'READY_FOR_PICKUP' => '5. Siap Diambil di Toko',
                                'COMPLETED' => '6. Selesai Diambil',
                                'CANCELLED' => '7. Dibatalkan',
                            ] as $val => $lbl)
                                <option value="{{ $val }}" {{ $order->status === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-brand-secondary mb-1">Catatan Perubahan (opsional):</label>
                        <textarea name="status_notes" rows="2" placeholder="Catatan internal perubahan status..." class="w-full px-3 py-2 rounded-xl border border-brand-border text-xs"></textarea>
                    </div>
                    <button type="submit" class="w-full py-2.5 px-4 bg-brand-ocean hover:bg-brand-navy text-white rounded-xl text-sm font-semibold transition-colors flex items-center justify-center gap-2">
                        <i data-lucide="check" class="w-4 h-4"></i> Perbarui Status
                    </button>
                </form>
            </div>

            {{-- Informasi Pelanggan & Acara --}}
            <div class="bg-white rounded-2xl border border-brand-border shadow-sm p-6 space-y-4">
                <h3 class="font-heading font-bold text-brand-navy flex items-center gap-2">
                    <i data-lucide="user" class="w-4 h-4 text-brand-cyan"></i>
                    Informasi Pelanggan
                </h3>

                <div class="space-y-2.5 text-xs">
                    <div>
                        <span class="text-brand-secondary block">Nama Lengkap:</span>
                        <span class="font-semibold text-brand-navy text-sm">{{ $order->customer_name }}</span>
                    </div>
                    <div>
                        <span class="text-brand-secondary block">No. WhatsApp / Telepon:</span>
                        <span class="font-semibold text-slate-800">{{ $order->customer_phone }}</span>
                    </div>
                    <div>
                        <span class="text-brand-secondary block">Email:</span>
                        <span class="font-semibold text-slate-800">{{ $order->customer_email ?? '-' }}</span>
                    </div>
                    <div>
                        <span class="text-brand-secondary block">Tipe Akun:</span>
                        @if($order->customer_user_id)
                            <span class="inline-block px-2 py-0.5 bg-blue-50 text-blue-700 font-semibold rounded text-[10px]">Member Terdaftar</span>
                        @else
                            <span class="inline-block px-2 py-0.5 bg-slate-100 text-slate-700 font-semibold rounded text-[10px]">Tamu (Guest Checkout)</span>
                        @endif
                    </div>
                </div>

                <hr class="border-brand-border">

                <h4 class="font-heading font-semibold text-brand-navy text-xs uppercase tracking-wider">Detail Acara & Pengambilan</h4>
                <div class="space-y-2.5 text-xs">
                    <div>
                        <span class="text-brand-secondary block">Jenis Acara:</span>
                        <span class="font-semibold text-brand-navy">{{ $order->event_type ?? 'Umum / Pribadi' }}</span>
                    </div>
                    <div>
                        <span class="text-brand-secondary block">Tanggal Diperlukan (Pelanggan):</span>
                        <span class="font-semibold text-brand-navy">{{ $order->requested_date ? $order->requested_date->format('d F Y') : '-' }}</span>
                    </div>
                    <div>
                        <span class="text-brand-secondary block">Metode Penyerahan:</span>
                        <span class="font-semibold text-brand-navy flex items-center gap-1.5 mt-0.5">
                            <i data-lucide="store" class="w-3.5 h-3.5 text-brand-ocean"></i> Ambil Sendiri di Toko (Pickup)
                        </span>
                    </div>
                    @if($order->customer_notes)
                        <div>
                            <span class="text-brand-secondary block">Catatan Khusus Pelanggan:</span>
                            <div class="p-2.5 bg-brand-bg rounded-lg text-slate-700 italic mt-1">{{ $order->customer_notes }}</div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Pembatalan Pesanan --}}
    <div x-show="cancelModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm">
        <div @click.away="cancelModal = false" class="bg-white rounded-2xl max-w-md w-full p-6 space-y-4 shadow-xl">
            <div class="flex items-center gap-3 text-rose-600">
                <i data-lucide="alert-triangle" class="w-6 h-6"></i>
                <h3 class="font-heading font-bold text-lg text-slate-900">Batalkan Pesanan?</h3>
            </div>
            <p class="text-xs text-slate-600">
                Tindakan ini akan membatalkan pesanan #{{ $order->order_number }}. Berikan alasan pembatalan yang jelas untuk dicatat pada sistem.
            </p>
            <form action="{{ route('admin.orders.cancel', $order->id) }}" method="POST" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Alasan Pembatalan *</label>
                    <textarea name="cancellation_reason" rows="3" required placeholder="Contoh: Stok benang motif pesanan habis, kapasitas dapur catering penuh, dll..." class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs"></textarea>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="cancelModal = false" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-semibold">Tutup</button>
                    <button type="submit" class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-xs font-semibold">Ya, Batalkan Pesanan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

