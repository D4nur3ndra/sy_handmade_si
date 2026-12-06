<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#1768B5">
    <title>@yield('title', 'Member Dashboard') | SY Handmade</title>

    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-brand-bg text-brand-text font-sans antialiased flex flex-col min-h-screen">

    <!-- Top Member Header -->
    <header class="bg-white border-b border-brand-border sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <img src="{{ asset('images/logo.png') }}" alt="SY Handmade" class="h-10 w-10 object-contain">
                <div>
                    <span class="font-heading font-extrabold text-xl text-brand-navy block leading-none">SY <span class="text-brand-cyan">Handmade</span></span>
                    <span class="text-[11px] text-brand-secondary font-medium">Portal Pelanggan / Member</span>
                </div>
            </a>

            <div class="flex items-center gap-4">
                <a href="{{ route('home') }}" class="hidden sm:flex items-center gap-1.5 text-xs font-bold text-brand-ocean px-3 py-2 rounded-lg hover:bg-brand-iceblue transition-colors">
                    <i data-lucide="shopping-bag" class="w-4 h-4"></i> Katalog Belanja
                </a>

                <div class="flex items-center gap-3 pl-3 border-l border-brand-border">
                    <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}" class="w-9 h-9 rounded-full object-cover border border-brand-border">
                    <div class="hidden sm:block text-left">
                        <span class="block text-sm font-bold text-brand-navy leading-none">{{ auth()->user()->name }}</span>
                        <span class="text-[11px] text-brand-secondary">Member Terdaftar</span>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex-1 w-full">
        <!-- Alerts -->
        @if(session('success'))
            <div class="mb-6 flex items-center gap-3 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl text-sm" role="alert">
                <i data-lucide="check-circle-2" class="w-5 h-5 text-emerald-600 shrink-0"></i>
                <div>{{ session('success') }}</div>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 flex items-center gap-3 p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-xl text-sm" role="alert">
                <i data-lucide="alert-circle" class="w-5 h-5 text-rose-600 shrink-0"></i>
                <div>{{ session('error') }}</div>
            </div>
        @endif

        @if(isset($errors) && $errors->any())
            <div class="mb-6 p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-xl text-sm">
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

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            <!-- Sidebar Navigation -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl border border-brand-border p-5 shadow-xs">
                    <div class="text-center pb-5 border-b border-gray-100">
                        <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}" class="w-20 h-20 rounded-full mx-auto object-cover border-2 border-brand-cyan mb-3">
                        <h2 class="font-heading font-bold text-base text-brand-navy">{{ auth()->user()->name }}</h2>
                        <p class="text-xs text-brand-secondary">{{ auth()->user()->email }}</p>
                    </div>

                    <nav class="mt-4 space-y-1 text-sm font-medium">
                        <a href="{{ route('member.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors {{ request()->routeIs('member.dashboard') ? 'bg-brand-ocean text-white font-bold' : 'text-brand-text hover:bg-brand-iceblue' }}">
                            <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                            <span>Dashboard Member</span>
                        </a>

                        <a href="{{ route('member.orders.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors {{ request()->routeIs('member.orders*') ? 'bg-brand-ocean text-white font-bold' : 'text-brand-text hover:bg-brand-iceblue' }}">
                            <i data-lucide="shopping-bag" class="w-4 h-4"></i>
                            <span>Riwayat Pesanan Saya</span>
                        </a>

                        <a href="{{ route('member.profile.edit') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors {{ request()->routeIs('member.profile*') ? 'bg-brand-ocean text-white font-bold' : 'text-brand-text hover:bg-brand-iceblue' }}">
                            <i data-lucide="user" class="w-4 h-4"></i>
                            <span>Profil & Password</span>
                        </a>

                        <form action="{{ route('logout') }}" method="POST" class="pt-2 border-t border-gray-100">
                            @csrf
                            <button type="submit" class="w-full text-left flex items-center gap-3 px-3 py-2.5 rounded-xl text-rose-600 hover:bg-rose-50 font-medium">
                                <i data-lucide="log-out" class="w-4 h-4"></i>
                                <span>Keluar Akun</span>
                            </button>
                        </form>
                    </nav>
                </div>
            </div>

            <!-- Main Member Content Area -->
            <div class="lg:col-span-3">
                @yield('content')
            </div>
        </div>
    </div>

    @stack('scripts')
</body>
</html>

