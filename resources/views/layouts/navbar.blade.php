<header class="flex items-center justify-between bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-4 text-white shadow-md">
    <div>
        <h1 class="text-lg font-semibold">@yield('page-title', 'Dashboard')</h1>
    </div>

    <div class="flex items-center gap-4">
        @auth
            <a href="{{ route('profile.index') }}" class="flex items-center gap-2 text-sm text-blue-100 hover:text-white">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                {{ Auth::user()->nama }}
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button
                    type="submit"
                    class="rounded-lg bg-white/20 px-4 py-2 text-sm font-medium text-white transition hover:bg-white/30"
                >
                    Logout
                </button>
            </form>
        @else
            <a href="{{ route('login') }}" class="text-sm font-medium text-blue-100 hover:text-white">
                Login
            </a>
        @endauth
    </div>
</header>
