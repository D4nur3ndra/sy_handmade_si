@php
    $layout = auth()->user()->isAdmin() ? 'layouts.admin' : (auth()->user()->isWorker() ? 'layouts.worker' : 'layouts.member');
@endphp

@extends($layout)

@section('title', 'Kelola Profil & Keamanan Akun')
@section('header_title', 'Profil & Pengaturan Akun')

@section('content')
<div class="max-w-4xl mx-auto space-y-8">

    <!-- Profile Photo Section (Direct MySQL LONGBLOB) -->
    <div class="bg-white rounded-2xl border border-brand-border p-6 sm:p-8 shadow-xs" x-data="{ photoPreview: null, isUploading: false }">
        <h3 class="font-heading font-bold text-lg text-brand-navy mb-1 flex items-center gap-2">
            <i data-lucide="camera" class="w-5 h-5 text-brand-ocean"></i> Foto Profil Akun
        </h3>
        <p class="text-xs text-brand-secondary mb-6">
            Foto disimpan aman dalam format database terenkripsi (MySQL LONGBLOB). Format hanya JPG, JPEG, PNG dengan ukuran maksimal 2 MB.
        </p>

        <div class="flex flex-col sm:flex-row items-center gap-6">
            <div class="relative w-28 h-28 rounded-full border-4 border-brand-iceblue overflow-hidden shadow-md shrink-0">
                <template x-if="photoPreview">
                    <img :src="photoPreview" class="w-full h-full object-cover">
                </template>
                <template x-if="!photoPreview">
                    <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="w-full h-full object-cover">
                </template>
            </div>

            <div class="space-y-3 text-center sm:text-left">
                <form action="{{ route(auth()->user()->role . '.profile.photo.update') }}" method="POST" enctype="multipart/form-data" class="flex flex-wrap items-center gap-2 justify-center sm:justify-start">
                    @csrf
                    <input type="file" id="photoInput" name="photo" accept="image/jpeg,image/png,image/jpg" class="hidden"
                           @change="
                               const file = $event.target.files[0];
                               if (file) {
                                   if (file.size > 2097152) {
                                       alert('Ukuran file melebihi 2 MB!');
                                       $event.target.value = '';
                                       return;
                                   }
                                   const reader = new FileReader();
                                   reader.onload = (e) => { photoPreview = e.target.result; isUploading = true; };
                                   reader.readAsDataURL(file);
                               }
                           ">
                    <label for="photoInput" class="cursor-pointer px-4 py-2 rounded-xl border border-brand-ocean text-brand-ocean font-bold text-xs hover:bg-brand-iceblue transition-all flex items-center gap-1.5">
                        <i data-lucide="upload" class="w-3.5 h-3.5"></i> Pilih Foto Baru
                    </label>

                    <button type="submit" x-show="isUploading" x-cloak class="px-4 py-2 rounded-xl bg-brand-ocean text-white font-bold text-xs hover:bg-brand-navy transition-all flex items-center gap-1.5 shadow-xs">
                        <i data-lucide="check" class="w-3.5 h-3.5"></i> Simpan Foto
                    </button>
                </form>

                @if($user->hasProfilePhoto())
                    <form action="{{ route(auth()->user()->role . '.profile.photo.delete') }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus foto profil?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-3 py-1.5 rounded-lg text-rose-600 hover:bg-rose-50 text-xs font-semibold flex items-center gap-1 mx-auto sm:mx-0">
                            <i data-lucide="trash-2" class="w-3.5 h-3.5"></i> Hapus Foto (Gunakan Avatar Inisial)
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    <!-- Basic Information Form -->
    <div class="bg-white rounded-2xl border border-brand-border p-6 sm:p-8 shadow-xs">
        <h3 class="font-heading font-bold text-lg text-brand-navy mb-1 flex items-center gap-2">
            <i data-lucide="user" class="w-5 h-5 text-brand-ocean"></i> Informasi Pribadi
        </h3>
        <p class="text-xs text-brand-secondary mb-6">
            Perbarui nama lengkap, alamat email aktif, dan nomor kontak WhatsApp Anda.
        </p>

        <form action="{{ route(auth()->user()->role . '.profile.update') }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-xs font-bold text-brand-navy mb-1">
                    Nama Lengkap
                </label>
                <input id="name" name="name" type="text" required value="{{ old('name', $user->name) }}"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-brand-border focus:border-brand-ocean focus:ring-2 focus:ring-brand-ocean/20 text-sm outline-none transition-all">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="email" class="block text-xs font-bold text-brand-navy mb-1">
                        Alamat Email (Unik)
                    </label>
                    <input id="email" name="email" type="email" required value="{{ old('email', $user->email) }}"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-brand-border focus:border-brand-ocean focus:ring-2 focus:ring-brand-ocean/20 text-sm outline-none transition-all">
                </div>

                <div>
                    <label for="phone" class="block text-xs font-bold text-brand-navy mb-1">
                        Nomor WhatsApp / HP
                    </label>
                    <input id="phone" name="phone" type="text" required value="{{ old('phone', $user->phone) }}"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-brand-border focus:border-brand-ocean focus:ring-2 focus:ring-brand-ocean/20 text-sm outline-none transition-all">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-brand-navy mb-1">
                    Hak Akses / Peran Akun
                </label>
                <input type="text" disabled value="{{ strtoupper($user->role) }}"
                       class="w-full px-3.5 py-2.5 rounded-xl bg-gray-50 border border-brand-border text-gray-500 text-sm cursor-not-allowed">
                <p class="text-[11px] text-gray-400 mt-1">Peran akun ditentukan secara permanen oleh sistem.</p>
            </div>

            <div class="pt-2">
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-brand-ocean hover:bg-brand-navy text-white font-bold text-xs shadow-xs transition-all flex items-center gap-2">
                    <i data-lucide="save" class="w-4 h-4"></i> Simpan Perubahan Profil
                </button>
            </div>
        </form>
    </div>

    <!-- Change Password Form -->
    <div class="bg-white rounded-2xl border border-brand-border p-6 sm:p-8 shadow-xs">
        <h3 class="font-heading font-bold text-lg text-brand-navy mb-1 flex items-center gap-2">
            <i data-lucide="key" class="w-5 h-5 text-brand-ocean"></i> Ganti Kata Sandi (Password)
        </h3>
        <p class="text-xs text-brand-secondary mb-6">
            Gunakan kata sandi yang kuat dengan minimal 8 karakter kombinasi huruf dan angka.
        </p>

        <form action="{{ route(auth()->user()->role . '.password.update') }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="current_password" class="block text-xs font-bold text-brand-navy mb-1">
                    Kata Sandi Saat Ini
                </label>
                <input id="current_password" name="current_password" type="password" required
                       class="w-full px-3.5 py-2.5 rounded-xl border border-brand-border focus:border-brand-ocean focus:ring-2 focus:ring-brand-ocean/20 text-sm outline-none transition-all"
                       placeholder="••••••••">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="new_password" class="block text-xs font-bold text-brand-navy mb-1">
                        Kata Sandi Baru
                    </label>
                    <input id="new_password" name="password" type="password" required
                           class="w-full px-3.5 py-2.5 rounded-xl border border-brand-border focus:border-brand-ocean focus:ring-2 focus:ring-brand-ocean/20 text-sm outline-none transition-all"
                           placeholder="Min. 8 karakter">
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-bold text-brand-navy mb-1">
                        Ulangi Kata Sandi Baru
                    </label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required
                           class="w-full px-3.5 py-2.5 rounded-xl border border-brand-border focus:border-brand-ocean focus:ring-2 focus:ring-brand-ocean/20 text-sm outline-none transition-all"
                           placeholder="••••••••">
                </div>
            </div>

            <div class="pt-2">
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-brand-navy hover:bg-brand-ocean text-white font-bold text-xs shadow-xs transition-all flex items-center gap-2">
                    <i data-lucide="shield" class="w-4 h-4"></i> Perbarui Kata Sandi
                </button>
            </div>
        </form>
    </div>

</div>
@endsection

