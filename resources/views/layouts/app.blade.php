<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'WarkopSpot') — Cari Warkop Terdekat, di Sini Aja!</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        coffee: {
                            50: '#FEF9F3',
                            100: '#FEF3C7',
                            200: '#FDE68A',
                            300: '#FCD34D',
                            400: '#FBBF24',
                            500: '#F59E0B',
                            600: '#D97706',
                            700: '#B45309',
                            800: '#92400E',
                            900: '#78350F',
                            950: '#451A03',
                        },
                        warm: {
                            50: '#FFF7ED',
                            100: '#FFEDD5',
                            200: '#FED7AA',
                            300: '#FDBA74',
                            400: '#FB923C',
                            500: '#F97316',
                            600: '#EA580C',
                            700: '#C2410C',
                            800: '#9A3412',
                            900: '#7C2D12',
                        },
                        earth: {
                            50: '#FAF7F2',
                            100: '#F5EDE0',
                            200: '#E8D5C4',
                            300: '#D4B896',
                            400: '#C4A574',
                            500: '#B8956A',
                            600: '#9A7B5A',
                            700: '#7D6348',
                            800: '#65503A',
                            900: '#4D3E2E',
                        },
                        sage: {
                            50: '#F0FDF4',
                            100: '#DCFCE7',
                            200: '#BBF7D0',
                            300: '#86EFAC',
                            400: '#4ADE80',
                            500: '#22C55E',
                            600: '#16A34A',
                            700: '#15803D',
                            800: '#166534',
                            900: '#14532D',
                        },
                        cream: '#FEF9F3',
                        beige: '#FFF9F0',
                        warmgray: {
                            50: '#FAFAF9',
                            100: '#F5F5F4',
                            200: '#E7E5E4',
                            300: '#D6D3D1',
                            400: '#A8A29E',
                            500: '#78716C',
                            600: '#57534E',
                            700: '#44403C',
                            800: '#292524',
                            900: '#1C1917',
                        },
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                        display: ['"Poppins"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    },
                    backgroundImage: {
                        'coffee-pattern': "url('data:image/svg+xml,%3Csvg width=\"60\" height=\"60\" viewBox=\"0 0 60 60\" xmlns=\"http://www.w3.org/2000/svg\"%3E%3Cg fill=\"none\" fill-rule=\"evenodd\"%3E%3Cg fill=\"%23D97706\" fill-opacity=\"0.05\"%3E%3Cpath d=\"M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')",
                        'bean-pattern': "url('data:image/svg+xml,%3Csvg width=\"40\" height=\"40\" viewBox=\"0 0 40 40\" xmlns=\"http://www.w3.org/2000/svg\"%3E%3Cg fill=\"%2392400E\" fill-opacity=\"0.03\"%3E%3Cellipse cx=\"20\" cy=\"20\" rx=\"8\" ry=\"12\" transform=\"rotate(45 20 20)\"/%3E%3C/g%3E%3C/svg%3E')",
                    },
                },
            },
        };
    </script>
