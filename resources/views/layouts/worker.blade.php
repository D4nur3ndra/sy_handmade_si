<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#1768B5">
    <title>@yield('title', 'Worker Panel') | SY Handmade</title>

    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-brand-bg text-brand-text font-sans antialiased" x-data="{ sidebarOpen: false }">

    <div class="min-h-screen flex">
        <!-- Sidebar Backdrop on Mobile -->
        <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false" class="fixed inset-0 z-40 bg-black/50 lg:hidden"></div>

        <!-- Sidebar -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'" class="fixed lg:static inset-y-0 left-0 z-50 w-64 bg-slate-900 text-white flex flex-col transition-transform duration-300 ease-in-out border-r border-slate-800 shadow-xl lg:shadow-none">
            <!-- Sidebar Header -->
            <div class="h-20 px-6 flex items-center justify-between border-b border-slate-800">
                <a href="{{ route('worker.dashboard') }}" class="flex items-center gap-3">
                    <img src="{{ asset('images/logo.png') }}" alt="SY Handmade" class="h-10 w-10 bg-white rounded-full p-1 object-contain">
                    <div>
                        <span class="font-heading font-bold text-lg text-white block leading-tight">Worker Portal</span>
                        <span class="text-[11px] text-brand-cyan font-medium">Tim Produksi • SY Handmade</span>
                    </div>
                </a>
                <button @click="sidebarOpen = false" class="lg:hidden text-slate-400 hover:text-white">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <!-- Sidebar Navigation Links -->
            <nav class="flex-1 overflow-y-auto px-4 py-4 space-y-1.5 text-sm custom-scrollbar">
                @php
                    $workerId = auth()->id();
                    $unreadNotifCount = \App\Models\Notification::where('user_id', $workerId)->where('is_read', false)->count();
                    $totalProductsCount = \App\Models\Product::count();
                    $totalSnacksCount = \App\Models\Snack::count();
                @endphp

                <a href="{{ route('worker.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium transition-colors {{ request()->routeIs('worker.dashboard') ? 'bg-brand-ocean text-white font-bold shadow-xs' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                    <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                    <span>Dashboard</span>
                </a>

                <div class="pt-3 pb-1 text-[11px] font-bold text-slate-400 uppercase tracking-wider px-3">Katalog & Etalase</div>

                <a href="{{ route('worker.products.index') }}" class="flex items-center justify-between px-3 py-2.5 rounded-xl font-medium transition-colors {{ request()->routeIs('worker.products.*') ? 'bg-brand-ocean text-white font-bold' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                    <div class="flex items-center gap-3">
                        <i data-lucide="package" class="w-4 h-4"></i>
                        <span>Produk Rajutan</span>
                    </div>
                    <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-white/15 text-brand-cyan">
                        {{ $totalProductsCount }}
                    </span>
                </a>

                <a href="{{ route('worker.snacks.index') }}" class="flex items-center justify-between px-3 py-2.5 rounded-xl font-medium transition-colors {{ request()->routeIs('worker.snacks.*') ? 'bg-brand-ocean text-white font-bold' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                    <div class="flex items-center gap-3">
                        <i data-lucide="coffee" class="w-4 h-4"></i>
                        <span>Snack Catering</span>
                    </div>
                    <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-white/15 text-brand-cyan">
                        {{ $totalSnacksCount }}
                    </span>
                </a>

                <div class="pt-3 pb-1 text-[11px] font-bold text-slate-400 uppercase tracking-wider px-3">Pemberitahuan</div>

                <a href="{{ route('worker.notifications.index') }}" class="flex items-center justify-between px-3 py-2.5 rounded-xl font-medium transition-colors {{ request()->routeIs('worker.notifications*') ? 'bg-brand-ocean text-white font-bold' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                    <div class="flex items-center gap-3">
                        <i data-lucide="bell" class="w-4 h-4"></i>
                        <span>Notifikasi</span>
                    </div>
                    @if($unreadNotifCount > 0)
                        <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-amber-400 text-amber-950 animate-pulse">
                            {{ $unreadNotifCount }}
                        </span>
                    @endif
                </a>
            </nav>

            <!-- Sidebar User Card & Logout -->
            <div class="p-4 border-t border-slate-800 bg-slate-950/60">
                <div class="flex items-center gap-3 mb-3">
                    <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}" class="w-10 h-10 rounded-full object-cover border border-brand-cyan">
                    <div class="overflow-hidden">
                        <p class="font-bold text-sm text-white truncate">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-brand-cyan truncate">Tim Pekerja</p>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-2 text-xs">
                    <a href="{{ route('worker.profile.edit') }}" class="text-center py-1.5 px-2 rounded-lg bg-white/10 hover:bg-white/20 text-slate-200">
                        Profil Saya
                    </a>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full text-center py-1.5 px-2 rounded-lg bg-rose-500/20 hover:bg-rose-500/30 text-rose-300">
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main Body Content Area -->
        <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
            <!-- Top Navbar -->
            <header class="h-20 bg-white border-b border-brand-border flex items-center justify-between px-4 sm:px-8 shrink-0">
                <div class="flex items-center gap-4">
                    <button @click="sidebarOpen = true" class="lg:hidden p-2 rounded-lg text-brand-navy hover:bg-brand-iceblue">
                        <i data-lucide="menu" class="w-6 h-6"></i>
                    </button>
                    <h1 class="font-heading font-bold text-xl sm:text-2xl text-brand-navy">
                        @yield('header_title', 'Dashboard Worker')
                    </h1>
                </div>

                <div class="flex items-center gap-4">
                    <a href="{{ route('worker.notifications.index') }}" class="relative p-2 rounded-full hover:bg-brand-iceblue text-brand-navy" title="Notifikasi">
                        <i data-lucide="bell" class="w-5 h-5"></i>
                        @if($unreadNotifCount > 0)
                            <span class="absolute top-1 right-1 w-2.5 h-2.5 rounded-full bg-rose-500"></span>
                        @endif
                    </a>

                    <div class="flex items-center gap-3 pl-3 border-l border-brand-border">
                        <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}" class="w-9 h-9 rounded-full object-cover border border-brand-border">
                        <div class="hidden sm:block text-left">
                            <span class="block text-sm font-bold text-brand-navy leading-none">{{ auth()->user()->name }}</span>
                            <span class="text-[11px] text-brand-secondary">Pekerja Produksi</span>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Alerts -->
            <div class="px-4 sm:px-8 pt-4">
                @if(session('success'))
                    <div class="flex items-center gap-3 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl text-sm" role="alert">
                        <i data-lucide="check-circle-2" class="w-5 h-5 text-emerald-600 shrink-0"></i>
                        <div>{{ session('success') }}</div>
                    </div>
                @endif

                @if(session('error'))
                    <div class="flex items-center gap-3 p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-xl text-sm" role="alert">
                        <i data-lucide="alert-circle" class="w-5 h-5 text-rose-600 shrink-0"></i>
                        <div>{{ session('error') }}</div>
                    </div>
                @endif

                @if(isset($errors) && $errors->any())
                    <div class="p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-xl text-sm">
                        <div class="font-bold mb-1 flex items-center gap-2">
                            <i data-lucide="alert-octagon" class="w-4 h-4 text-rose-600"></i> Mohon periksa kesalahan input:
                        </div>
                        <ul class="list-disc list-inside space-y-0.5 text-xs text-rose-700">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>

            <!-- Page Content -->
            <main class="flex-1 overflow-y-auto p-4 sm:p-8">
                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>

