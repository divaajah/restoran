@php
    use App\Support\Navigation;
    use Illuminate\Support\Facades\Auth;

    $topbarUser = Auth::user();
    $topbarRole = $topbarUser->role ?? '';
    $searchItems = Navigation::searchable($topbarRole);
    $topbarAvatar = $topbarUser?->foto_profil_url
        ?? 'https://ui-avatars.com/api/?name='.urlencode($topbarUser?->nama ?? 'U').'&background=2563eb&color=fff';
@endphp

<header class="sticky top-0 z-30 flex h-16 flex-shrink-0 items-center gap-3 border-b border-slate-200 bg-white px-4 lg:px-8">
    {{-- Toggle sidebar --}}
    <button type="button" @click="toggleSidebar()"
        class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-lg text-slate-500 transition hover:bg-slate-100 hover:text-slate-700"
        title="Tampilkan / sembunyikan menu">
        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
        </svg>
    </button>

    {{-- Pencarian menu (⌘K / Ctrl+K) --}}
    <div class="relative flex-1 max-w-md" x-data="menuSearch({{ Illuminate\Support\Js::from($searchItems) }})" @keydown.escape="close()">
        <div class="relative">
            <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/>
            </svg>
            <input type="text" x-ref="input" x-model="query"
                @focus="open = true" @input="open = true; active = 0"
                @keydown.arrow-down.prevent="move(1)" @keydown.arrow-up.prevent="move(-1)"
                @keydown.enter.prevent="go()"
                placeholder="Cari menu..."
                class="w-full rounded-lg border border-slate-200 bg-slate-50 py-2 pl-9 pr-16 text-sm text-slate-700 placeholder-slate-400 transition focus:border-brand-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-brand-500/10">
            <kbd class="pointer-events-none absolute right-2.5 top-1/2 hidden -translate-y-1/2 rounded border border-slate-200 bg-white px-1.5 py-0.5 text-[10px] font-medium text-slate-400 sm:block">
                Ctrl K
            </kbd>
        </div>

        <div x-show="open && query.length > 0" x-cloak @click.outside="close()"
            class="scrollbar-slim scrollbar-slim-light absolute left-0 right-0 top-full z-40 mt-2 max-h-80 overflow-y-auto rounded-xl border border-slate-200 bg-white py-1.5 shadow-pop">
            <template x-for="(item, i) in results" :key="item.url + i">
                <a :href="item.url"
                    class="flex items-center justify-between gap-3 px-3 py-2 text-sm"
                    :class="i === active ? 'bg-brand-50 text-brand-700' : 'text-slate-700 hover:bg-slate-50'"
                    @mouseenter="active = i">
                    <span class="truncate font-medium" x-text="item.label"></span>
                    <span class="flex-shrink-0 text-xs text-slate-400" x-text="item.group"></span>
                </a>
            </template>
            <p x-show="results.length === 0" class="px-3 py-3 text-sm text-slate-400">Menu tidak ditemukan.</p>
        </div>
    </div>

    <div class="ml-auto flex items-center gap-1.5">
        {{-- Aksi cepat --}}
        @if (in_array($topbarRole, ['manajer', 'kasir'], true))
            <a href="{{ route('pos.kasir') }}" title="Buka Kasir POS"
                class="hidden h-9 w-9 items-center justify-center rounded-lg text-slate-500 transition hover:bg-slate-100 hover:text-brand-600 sm:flex">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
            </a>
        @endif

        @if ($topbarRole === 'manajer')
            <a href="{{ route('laporan.index') }}" title="Laporan Penjualan"
                class="hidden h-9 w-9 items-center justify-center rounded-lg text-slate-500 transition hover:bg-slate-100 hover:text-brand-600 sm:flex">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 17v-2m3 2v-4m3 4v-6m2 5H7a2 2 0 01-2-2V7a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </a>
        @endif

        <span class="mx-1.5 hidden h-6 w-px bg-slate-200 sm:block"></span>

        {{-- Dropdown user --}}
        <div class="relative" x-data="{ userMenu: false }" @keydown.escape="userMenu = false">
            <button type="button" @click="userMenu = ! userMenu"
                class="flex items-center gap-2.5 rounded-lg py-1 pl-1 pr-2 transition hover:bg-slate-100">
                <img src="{{ $topbarAvatar }}" alt="" class="h-9 w-9 rounded-full object-cover ring-2 ring-slate-100">
                <span class="hidden text-left sm:block">
                    <span class="block max-w-[140px] truncate text-sm font-semibold text-slate-800">{{ $topbarUser?->nama }}</span>
                    <span class="block text-xs capitalize text-slate-400">{{ $topbarRole }}</span>
                </span>
                <svg class="h-4 w-4 text-slate-400 transition-transform" :class="userMenu && 'rotate-180'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>

            <div x-show="userMenu" x-cloak @click.outside="userMenu = false"
                x-transition:enter="transition ease-out duration-150"
                x-transition:enter-start="opacity-0 -translate-y-1"
                x-transition:enter-end="opacity-100 translate-y-0"
                class="absolute right-0 top-full z-40 mt-2 w-60 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-pop">
                <div class="border-b border-slate-100 px-4 py-3">
                    <p class="truncate text-sm font-semibold text-slate-800">{{ $topbarUser?->nama }}</p>
                    <p class="truncate text-xs text-slate-500">{{ $topbarUser?->email }}</p>
                </div>
                <div class="py-1">
                    <a href="{{ route('profile.index') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50">
                        <svg class="h-4 w-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        Profil Saya
                    </a>
                    @if ($topbarRole === 'manajer')
                        <a href="{{ route('users.index') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50">
                            <svg class="h-4 w-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            Pengaturan
                        </a>
                    @endif
                </div>
                <form method="POST" action="{{ route('logout') }}" class="border-t border-slate-100">
                    @csrf
                    <button type="submit" class="flex w-full items-center gap-2.5 px-4 py-2.5 text-sm font-medium text-red-600 hover:bg-red-50">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>