</head>
<body class="bg-cream text-warmgray-800 font-sans min-h-screen flex flex-col bg-coffee-pattern">
    {{-- Compact Header with Navigation Only --}}
    <header class="sticky top-0 z-50 bg-white/95 backdrop-blur border-b border-earth-200 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                {{-- Logo --}}
                <a href="{{ route('warkops.index') }}" class="flex items-center gap-2 group">
                    <img src="{{ asset('images/Logo WarkopSpot_ Kopi dan Peta Lokasi.png') }}" alt="WarkopSpot Logo" class="w-10 h-10 object-contain drop-shadow-sm">
                    <div class="flex flex-col">
                        <span class="font-display font-extrabold text-lg leading-tight" style="color: #92400E;">Warkop<span style="color: #F97316;">Spot</span></span>
                        <span class="text-[10px] font-semibold text-coffee-600 uppercase tracking-wider">Cari Warkop Terdekat</span>
                    </div>
                </a>

                {{-- Desktop Navigation --}}
                <nav class="hidden md:flex items-center gap-1">
                    <a href="{{ route('warkops.index') }}" class="px-4 py-2 rounded-lg text-sm font-semibold transition {{ request()->routeIs('warkops.*') && !request()->routeIs('admin.*') ? 'bg-coffee-600 text-white' : 'text-warmgray-600 hover:bg-coffee-100' }}">Eksplor Warkop</a>
                    @auth
                        <a href="{{ route('admin.warkops.index') }}" class="px-4 py-2 rounded-lg text-sm font-semibold transition {{ request()->routeIs('admin.warkops.*') ? 'bg-coffee-600 text-white' : 'text-warmgray-600 hover:bg-coffee-100' }}">Kelola Warkop</a>
                        <a href="{{ route('admin.facilities.index') }}" class="px-4 py-2 rounded-lg text-sm font-semibold transition {{ request()->routeIs('admin.facilities.*') ? 'bg-coffee-600 text-white' : 'text-warmgray-600 hover:bg-coffee-100' }}">Kelola Fasilitas</a>
                    @endauth
                </nav>

                {{-- Auth Buttons --}}
                <div class="flex items-center gap-2">
                    @auth
                        <span class="hidden sm:block text-sm text-warmgray-500">Halo, <span class="font-semibold text-coffee-800">{{ auth()->user()->name }}</span></span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="px-4 py-2 rounded-lg text-sm font-semibold bg-earth-100 text-coffee-800 hover:bg-earth-200 transition">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="px-4 py-2 rounded-lg text-sm font-semibold text-warmgray-600 hover:bg-coffee-100 transition">Login Admin</a>
                        <a href="{{ route('register') }}" class="px-4 py-2 rounded-lg text-sm font-semibold bg-warm-500 text-white hover:bg-warm-600 transition">Daftar</a>
                    @endauth
                </div>
            </div>

            {{-- Mobile Navigation --}}
            <div class="md:hidden flex items-center gap-1 pb-3 overflow-x-auto border-t border-earth-100 pt-2">
                <a href="{{ route('warkops.index') }}" class="px-3 py-1.5 rounded-lg text-sm font-semibold whitespace-nowrap transition {{ request()->routeIs('warkops.*') && !request()->routeIs('admin.*') ? 'bg-coffee-600 text-white' : 'text-warmgray-600 bg-earth-100' }}">Eksplor Warkop</a>
                @auth
                    <a href="{{ route('admin.warkops.index') }}" class="px-3 py-1.5 rounded-lg text-sm font-semibold whitespace-nowrap transition {{ request()->routeIs('admin.warkops.*') ? 'bg-coffee-600 text-white' : 'text-warmgray-600 bg-earth-100' }}">Kelola Warkop</a>
                    <a href="{{ route('admin.facilities.index') }}" class="px-3 py-1.5 rounded-lg text-sm font-semibold whitespace-nowrap transition {{ request()->routeIs('admin.facilities.*') ? 'bg-coffee-600 text-white' : 'text-warmgray-600 bg-earth-100' }}">Kelola Fasilitas</a>
                @endauth
            </div>
        </div>
    </header>

    {{-- Banner with Original Image Only (No Overlay Content) --}}
    @if (!request()->routeIs('login') && !request()->routeIs('register'))
    <div class="relative overflow-hidden">
        {{-- Banner Image Background --}}
        <div class="relative h-48 md:h-56 lg:h-64">
            <img src="{{ asset('images/WarkopSpot-Header.png') }}" alt="WarkopSpot Banner" class="w-full h-full object-cover">
            
            {{-- Light overlay (reduced opacity) --}}
            <div class="absolute inset-0 bg-gradient-to-r from-coffee-900/20 via-coffee-800/15 to-coffee-700/10"></div>
        </div>

        {{-- Decorative curved bottom edge --}}
        <div class="h-4 bg-gradient-to-b from-transparent to-cream relative -mt-2">
            <svg class="absolute top-0 left-0 right-0" viewBox="0 0 1200 16" preserveAspectRatio="none">
                <path d="M0,16 C200,8 400,0 600,8 C800,16 1000,8 1200,16 L1200,16 L0,16 Z" fill="#FEF9F3"/>
            </svg>
        </div>
    </div>
    @endif

    <main class="flex-1 w-full">
        @if (session('success'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
                <div class="rounded-xl border border-sage-400/30 bg-sage-50 px-4 py-3 text-sm font-medium text-sage-800 flex items-center gap-2">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    {{-- Compact Footer with Banner as decorative accent --}}
    <footer class="bg-gradient-to-r from-coffee-900 via-coffee-800 to-coffee-700 border-t border-earth-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="flex flex-col md:flex-row items-center justify-between gap-4">
                {{-- Logo & Tagline --}}
                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/Logo WarkopSpot_ Kopi dan Peta Lokasi.png') }}" alt="WarkopSpot" class="w-10 h-10 object-contain">
                    <div class="flex flex-col">
                        <span class="font-display font-extrabold text-white">Warkop<span style="color: #FCD34D;">Spot</span></span>
                        <span class="text-xs font-semibold text-coffee-200">Ngopi Lebih Gampang!</span>
                    </div>
                </div>

                {{-- Copyright --}}
                <div class="text-center md:text-right">
                    <p class="text-sm text-coffee-100">&copy; {{ date('Y') }} WarkopSpot — Radar Colokan & Keramaian Warkop untuk Mahasiswa Nugas.</p>
                    <p class="text-xs text-coffee-300 mt-1">Dibuat untuk mahasiswa kuwar kuwar di Banda Aceh.</p>
                </div>
            </div>
        </div>

        {{-- Decorative bean pattern at bottom --}}
        <div class="h-3 bg-coffee-900 relative overflow-hidden opacity-30">
            <div class="absolute inset-0 flex items-center justify-around">
                <div class="w-3 h-3 rounded-full bg-warm-500/20"></div>
                <div class="w-2 h-2 rounded-full bg-coffee-100/20"></div>
                <div class="w-3 h-3 rounded-full bg-warm-500/20"></div>
                <div class="w-2 h-2 rounded-full bg-coffee-100/20"></div>
                <div class="w-3 h-3 rounded-full bg-warm-500/20"></div>
                <div class="w-2 h-2 rounded-full bg-coffee-100/20"></div>
                <div class="w-3 h-3 rounded-full bg-warm-500/20"></div>
                <div class="w-2 h-2 rounded-full bg-coffee-100/20"></div>
            </div>
        </div>
    </footer>
</body>
</html>
