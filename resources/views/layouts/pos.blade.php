<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Kasir POS') — {{ config('app.name') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    @include('partials.vite-assets')

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
</head>
<body class="overflow-x-hidden bg-canvas font-sans text-slate-700 antialiased lg:overflow-hidden"
    x-data="layoutShell()" x-init="init()">

    @include('layouts.sidebar')

    <div x-show="sidebarOpen && !isDesktop" x-cloak x-transition.opacity
        @click="sidebarOpen = false"
        class="fixed inset-0 z-30 bg-slate-900/50 lg:hidden" aria-hidden="true"></div>

    <div class="transition-[padding] duration-300 ease-in-out" :class="collapsed ? 'lg:pl-[76px]' : 'lg:pl-64'">
        <header class="sticky top-0 z-30 flex h-16 items-center gap-3 border-b border-slate-200 bg-white px-4 lg:px-6">
            <button type="button" @click="toggleSidebar()"
                class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-lg text-slate-500 transition hover:bg-slate-100 hover:text-slate-700"
                title="Tampilkan / sembunyikan menu">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>

            <div class="min-w-0">
                <h1 class="truncate text-base font-semibold text-slate-900">@yield('page-title', 'Kasir POS')</h1>
                <p class="truncate text-xs text-slate-400">{{ now()->translatedFormat('l, d F Y') }}</p>
            </div>

            <div class="ml-auto flex items-center gap-2">
                @if (Auth::user()?->role === 'manajer')
                    <a href="{{ route('menu.index') }}" class="btn-ghost hidden !px-2.5 !py-1.5 text-xs sm:inline-flex">Kelola Menu</a>
                    <a href="{{ route('kategori.index') }}" class="btn-ghost hidden !px-2.5 !py-1.5 text-xs md:inline-flex">Kategori</a>
                @endif
                <a href="{{ route('transaksi.index') }}" class="btn-ghost hidden !px-2.5 !py-1.5 text-xs sm:inline-flex">Daftar Transaksi</a>

                <a href="{{ route('profile.index') }}" class="rounded-lg p-0.5 transition hover:bg-slate-100" title="Profil">
                    <img src="{{ Auth::user()->foto_profil_url ?? 'https://ui-avatars.com/api/?name='.urlencode(Auth::user()->nama).'&background=2563eb&color=fff' }}"
                        class="h-9 w-9 rounded-full object-cover ring-2 ring-slate-100" alt="">
                </a>
            </div>
        </header>

        <main class="relative z-0 flex min-h-[calc(100vh-4rem)] min-w-0 flex-col overflow-hidden lg:h-[calc(100vh-4rem)]">
            @yield('content')
        </main>
    </div>

    @include('partials.alerts')
    @stack('scripts')
    @include('layouts.partials.layout-shell-script')
</body>
</html>
