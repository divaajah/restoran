<footer class="mt-auto flex flex-col items-center justify-between gap-1 border-t border-slate-200 bg-white px-4 py-4 text-xs text-slate-400 sm:flex-row lg:px-8">
    <span>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</span>
    <span>Version 1.0 &mdash; {{ now()->format('d M Y, H:i') }}</span>
</footer>
