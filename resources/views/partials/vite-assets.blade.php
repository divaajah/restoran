@php
    $hasBuild = file_exists(public_path('build/manifest.json'));
    $hasHot = file_exists(public_path('hot'));
@endphp

@if ($hasBuild && ! $hasHot)
    {{-- Mode production / serve tanpa Vite: pakai CSS hasil build --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
@elseif ($hasHot)
    {{-- Mode development: Vite dev server harus jalan (.\dev.bat) --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
@elseif ($hasBuild)
    @vite(['resources/css/app.css', 'resources/js/app.js'])
@else
    {{-- Fallback jika belum pernah build --}}
    <script src="https://cdn.tailwindcss.com"></script>
@endif
