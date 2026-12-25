<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name'))</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    @include('partials.vite-assets')

    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
</head>
<body class="min-h-screen bg-canvas font-sans text-slate-700 antialiased" x-data="layoutShell()" x-init="init()">
    {{-- Sidebar gelap (fixed, full height) --}}
    @include('layouts.sidebar')

    {{-- Overlay saat drawer terbuka di mobile --}}
    <div x-show="sidebarOpen && !isDesktop" x-cloak x-transition.opacity
        @click="sidebarOpen = false"
        class="fixed inset-0 z-30 bg-slate-900/50 lg:hidden" aria-hidden="true"></div>

    <div class="flex min-h-screen flex-col transition-[padding] duration-300 ease-in-out"
        :class="collapsed ? 'lg:pl-[76px]' : 'lg:pl-64'">

        @include('layouts.partials.topbar')

        <main class="flex-1 px-4 py-6 lg:px-8">
            {{-- Header halaman --}}
            <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <h1 class="text-2xl font-bold tracking-tight text-slate-900">@yield('page-title', 'Dashboard')</h1>
                    @hasSection('page-subtitle')
                        <p class="mt-1 text-sm text-slate-500">@yield('page-subtitle')</p>
                    @endif
                </div>
                @hasSection('page-actions')
                    <div class="flex flex-wrap items-center gap-2">@yield('page-actions')</div>
                @endif
            </div>

            @yield('content')
        </main>

        @include('layouts.footer')
    </div>

    @include('partials.alerts')
    @stack('scripts')
    @include('layouts.partials.layout-shell-script')
</body>
</html>
