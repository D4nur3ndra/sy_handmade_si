<?php $__env->startSection('title', 'Daftar Akun Member - SY Handmade'); ?>
<?php $__env->startSection('page_heading', 'Daftar Akun Member'); ?>
<?php $__env->startSection('page_subheading', 'Dapatkan kemudahan pelacakan pesanan dan riwayat pembelian'); ?>

<?php $__env->startSection('content'); ?>
<form action="<?php echo e(route('member.register.submit')); ?>" method="POST" enctype="multipart/form-data" class="space-y-4" x-data="{ photoPreview: null }">
    <?php echo csrf_field(); ?>

    <!-- Profile Photo Upload (Optional) -->
    <div class="flex flex-col items-center mb-3">
        <div class="relative w-20 h-20 rounded-full border-2 border-brand-cyan overflow-hidden bg-brand-iceblue mb-2">
            <template x-if="photoPreview">
                <img :src="photoPreview" class="w-full h-full object-cover">
            </template>
            <template x-if="!photoPreview">
                <div class="w-full h-full flex items-center justify-center text-brand-secondary">
                    <i data-lucide="user" class="w-8 h-8 text-brand-ocean"></i>
                </div>
            </template>
        </div>
        <label for="photo" class="text-xs text-brand-ocean font-bold cursor-pointer hover:underline">
            Pilih Foto Profil (Opsional)
        </label>
        <p class="text-[10px] text-gray-400">JPG, JPEG, atau PNG (Maks 2 MB)</p>
        <input type="file" id="photo" name="photo" accept="image/jpeg,image/png,image/jpg" class="hidden"
               @change="
                   const file = $event.target.files[0];
                   if (file) {
                       const reader = new FileReader();
                       reader.onload = (e) => { photoPreview = e.target.result; };
                       reader.readAsDataURL(file);
                   }
               ">
    </div>

    <div>
        <label for="name" class="block text-xs font-bold text-brand-navy mb-1">
            Nama Lengkap <span class="text-rose-500">*</span>
        </label>
        <input id="name" name="name" type="text" required value="<?php echo e(old('name')); ?>"
               class="w-full px-3.5 py-2.5 rounded-xl border border-brand-border focus:border-brand-ocean focus:ring-2 focus:ring-brand-ocean/20 text-sm outline-none transition-all"
               placeholder="Contoh: Rina Kartika">
    </div>

    <div>
        <label for="email" class="block text-xs font-bold text-brand-navy mb-1">
            Alamat Email <span class="text-rose-500">*</span>
        </label>
        <input id="email" name="email" type="email" required value="<?php echo e(old('email')); ?>"
               class="w-full px-3.5 py-2.5 rounded-xl border border-brand-border focus:border-brand-ocean focus:ring-2 focus:ring-brand-ocean/20 text-sm outline-none transition-all"
               placeholder="nama@email.com">
    </div>

    <div>
        <label for="phone" class="block text-xs font-bold text-brand-navy mb-1">
            Nomor WhatsApp / HP Aktif <span class="text-rose-500">*</span>
        </label>
        <input id="phone" name="phone" type="text" required value="<?php echo e(old('phone')); ?>"
               class="w-full px-3.5 py-2.5 rounded-xl border border-brand-border focus:border-brand-ocean focus:ring-2 focus:ring-brand-ocean/20 text-sm outline-none transition-all"
               placeholder="085866824857">
        <p class="text-[10px] text-gray-400 mt-1">Digunakan untuk konfirmasi pesanan via WhatsApp</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <div>
            <label for="password" class="block text-xs font-bold text-brand-navy mb-1">
                Kata Sandi <span class="text-rose-500">*</span>
            </label>
            <input id="password" name="password" type="password" required
                   class="w-full px-3.5 py-2.5 rounded-xl border border-brand-border focus:border-brand-ocean focus:ring-2 focus:ring-brand-ocean/20 text-sm outline-none transition-all"
                   placeholder="Min. 8 karakter">
        </div>
        <div>
            <label for="password_confirmation" class="block text-xs font-bold text-brand-navy mb-1">
                Ulangi Sandi <span class="text-rose-500">*</span>
            </label>
            <input id="password_confirmation" name="password_confirmation" type="password" required
                   class="w-full px-3.5 py-2.5 rounded-xl border border-brand-border focus:border-brand-ocean focus:ring-2 focus:ring-brand-ocean/20 text-sm outline-none transition-all"
                   placeholder="••••••••">
        </div>
    </div>

    <div class="pt-2">
        <button type="submit" class="w-full py-3 px-4 rounded-xl bg-brand-ocean hover:bg-brand-navy text-white font-bold text-sm shadow-md transition-all flex items-center justify-center gap-2">
            <i data-lucide="user-plus" class="w-4 h-4"></i> Buat Akun Member
        </button>
    </div>
</form>

<div class="mt-6 pt-4 border-t border-gray-100 text-center text-xs text-brand-secondary">
    Sudah memiliki akun?
    <a href="<?php echo e(route('member.login')); ?>" class="font-bold text-brand-ocean hover:underline ml-1">
        Masuk di Sini
    </a>
</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.auth', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\KULIAH\TUGAS\SEMESTER 3\UAS IP\Rendra\SY_Handmade\resources\views/auth/member-register.blade.php ENDPATH**/ ?>