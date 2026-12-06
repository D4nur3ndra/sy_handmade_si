<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#1768B5">
    <title><?php echo $__env->yieldContent('title', 'Autentikasi'); ?> | SY Handmade</title>

    <link rel="icon" type="image/png" href="<?php echo e(asset('images/logo.png')); ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body class="bg-brand-bg text-brand-text font-sans antialiased min-h-screen flex flex-col justify-center py-12 sm:px-6 lg:px-8">

    <div class="sm:mx-auto sm:w-full sm:max-w-md text-center">
        <a href="<?php echo e(route('home')); ?>" class="inline-flex items-center gap-3 group">
            <img class="h-14 w-14 object-contain group-hover:scale-105 transition-transform" src="<?php echo e(asset('images/logo.png')); ?>" alt="SY Handmade">
            <span class="font-heading font-extrabold text-2xl text-brand-navy">
                SY <span class="text-brand-cyan">Handmade</span>
            </span>
        </a>
        <h2 class="mt-4 font-heading text-xl font-bold text-brand-navy">
            <?php echo $__env->yieldContent('page_heading', 'Masuk ke Akun Anda'); ?>
        </h2>
        <p class="mt-1 text-xs text-brand-secondary">
            <?php echo $__env->yieldContent('page_subheading', 'Kerajinan Tangan Rajut & Layanan Snack Catering'); ?>
        </p>
    </div>

    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md px-4">
        <!-- Alerts -->
        <?php if(session('success')): ?>
            <div class="mb-4 flex items-center gap-3 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl text-xs sm:text-sm" role="alert">
                <i data-lucide="check-circle-2" class="w-5 h-5 text-emerald-600 shrink-0"></i>
                <div><?php echo e(session('success')); ?></div>
            </div>
        <?php endif; ?>

        <?php if(session('error')): ?>
            <div class="mb-4 flex items-center gap-3 p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-xl text-xs sm:text-sm" role="alert">
                <i data-lucide="alert-circle" class="w-5 h-5 text-rose-600 shrink-0"></i>
                <div><?php echo e(session('error')); ?></div>
            </div>
        <?php endif; ?>

        <?php if(isset($errors) && $errors->any()): ?>
            <div class="mb-4 p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-xl text-xs">
                <div class="font-bold mb-1 flex items-center gap-1.5">
                    <i data-lucide="alert-octagon" class="w-4 h-4 text-rose-600"></i> Mohon periksa kesalahan berikut:
                </div>
                <ul class="list-disc list-inside space-y-0.5 text-rose-700">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $err): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($err); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <div class="bg-white py-8 px-6 sm:px-10 shadow-lg rounded-2xl border border-brand-border">
            <?php echo $__env->yieldContent('content'); ?>
        </div>

        <div class="mt-6 text-center text-xs text-brand-secondary">
            <a href="<?php echo e(route('home')); ?>" class="hover:underline flex items-center justify-center gap-1">
                <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Kembali ke Beranda Utama
            </a>
        </div>
    </div>

    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>

<?php /**PATH E:\KULIAH\TUGAS\SEMESTER 3\UAS IP\Rendra\SY_Handmade\resources\views/layouts/auth.blade.php ENDPATH**/ ?>