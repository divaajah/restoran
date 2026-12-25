<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>403 - Akses Ditolak</title>
    @include('partials.vite-assets')
</head>
<body class="flex min-h-screen items-center justify-center bg-gray-100 p-4">
    <div class="max-w-md rounded-2xl bg-white p-8 text-center shadow-lg">
        <p class="text-6xl font-bold text-orange-500">403</p>
        <h1 class="mt-4 text-xl font-semibold text-gray-900">Akses Ditolak</h1>
        <p class="mt-2 text-sm text-gray-600">Anda tidak memiliki izin untuk mengakses halaman ini.</p>
        <a href="{{ auth()->check() ? route('dashboard') : route('login') }}"
            class="mt-6 inline-block rounded-lg bg-orange-500 px-6 py-2.5 text-sm font-semibold text-white hover:bg-orange-600">
            Kembali ke Dashboard
        </a>
    </div>
</body>
</html>
