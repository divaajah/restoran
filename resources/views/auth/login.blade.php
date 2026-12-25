<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login - {{ config('app.name') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    @include('partials.vite-assets')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
</head>
<body class="min-h-screen bg-canvas font-sans text-slate-700 antialiased">
    @php
        $appName = config('app.name');
        $initials = collect(explode(' ', trim((string) $appName)))
            ->filter()->take(2)
            ->map(fn ($word) => mb_strtoupper(mb_substr($word, 0, 1)))
            ->implode('') ?: 'R';
    @endphp

    <div class="flex min-h-screen">
        {{-- Panel kiri: branding --}}
        <div class="relative hidden w-1/2 flex-col justify-between overflow-hidden bg-navy-800 p-12 text-white lg:flex xl:w-[55%]">
            {{-- Ornamen latar --}}
            <div class="pointer-events-none absolute -right-24 -top-24 h-80 w-80 rounded-full bg-brand-600/25 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-32 -left-20 h-96 w-96 rounded-full bg-brand-500/15 blur-3xl"></div>

            <div class="relative flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-brand-600 text-sm font-bold text-white">{{ $initials }}</span>
                <span class="text-lg font-semibold">{{ $appName }}</span>
            </div>

            <div class="relative max-w-lg">
                <h2 class="text-4xl font-bold leading-tight tracking-tight">
                    Kelola outlet, gudang, dan kasir dalam satu dashboard.
                </h2>
                <p class="mt-4 text-[15px] leading-relaxed text-slate-300">
                    Pantau penjualan harian, stok bahan baku, shift kasir, sampai analisis menu terlaris —
                    semuanya real-time dari satu tempat.
                </p>

                <ul class="mt-8 space-y-3.5 text-sm text-slate-200">
                    @foreach ([
                        'Kasir POS cepat dengan pencatatan shift & kas kecil',
                        'Stok bahan baku otomatis: Last + In − Out − Waste',
                        'Laporan penjualan siap export PDF',
                        'Analisis Apriori untuk rekomendasi paket menu',
                    ] as $fitur)
                        <li class="flex items-start gap-3">
                            <span class="mt-0.5 flex h-5 w-5 flex-shrink-0 items-center justify-center rounded-full bg-brand-600/90">
                                <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                                </svg>
                            </span>
                            {{ $fitur }}
                        </li>
                    @endforeach
                </ul>
            </div>

            <p class="relative text-xs text-slate-400">&copy; {{ date('Y') }} {{ $appName }}. All rights reserved.</p>
        </div>

        {{-- Panel kanan: form login --}}
        <div class="flex w-full flex-col justify-center px-6 py-12 sm:px-12 lg:w-1/2 xl:w-[45%]">
            <div class="mx-auto w-full max-w-sm">
                {{-- Logo untuk layar kecil --}}
                <div class="mb-8 flex items-center gap-3 lg:hidden">
                    <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-brand-600 text-sm font-bold text-white">{{ $initials }}</span>
                    <span class="text-lg font-semibold text-slate-900">{{ $appName }}</span>
                </div>

                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Masuk ke akun Anda</h1>
                <p class="mt-1.5 text-sm text-slate-500">Gunakan email dan password yang terdaftar.</p>

                @include('partials.alerts')

                <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-5" x-data="{ showPassword: false }">
                    @csrf

                    <div>
                        <label for="email" class="field-label">Email</label>
                        <div class="relative">
                            <svg class="pointer-events-none absolute left-3.5 top-1/2 h-[18px] w-[18px] -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                            <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                                autocomplete="username" placeholder="nama@restoran.com"
                                class="field-input pl-11 @error('email') border-rose-400 focus:border-rose-500 focus:ring-rose-500/10 @enderror">
                        </div>
                        @error('email')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="field-label">Password</label>
                        <div class="relative">
                            <svg class="pointer-events-none absolute left-3.5 top-1/2 h-[18px] w-[18px] -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                            <input :type="showPassword ? 'text' : 'password'" name="password" id="password" required
                                autocomplete="current-password" placeholder="••••••••"
                                class="field-input pl-11 pr-11 @error('password') border-rose-400 focus:border-rose-500 focus:ring-rose-500/10 @enderror">
                            <button type="button" @click="showPassword = ! showPassword"
                                class="absolute right-2.5 top-1/2 -translate-y-1/2 rounded p-1.5 text-slate-400 transition hover:bg-slate-100 hover:text-slate-600"
                                :title="showPassword ? 'Sembunyikan password' : 'Tampilkan password'">
                                <svg x-show="! showPassword" class="h-[18px] w-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                <svg x-show="showPassword" x-cloak class="h-[18px] w-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <label class="flex cursor-pointer items-center gap-2.5 text-sm text-slate-600">
                        <input type="checkbox" name="remember" value="1" @checked(old('remember'))
                            class="h-4 w-4 rounded border-slate-300 text-brand-600 focus:ring-brand-500/30">
                        Ingat saya di perangkat ini
                    </label>

                    <button type="submit" class="btn-primary w-full !py-3">
                        Masuk
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                        </svg>
                    </button>
                </form>

                <p class="mt-8 text-center text-xs text-slate-400">
                    Butuh akses? Hubungi manajer outlet Anda.
                </p>
            </div>
        </div>
    </div>
</body>
</html>
