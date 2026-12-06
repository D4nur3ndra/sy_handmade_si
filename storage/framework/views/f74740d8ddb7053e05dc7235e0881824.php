<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag; ?>
<?php foreach($attributes->onlyProps([
    'titleLine1' => 'Kreasi Tangan',
    'titleLine2' => 'Dibuat Sepenuh <span class="bg-gradient-to-r from-brand-cyan via-brand-lightblue to-white bg-clip-text text-transparent">Keikhlasan</span>',
    'image' => asset('images/hero-cinematic.jpg'),
    'ctaPrimaryText' => 'Lihat Kreasi',
    'ctaPrimaryUrl' => route('catalog.handmade'),
    'ctaSecondaryText' => 'Menu Snack Catering',
    'ctaSecondaryUrl' => route('catalog.snack'),
    'businessPhone' => '085866824857',
]) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $attributes = $attributes->exceptProps([
    'titleLine1' => 'Kreasi Tangan',
    'titleLine2' => 'Dibuat Sepenuh <span class="bg-gradient-to-r from-brand-cyan via-brand-lightblue to-white bg-clip-text text-transparent">Keikhlasan</span>',
    'image' => asset('images/hero-cinematic.jpg'),
    'ctaPrimaryText' => 'Lihat Kreasi',
    'ctaPrimaryUrl' => route('catalog.handmade'),
    'ctaSecondaryText' => 'Menu Snack Catering',
    'ctaSecondaryUrl' => route('catalog.snack'),
    'businessPhone' => '085866824857',
]); ?>
<?php foreach (array_filter(([
    'titleLine1' => 'Kreasi Tangan',
    'titleLine2' => 'Dibuat Sepenuh <span class="bg-gradient-to-r from-brand-cyan via-brand-lightblue to-white bg-clip-text text-transparent">Keikhlasan</span>',
    'image' => asset('images/hero-cinematic.jpg'),
    'ctaPrimaryText' => 'Lihat Kreasi',
    'ctaPrimaryUrl' => route('catalog.handmade'),
    'ctaSecondaryText' => 'Menu Snack Catering',
    'ctaSecondaryUrl' => route('catalog.snack'),
    'businessPhone' => '085866824857',
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $__defined_vars = get_defined_vars(); ?>
<?php foreach ($attributes as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
} ?>
<?php unset($__defined_vars); ?>

<!-- Cinematic Photo Hero Section with Multi-layer Navy Gradient Overlay -->
<section class="hero-section relative overflow-hidden bg-[#051226] text-white min-h-[520px] sm:min-h-[580px] lg:min-h-[660px] flex items-center">
    <!-- Background Photo with Cinematic Dark Navy Gradient -->
    <div class="absolute inset-0 z-0 overflow-hidden">
        <img src="<?php echo e($image); ?>" 
             alt="SY Handmade & Snack Catering Bu Endang" 
             class="hero-bg-photo w-full h-full object-cover object-center lg:object-right will-change-transform"
             loading="eager"
             fetchpriority="high">
        <!-- Multi-layer Gradient Overlay: Deep navy on left, translucent reveal on right -->
        <div class="absolute inset-0 cinematic-hero-overlay"></div>
    </div>

    <!-- Main Content Container (Left-aligned dramatic composition) -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 sm:py-28 lg:py-32 relative z-10 w-full">
        <div class="max-w-2xl lg:max-w-3xl space-y-8 text-left">
            <!-- Massive Dominant Cinematic Headline -->
            <h1 class="font-heading font-black text-4xl sm:text-6xl md:text-7xl lg:text-[76px] text-white tracking-tight leading-[1.05] sm:leading-[1.0] drop-shadow-md uppercase">
                <span class="motion-mask">
                    <span class="hero-title-line block text-white"><?php echo e($titleLine1); ?></span>
                </span>
                <span class="motion-mask mt-1 sm:mt-2">
                    <span class="hero-title-line block text-white">
                        <?php echo $titleLine2; ?>

                    </span>
                </span>
            </h1>

            <!-- CTA Buttons with Micro-interactions -->
            <div class="flex flex-wrap items-center gap-4 pt-2">
                <a href="<?php echo e($ctaPrimaryUrl); ?>" 
                   class="hero-cta px-8 py-4 rounded-full bg-gradient-to-r from-brand-cyan to-brand-ocean hover:from-white hover:to-brand-cyan text-brand-navy font-black text-xs sm:text-sm tracking-wider uppercase shadow-xl shadow-cyan-500/25 hover:shadow-cyan-400/40 hover:-translate-y-0.5 transition-all duration-300 flex items-center gap-2.5 group">
                    <span><?php echo e($ctaPrimaryText); ?></span>
                    <i data-lucide="arrow-right" class="w-4 h-4 text-brand-navy group-hover:translate-x-1.5 transition-transform"></i>
                </a>

                <a href="<?php echo e($ctaSecondaryUrl); ?>" 
                   class="hero-cta px-7 py-4 rounded-full bg-white/10 hover:bg-white/20 border border-white/25 hover:border-white/50 text-white font-bold text-xs sm:text-sm tracking-wide shadow-md hover:-translate-y-0.5 transition-all duration-300 flex items-center gap-2 backdrop-blur-md group">
                    <i data-lucide="utensils" class="w-4 h-4 text-brand-cyan group-hover:scale-110 transition-transform"></i>
                    <span><?php echo e($ctaSecondaryText); ?></span>
                </a>
            </div>
        </div>
    </div>
</section>
<?php /**PATH E:\KULIAH\TUGAS\SEMESTER 3\UAS IP\Rendra\SY_Handmade\resources\views/components/hero-cinematic.blade.php ENDPATH**/ ?>