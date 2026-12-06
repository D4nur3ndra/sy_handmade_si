<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#1768B5">
    <title><?php echo $__env->yieldContent('title', 'SY Handmade & Snack Catering'); ?> | Kerajinan Rajut & Catering Bu Endang</title>
    <meta name="description" content="<?php echo $__env->yieldContent('meta_description', 'Katalog kerajinan rajutan tangan dan aneka snack catering berkualitas untuk arisan, rapat, dan hajatan oleh Bu Endang.'); ?>">

    <!-- Web App Manifest -->
    <link rel="manifest" href="<?php echo e(asset('manifest.json')); ?>">
    <link rel="icon" type="image/png" href="<?php echo e(asset('images/logo.png')); ?>">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400&family=Poppins:ital,wght@0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">

    <!-- Vite Assets -->
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body class="bg-brand-bg text-brand-text flex flex-col min-h-screen selection:bg-brand-cyan selection:text-white" x-data="{ mobileMenu: false }">

    <!-- Top Ambient Gradient Accent Line -->
    <div id="nav-accent-line" class="h-1 bg-gradient-to-r from-brand-ocean via-brand-cyan to-amber-400 transition-all duration-300"></div>

    <!-- Layout compensation spacer (prevents content jump when header becomes fixed) -->
    <div id="nav-spacer" style="height:0;transition:height 0.38s cubic-bezier(0.4,0,0.2,1)"></div>

    <!-- Main Navigation Header -->
    <header id="main-nav"
            class="z-50 bg-white/95 backdrop-blur-xl border-b border-brand-border/80 shadow-[0_4px_25px_-5px_rgba(18,59,120,0.08)]"
            style="transition: top 0.38s cubic-bezier(0.4,0,0.2,1), left 0.38s cubic-bezier(0.4,0,0.2,1), right 0.38s cubic-bezier(0.4,0,0.2,1), border-radius 0.38s cubic-bezier(0.4,0,0.2,1), background 0.38s cubic-bezier(0.4,0,0.2,1), box-shadow 0.38s cubic-bezier(0.4,0,0.2,1), padding 0.38s cubic-bezier(0.4,0,0.2,1);">

        <div id="nav-inner" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between" style="transition: height 0.38s cubic-bezier(0.4,0,0.2,1);">

            <!-- Brand Logo -->
            <a href="<?php echo e(route('home')); ?>" class="flex items-center gap-3 group">
                <img src="<?php echo e(asset('images/logo.png')); ?>" alt="SY Handmade" id="nav-logo" class="h-12 w-12 object-contain group-hover:scale-105 group-hover:rotate-1 transition-all duration-300 drop-shadow-xs">
                <div>
                    <span id="nav-brand-name" class="font-heading font-extrabold text-xl sm:text-2xl tracking-tight text-brand-navy block leading-none" style="transition: color 0.38s;">
                        SY <span class="bg-gradient-to-r from-brand-ocean to-brand-cyan bg-clip-text text-transparent">Handmade</span>
                    </span>
                    <span id="nav-brand-sub" class="text-[11px] text-brand-secondary font-medium tracking-wide" style="transition: color 0.38s;">Craft & Snack Catering</span>
                </div>
            </a>

            <!-- Desktop Menu -->
            <nav id="nav-desktop" class="hidden md:flex items-center gap-1.5 font-medium text-[14px]">
                <a href="<?php echo e(route('home')); ?>"
                   id="nav-link-home"
                   class="nav-link px-4 py-2 rounded-full transition-all duration-200 <?php echo e(request()->routeIs('home') ? 'nav-link-active' : ''); ?>">
                    Home
                </a>

                <!-- Dropdown: Katalog Produk -->
                <div class="relative" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                    <button @click="open = !open"
                            class="nav-link flex items-center gap-1.5 px-4 py-2 rounded-full transition-all duration-200 <?php echo e(request()->routeIs('catalog.*') ? 'nav-link-active' : ''); ?>">
                        <span>Katalog Produk</span>
                        <i data-lucide="chevron-down" class="w-3.5 h-3.5 transition-transform duration-200" :class="open ? 'rotate-180' : ''"></i>
                    </button>
                    <div x-show="open"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                         x-transition:leave-end="opacity-0 translate-y-2 scale-95"
                         x-cloak
                         class="absolute left-0 mt-2 w-64 bg-white rounded-2xl shadow-2xl border-2 border-slate-200/90 p-2.5 z-[60] ring-2 ring-black/5 overflow-hidden">
                        <div class="h-1 bg-gradient-to-r from-brand-ocean to-brand-cyan rounded-full mb-2"></div>
                        <a href="<?php echo e(route('catalog.handmade')); ?>" class="flex items-start gap-3 p-3 rounded-xl bg-slate-50/60 hover:bg-cyan-50/80 transition-all group/item mb-1.5 <?php echo e(request()->routeIs('catalog.handmade*') ? 'bg-cyan-50 text-brand-ocean border border-brand-cyan/40' : 'text-slate-800'); ?>">
                            <div class="p-2 rounded-xl bg-cyan-100/80 text-brand-ocean shrink-0 group-hover/item:scale-110 transition-transform">
                                <i data-lucide="sparkles" class="w-4 h-4 text-brand-ocean"></i>
                            </div>
                            <div>
                                <span class="block font-extrabold text-sm text-slate-900 group-hover/item:text-brand-ocean transition-colors">Handmade Rajut</span>
                                <span class="text-xs text-slate-600 font-medium">Boneka, souvenir aksesoris & tas dompet</span>
                            </div>
                        </a>
                        <a href="<?php echo e(route('catalog.snack')); ?>" class="flex items-start gap-3 p-3 rounded-xl bg-slate-50/60 hover:bg-amber-50/80 transition-all group/item <?php echo e(request()->routeIs('catalog.snack*') ? 'bg-amber-50 text-amber-900 border border-amber-300' : 'text-slate-800'); ?>">
                            <div class="p-2 rounded-xl bg-amber-100/80 text-amber-700 shrink-0 group-hover/item:scale-110 transition-transform">
                                <i data-lucide="utensils" class="w-4 h-4 text-amber-600"></i>
                            </div>
                            <div>
                                <span class="block font-extrabold text-sm text-slate-900 group-hover/item:text-amber-800 transition-colors">Snack Catering</span>
                                <span class="text-xs text-slate-600 font-medium">Snack box, kue basah & catering acara</span>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- Dropdown: Tentang & Bantuan -->
                <div class="relative" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                    <button @click="open = !open"
                            class="nav-link flex items-center gap-1.5 px-4 py-2 rounded-full transition-all duration-200 <?php echo e(request()->routeIs('about') || request()->routeIs('testimonials') || request()->routeIs('contact') || request()->routeIs('order.track*') ? 'nav-link-active' : ''); ?>">
                        <span>Tentang & Bantuan</span>
                        <i data-lucide="chevron-down" class="w-3.5 h-3.5 transition-transform duration-200" :class="open ? 'rotate-180' : ''"></i>
                    </button>
                    <div x-show="open"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                         x-transition:leave-end="opacity-0 translate-y-2 scale-95"
                         x-cloak
                         class="absolute left-0 mt-2 w-64 bg-white rounded-2xl shadow-2xl border-2 border-slate-200/90 p-2.5 z-[60] ring-2 ring-black/5 overflow-hidden">
                        <div class="h-1 bg-gradient-to-r from-brand-cyan to-brand-ocean rounded-full mb-2"></div>
                        <a href="<?php echo e(route('about')); ?>" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl hover:bg-slate-100 text-sm font-bold text-slate-800 transition-all <?php echo e(request()->routeIs('about') ? 'bg-cyan-50 text-brand-ocean' : ''); ?>">
                            <i data-lucide="info" class="w-4 h-4 text-brand-cyan"></i>
                            <span>Tentang SY Handmade</span>
                        </a>
                        <a href="<?php echo e(route('testimonials')); ?>" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl hover:bg-slate-100 text-sm font-bold text-slate-800 transition-all <?php echo e(request()->routeIs('testimonials') ? 'bg-rose-50 text-rose-600' : ''); ?>">
                            <i data-lucide="heart" class="w-4 h-4 text-rose-500"></i>
                            <span>Testimoni Pelanggan</span>
                        </a>
                        <a href="<?php echo e(route('contact')); ?>" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl hover:bg-slate-100 text-sm font-bold text-slate-800 transition-all <?php echo e(request()->routeIs('contact') ? 'bg-emerald-50 text-emerald-700' : ''); ?>">
                            <i data-lucide="phone" class="w-4 h-4 text-emerald-600"></i>
                            <span>Kontak & Lokasi Toko</span>
                        </a>
                        <div class="my-1.5 border-t border-slate-200"></div>
                        <a href="<?php echo e(route('order.track')); ?>" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl bg-slate-50 hover:bg-cyan-50 text-sm font-extrabold text-brand-ocean border border-brand-cyan/30 transition-all <?php echo e(request()->routeIs('order.track*') ? 'bg-cyan-100/60' : ''); ?>">
                            <i data-lucide="search" class="w-4 h-4 text-brand-ocean"></i>
                            <span>Lacak Status Pesanan</span>
                        </a>
                    </div>
                </div>
            </nav>

            <!-- Actions & Cart -->
            <div class="flex items-center gap-3">
                <?php $cartCount = count(session('cart', [])); ?>
                <a href="<?php echo e(route('cart.index')); ?>"
                   id="nav-cart-btn"
                   class="relative p-2.5 rounded-full bg-gradient-to-br from-brand-iceblue to-cyan-50 border border-brand-cyan/30 text-brand-ocean hover:shadow-md hover:scale-105 active:scale-95 transition-all duration-200"
                   title="Keranjang Belanja">
                    <i data-lucide="shopping-bag" class="w-5 h-5"></i>
                    <?php if($cartCount > 0): ?>
                        <span class="absolute -top-1 -right-1 bg-gradient-to-r from-rose-500 to-pink-500 text-white text-[10px] font-bold rounded-full w-5 h-5 flex items-center justify-center shadow-xs animate-pulse"><?php echo e($cartCount); ?></span>
                    <?php endif; ?>
                </a>

                <?php if(auth()->guard()->check()): ?>
                    <?php if(auth()->user()->isMember()): ?>
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="flex items-center gap-2 pl-2 pr-3 py-1.5 rounded-full border border-brand-border bg-white hover:border-brand-ocean hover:shadow-xs transition-all">
                                <img src="<?php echo e(auth()->user()->avatar_url); ?>" alt="<?php echo e(auth()->user()->name); ?>" class="w-7 h-7 rounded-full object-cover ring-2 ring-brand-cyan/30">
                                <span class="hidden sm:inline-block font-semibold text-xs text-brand-navy max-w-[100px] truncate"><?php echo e(auth()->user()->name); ?></span>
                                <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-brand-secondary"></i>
                            </button>
                            <div x-show="open" @click.away="open = false" x-cloak class="absolute right-0 mt-2 w-48 bg-white/98 backdrop-blur-xl rounded-2xl shadow-xl border border-brand-border py-1.5 text-sm z-[60] ring-1 ring-black/5">
                                <div class="px-4 py-2 border-b border-gray-100">
                                    <p class="font-bold text-brand-navy truncate"><?php echo e(auth()->user()->name); ?></p>
                                    <p class="text-xs text-gray-500 truncate"><?php echo e(auth()->user()->email); ?></p>
                                </div>
                                <a href="<?php echo e(route('member.dashboard')); ?>" class="flex items-center gap-2 px-4 py-2 text-slate-700 hover:bg-brand-iceblue hover:text-brand-ocean"><i data-lucide="layout-dashboard" class="w-4 h-4 text-brand-ocean"></i> Dashboard Member</a>
                                <a href="<?php echo e(route('member.orders.index')); ?>" class="flex items-center gap-2 px-4 py-2 text-slate-700 hover:bg-brand-iceblue hover:text-brand-ocean"><i data-lucide="package" class="w-4 h-4 text-brand-ocean"></i> Pesanan Saya</a>
                                <a href="<?php echo e(route('member.profile.edit')); ?>" class="flex items-center gap-2 px-4 py-2 text-slate-700 hover:bg-brand-iceblue hover:text-brand-ocean"><i data-lucide="user" class="w-4 h-4 text-brand-ocean"></i> Profil Saya</a>
                                <form action="<?php echo e(route('logout')); ?>" method="POST" class="border-t border-gray-100 pt-1">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="w-full text-left flex items-center gap-2 px-4 py-2 text-rose-600 hover:bg-rose-50"><i data-lucide="log-out" class="w-4 h-4"></i> Keluar</button>
                                </form>
                            </div>
                        </div>
                    <?php else: ?>
                        <a href="<?php echo e(auth()->user()->isAdmin() ? route('admin.dashboard') : route('worker.dashboard')); ?>" class="text-xs font-semibold px-4 py-2 rounded-full bg-gradient-to-r from-brand-navy to-brand-ocean text-white hover:shadow-md transition-all">Kembali ke Panel</a>
                    <?php endif; ?>
                <?php else: ?>
                    <div class="hidden sm:flex items-center gap-2">
                        <a href="<?php echo e(route('member.login')); ?>" id="nav-login-btn" class="text-xs font-bold px-4 py-2 rounded-full hover:bg-brand-iceblue/80 transition-all" style="transition: color 0.38s, background 0.38s;">Masuk</a>
                        <a href="<?php echo e(route('member.register')); ?>" class="text-xs font-bold bg-gradient-to-r from-brand-ocean via-brand-cyan to-brand-ocean bg-[length:200%_auto] hover:bg-right text-white px-5 py-2.5 rounded-full shadow-md hover:shadow-cyan-500/25 transition-all duration-300 hover:scale-[1.03] flex items-center gap-1.5">
                            <span>Daftar Member</span>
                            <i data-lucide="sparkles" class="w-3.5 h-3.5"></i>
                        </a>
                    </div>
                <?php endif; ?>

                <!-- Mobile Hamburger -->
                <button @click="mobileMenu = !mobileMenu" id="nav-hamburger" class="md:hidden p-2 hover:text-brand-ocean focus:outline-none transition-colors" style="transition: color 0.38s;">
                    <i data-lucide="menu" class="w-6 h-6" x-show="!mobileMenu"></i>
                    <i data-lucide="x" class="w-6 h-6" x-show="mobileMenu" x-cloak></i>
                </button>
            </div>
        </div>

        <!-- Mobile Menu Dropdown -->
        <div x-show="mobileMenu" x-cloak @click.away="mobileMenu = false" class="md:hidden bg-white border-t border-brand-border/60 px-5 pt-3 pb-6 space-y-3">
            <a href="<?php echo e(route('home')); ?>" class="block px-3 py-2 rounded-xl font-medium text-brand-text hover:bg-brand-iceblue <?php echo e(request()->routeIs('home') ? 'bg-brand-iceblue text-brand-ocean font-bold' : ''); ?>">Home</a>
            <div class="pt-2 border-t border-brand-border/60">
                <span class="text-[11px] font-bold uppercase tracking-wider text-brand-secondary block px-3 mb-1.5">Katalog Produk</span>
                <div class="space-y-1 pl-1">
                    <a href="<?php echo e(route('catalog.handmade')); ?>" class="flex items-center gap-2.5 px-3 py-2 rounded-xl font-medium text-sm text-brand-text hover:bg-brand-iceblue <?php echo e(request()->routeIs('catalog.handmade*') ? 'bg-brand-iceblue text-brand-ocean font-bold' : ''); ?>">
                        <i data-lucide="sparkles" class="w-4 h-4 text-brand-cyan"></i><span>Handmade Rajut</span>
                    </a>
                    <a href="<?php echo e(route('catalog.snack')); ?>" class="flex items-center gap-2.5 px-3 py-2 rounded-xl font-medium text-sm text-brand-text hover:bg-brand-iceblue <?php echo e(request()->routeIs('catalog.snack*') ? 'bg-brand-iceblue text-brand-ocean font-bold' : ''); ?>">
                        <i data-lucide="utensils" class="w-4 h-4 text-amber-600"></i><span>Snack Catering</span>
                    </a>
                </div>
            </div>
            <div class="pt-2 border-t border-brand-border/60">
                <span class="text-[11px] font-bold uppercase tracking-wider text-brand-secondary block px-3 mb-1.5">Informasi & Bantuan</span>
                <div class="space-y-1 pl-1">
                    <a href="<?php echo e(route('about')); ?>" class="flex items-center gap-2.5 px-3 py-2 rounded-xl font-medium text-sm text-brand-text hover:bg-brand-iceblue <?php echo e(request()->routeIs('about') ? 'bg-brand-iceblue text-brand-ocean font-bold' : ''); ?>"><i data-lucide="info" class="w-4 h-4 text-brand-cyan"></i><span>Tentang SY Handmade</span></a>
                    <a href="<?php echo e(route('testimonials')); ?>" class="flex items-center gap-2.5 px-3 py-2 rounded-xl font-medium text-sm text-brand-text hover:bg-brand-iceblue <?php echo e(request()->routeIs('testimonials') ? 'bg-brand-iceblue text-brand-ocean font-bold' : ''); ?>"><i data-lucide="heart" class="w-4 h-4 text-rose-500"></i><span>Testimoni Pelanggan</span></a>
                    <a href="<?php echo e(route('contact')); ?>" class="flex items-center gap-2.5 px-3 py-2 rounded-xl font-medium text-sm text-brand-text hover:bg-brand-iceblue <?php echo e(request()->routeIs('contact') ? 'bg-brand-iceblue text-brand-ocean font-bold' : ''); ?>"><i data-lucide="phone" class="w-4 h-4 text-emerald-600"></i><span>Kontak & Lokasi Toko</span></a>
                    <a href="<?php echo e(route('order.track')); ?>" class="flex items-center gap-2.5 px-3 py-2 rounded-xl font-semibold text-sm text-brand-ocean bg-brand-iceblue/70"><i data-lucide="search" class="w-4 h-4"></i><span>Lacak Status Pesanan</span></a>
                </div>
            </div>
            <?php if(auth()->guard()->guest()): ?>
                <div class="pt-3 border-t border-gray-100 flex gap-2">
                    <a href="<?php echo e(route('member.login')); ?>" class="flex-1 text-center py-2.5 rounded-lg border border-brand-ocean text-brand-ocean font-bold text-sm">Masuk</a>
                    <a href="<?php echo e(route('member.register')); ?>" class="flex-1 text-center py-2.5 rounded-lg bg-brand-ocean text-white font-bold text-sm">Daftar</a>
                </div>
            <?php endif; ?>
        </div>
    </header>

    <!-- ===== Floating Header Script ===== -->
    <style>
        /* Default nav links — normal state */
        #nav-desktop .nav-link {
            color: #475569; /* slate-600 */
        }
        #nav-desktop .nav-link:hover {
            color: #1768B5;
            background: rgba(185,227,245,0.5);
        }
        #nav-desktop .nav-link.nav-link-active {
            background: linear-gradient(135deg, rgba(23,104,181,0.1), rgba(53,184,227,0.15));
            color: #1768B5;
            font-weight: 700;
            border: 1px solid rgba(23,104,181,0.3);
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }
        /* Scrolled nav links — floating dark state */
        #main-nav.is-floating #nav-desktop .nav-link {
            color: rgba(185,227,245,0.9);
        }
        #main-nav.is-floating #nav-desktop .nav-link:hover {
            color: #fff;
            background: rgba(255,255,255,0.15);
        }
        #main-nav.is-floating #nav-desktop .nav-link.nav-link-active {
            background: rgba(255,255,255,0.18);
            color: #fff;
            border-color: rgba(255,255,255,0.3);
        }
        /* Scrolled hamburger */
        #main-nav.is-floating #nav-hamburger { color: rgba(185,227,245,0.9); }
        /* Scrolled login link */
        #main-nav.is-floating #nav-login-btn { color: rgba(185,227,245,0.9); }
        #main-nav.is-floating #nav-login-btn:hover { color: #fff; background: rgba(255,255,255,0.12); }
        /* Cart button in floating state */
        #main-nav.is-floating #nav-cart-btn {
            background: rgba(255,255,255,0.15);
            border-color: rgba(255,255,255,0.25);
            color: #B9E3F5;
        }
        #main-nav.is-floating #nav-cart-btn:hover { background: rgba(255,255,255,0.25); }
    </style>
    <script>
    (function() {
        const SCROLL_THRESHOLD = 80;
        const nav = document.getElementById('main-nav');
        const spacer = document.getElementById('nav-spacer');
        const accentLine = document.getElementById('nav-accent-line');
        const navInner = document.getElementById('nav-inner');
        const brandName = document.getElementById('nav-brand-name');
        const brandSub = document.getElementById('nav-brand-sub');
        const logo = document.getElementById('nav-logo');

        let isFloating = false;
        let ticking = false;

        // Store the natural height of the header BEFORE any transform
        let navHeight = nav ? nav.offsetHeight : 80;

        function getMargins() {
            const w = window.innerWidth;
            if (w >= 1280) return { x: '80px' };
            if (w >= 1024) return { x: '40px' };
            if (w >= 768)  return { x: '24px' };
            return { x: '16px' };
        }

        function applyFloating() {
            if (!nav) return;
            const { x } = getMargins();
            nav.classList.add('is-floating');
            nav.style.position = 'fixed';
            nav.style.top = '16px';
            nav.style.left = x;
            nav.style.right = x;
            nav.style.borderRadius = '20px';
            nav.style.background = 'rgba(18, 59, 120, 0.96)';
            nav.style.backdropFilter = 'blur(24px)';
            nav.style.webkitBackdropFilter = 'blur(24px)';
            nav.style.borderBottom = '1px solid rgba(23,104,181,0.4)';
            nav.style.boxShadow = '0 8px 40px -6px rgba(18,59,120,0.55), 0 2px 12px -4px rgba(53,184,227,0.2)';

            if (spacer) spacer.style.height = navHeight + 'px';
            if (accentLine) { accentLine.style.height = '0'; accentLine.style.overflow = 'hidden'; }
            if (navInner) { navInner.style.height = '60px'; navInner.style.maxWidth = ''; navInner.style.padding = '0 20px'; }
            if (brandName) brandName.style.color = '#fff';
            if (brandSub) brandSub.style.color = 'rgba(185,227,245,0.75)';
            if (logo) { logo.style.height = '36px'; logo.style.width = '36px'; }
        }

        function removeFloating() {
            if (!nav) return;
            nav.classList.remove('is-floating');
            nav.style.position = '';
            nav.style.top = '';
            nav.style.left = '';
            nav.style.right = '';
            nav.style.borderRadius = '';
            nav.style.background = '';
            nav.style.backdropFilter = '';
            nav.style.webkitBackdropFilter = '';
            nav.style.borderBottom = '';
            nav.style.boxShadow = '';

            if (spacer) spacer.style.height = '0';
            if (accentLine) { accentLine.style.height = ''; accentLine.style.overflow = ''; }
            if (navInner) { navInner.style.height = ''; navInner.style.maxWidth = ''; navInner.style.padding = ''; }
            if (brandName) brandName.style.color = '';
            if (brandSub) brandSub.style.color = '';
            if (logo) { logo.style.height = ''; logo.style.width = ''; }
        }

        function onScroll() {
            if (!ticking) {
                requestAnimationFrame(function() {
                    const y = window.scrollY;
                    if (y > SCROLL_THRESHOLD && !isFloating) {
                        isFloating = true;
                        applyFloating();
                    } else if (y <= SCROLL_THRESHOLD && isFloating) {
                        isFloating = false;
                        removeFloating();
                    }
                    ticking = false;
                });
                ticking = true;
            }
        }

        window.addEventListener('scroll', onScroll, { passive: true });
        window.addEventListener('resize', function() {
            if (isFloating) applyFloating(); // recalculate margins on resize
        }, { passive: true });
    })();
    </script>

    <!-- Flash Notifications / Alerts -->
    <?php if(session('success') || session('error') || (isset($errors) && $errors->any())): ?>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
            <?php if(session('success')): ?>
                <div class="flex items-center gap-3 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl text-sm" role="alert">
                    <i data-lucide="check-circle-2" class="w-5 h-5 text-emerald-600 shrink-0"></i>
                    <div><?php echo e(session('success')); ?></div>
                </div>
            <?php endif; ?>

            <?php if(session('error')): ?>
                <div class="flex items-center gap-3 p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-xl text-sm mt-2" role="alert">
                    <i data-lucide="alert-circle" class="w-5 h-5 text-rose-600 shrink-0"></i>
                    <div><?php echo e(session('error')); ?></div>
                </div>
            <?php endif; ?>

            <?php if(isset($errors) && $errors->any()): ?>
                <div class="p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-xl text-sm mt-2">
                    <div class="font-bold mb-1 flex items-center gap-2">
                        <i data-lucide="alert-octagon" class="w-4 h-4 text-rose-600"></i> Mohon periksa kesalahan input:
                    </div>
                    <ul class="list-disc list-inside space-y-0.5 text-xs text-rose-700">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $err): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($err); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <!-- Main Content Slot -->
    <main class="flex-1">
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <!-- Footer -->
    <footer class="bg-brand-navy text-white pt-16 pb-12 border-t-4 border-brand-cyan mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-10">
                <!-- Brand Info -->
                <div class="md:col-span-1 space-y-4">
                    <div class="flex items-center gap-3">
                        <img src="<?php echo e(asset('images/logo.png')); ?>" alt="SY Handmade" class="h-12 w-12 bg-white rounded-full p-1 object-contain">
                        <div>
                            <span class="font-heading font-bold text-xl text-white block">SY Handmade</span>
                            <span class="text-xs text-brand-lightblue">Karya Rajut & Snack Catering</span>
                        </div>
                    </div>
                    <p class="text-sm text-brand-lightblue/80 leading-relaxed">
                        Usaha kerajinan tangan rajutan berkualitas dan layanan snack catering higienis, lezat, dan terpercaya milik Bu Endang di Kota Semarang.
                    </p>
                </div>

                <!-- Navigation Quick Links -->
                <div>
                    <h3 class="font-heading font-bold text-base text-brand-cyan mb-4">Navigasi</h3>
                    <ul class="space-y-2.5 text-sm text-slate-300">
                        <li><a href="<?php echo e(route('home')); ?>" class="hover:text-white transition-colors">Beranda</a></li>
                        <li><a href="<?php echo e(route('catalog.handmade')); ?>" class="hover:text-white transition-colors">Katalog Handmade Rajut</a></li>
                        <li><a href="<?php echo e(route('catalog.snack')); ?>" class="hover:text-white transition-colors">Katalog Snack Catering</a></li>
                        <li><a href="<?php echo e(route('testimonials')); ?>" class="hover:text-white transition-colors">Testimoni Pelanggan</a></li>
                        <li><a href="<?php echo e(route('order.track')); ?>" class="hover:text-white transition-colors">Lacak Pesanan Anda</a></li>
                    </ul>
                </div>

                <!-- Business Policies -->
                <div>
                    <h3 class="font-heading font-bold text-base text-brand-cyan mb-4">Ketentuan Pemesanan</h3>
                    <ul class="space-y-2.5 text-xs text-slate-300 leading-relaxed">
                        <li class="flex items-start gap-2">
                            <i data-lucide="check" class="w-4 h-4 text-brand-cyan shrink-0 mt-0.5"></i>
                            <span>Sistem <strong>Made-to-Order</strong> (dibuat manual sesuai pesanan).</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <i data-lucide="check" class="w-4 h-4 text-brand-cyan shrink-0 mt-0.5"></i>
                            <span><strong>Maksimal Hari Order catering H-3</strong> sebelum acara.</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <i data-lucide="check" class="w-4 h-4 text-brand-cyan shrink-0 mt-0.5"></i>
                            <span><strong>Maksimal Hari Order Souvenir</strong> dibicarakan lanjut oleh Bu Endang.</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <i data-lucide="check" class="w-4 h-4 text-brand-cyan shrink-0 mt-0.5"></i>
                            <span>Layanan <strong>Pengambilan Sendiri (Pickup-Only)</strong> di rumah produksi.</span>
                        </li>
                    </ul>
                </div>

                <!-- Contact & Pickup Location -->
                <div>
                    <h3 class="font-heading font-bold text-base text-brand-cyan mb-4">Lokasi & Kontak</h3>
                    <div class="space-y-3 text-xs text-slate-300">
                        <p class="flex items-start gap-2">
                            <i data-lucide="map-pin" class="w-4 h-4 text-brand-cyan shrink-0 mt-0.5"></i>
                            <span>Jl. Lamper Mijen No.334a, Lamper Tengah, Kec. Semarang Sel., Kota Semarang, Jawa Tengah 50248</span>
                        </p>
                        <p class="flex items-center gap-2">
                            <i data-lucide="phone" class="w-4 h-4 text-brand-cyan shrink-0"></i>
                            <a href="https://api.whatsapp.com/send?phone=6285866824857" target="_blank" class="hover:underline">WhatsApp: 085866824857</a>
                        </p>
                        <p class="flex items-center gap-2">
                            <i data-lucide="clock" class="w-4 h-4 text-brand-cyan shrink-0"></i>
                            <span>Menerima Pesanan 24 Jam</span>
                        </p>
                    </div>
                </div>
            </div>

            <div class="border-t border-slate-700/60 mt-12 pt-8 flex flex-col sm:flex-row items-center justify-between text-xs text-slate-400 gap-4">
                <p>&copy; <?php echo e(date('Y')); ?> SY Handmade & Snack Catering by Bu Endang. Seluruh hak cipta dilindungi.</p>
                <div class="flex items-center gap-4">
                    <span>Modern Handmade Platform</span>
                </div>
            </div>
        </div>
    </footer>

    <!-- PWA Service Worker Registration -->
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js')
                    .then(reg => console.log('ServiceWorker registered:', reg.scope))
                    .catch(err => console.log('ServiceWorker failed:', err));
            });
        }
    </script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>

<?php /**PATH E:\KULIAH\TUGAS\SEMESTER 3\UAS IP\Rendra\SY_Handmade\resources\views/layouts/frontend.blade.php ENDPATH**/ ?>