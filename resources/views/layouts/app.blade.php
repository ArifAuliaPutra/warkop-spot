<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'WarkopSpot') — Radar Colokan & Keramaian Warkop</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        berry: {
                            DEFAULT: '#D81B60',
                            dark: '#AD1457',
                            soft: '#FCE4EC',
                        },
                        aqua: {
                            DEFAULT: '#0D9488',
                            dark: '#0F766E',
                            soft: '#CCFBF1',
                        },
                        surface: '#FAF9FB',
                        cardline: '#F1EBF0',
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    },
                },
            },
        };
    </script>
</head>
<body class="bg-surface text-slate-800 font-sans min-h-screen flex flex-col">
    <nav class="sticky top-0 z-50 bg-white/90 backdrop-blur border-b border-cardline">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <a href="{{ route('warkops.index') }}" class="flex items-center gap-2">
                    <span class="inline-flex items-center justify-center w-9 h-9 rounded-xl bg-berry text-white font-extrabold text-lg">W</span>
                    <span class="text-xl font-extrabold tracking-tight text-slate-900">Warkop<span class="text-berry">Spot</span></span>
                </a>

                <div class="hidden md:flex items-center gap-1">
                    <a href="{{ route('warkops.index') }}" class="px-4 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs('warkops.*') && !request()->routeIs('admin.*') ? 'bg-berry-soft text-berry-dark' : 'text-slate-600 hover:bg-slate-100' }}">Eksplor Warkop</a>
                    @auth
                        <a href="{{ route('admin.warkops.index') }}" class="px-4 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs('admin.warkops.*') ? 'bg-berry-soft text-berry-dark' : 'text-slate-600 hover:bg-slate-100' }}">Kelola Warkop</a>
                        <a href="{{ route('admin.facilities.index') }}" class="px-4 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs('admin.facilities.*') ? 'bg-berry-soft text-berry-dark' : 'text-slate-600 hover:bg-slate-100' }}">Kelola Fasilitas</a>
                    @endauth
                </div>

                <div class="flex items-center gap-2">
                    @auth
                        <span class="hidden sm:block text-sm text-slate-500">Halo, <span class="font-semibold text-slate-700">{{ auth()->user()->name }}</span></span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="px-4 py-2 rounded-lg text-sm font-semibold bg-slate-100 text-slate-700 hover:bg-slate-200 transition">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="px-4 py-2 rounded-lg text-sm font-semibold text-slate-600 hover:bg-slate-100 transition">Login Admin</a>
                        <a href="{{ route('register') }}" class="px-4 py-2 rounded-lg text-sm font-semibold bg-berry text-white hover:bg-berry-dark transition">Daftar</a>
                    @endauth
                </div>
            </div>

            <div class="md:hidden flex items-center gap-1 pb-3 overflow-x-auto">
                <a href="{{ route('warkops.index') }}" class="px-3 py-1.5 rounded-lg text-sm font-semibold whitespace-nowrap {{ request()->routeIs('warkops.*') && !request()->routeIs('admin.*') ? 'bg-berry-soft text-berry-dark' : 'text-slate-600 bg-slate-100' }}">Eksplor Warkop</a>
                @auth
                    <a href="{{ route('admin.warkops.index') }}" class="px-3 py-1.5 rounded-lg text-sm font-semibold whitespace-nowrap {{ request()->routeIs('admin.warkops.*') ? 'bg-berry-soft text-berry-dark' : 'text-slate-600 bg-slate-100' }}">Kelola Warkop</a>
                    <a href="{{ route('admin.facilities.index') }}" class="px-3 py-1.5 rounded-lg text-sm font-semibold whitespace-nowrap {{ request()->routeIs('admin.facilities.*') ? 'bg-berry-soft text-berry-dark' : 'text-slate-600 bg-slate-100' }}">Kelola Fasilitas</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="flex-1 w-full">
        @if (session('success'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
                <div class="rounded-xl border border-aqua/30 bg-aqua-soft px-4 py-3 text-sm font-medium text-aqua-dark flex items-center gap-2">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="border-t border-cardline bg-white mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 flex flex-col sm:flex-row items-center justify-between gap-2">
            <p class="text-sm text-slate-500">&copy; {{ date('Y') }} WarkopSpot — Radar Colokan & Keramaian Warkop untuk Mahasiswa Nugas.</p>
            <p class="text-sm text-slate-400">Dibuat dengan untuk kampus di Banda Aceh.</p>
        </div>
    </footer>
</body>
</html>
