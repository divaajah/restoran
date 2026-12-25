@php
    use App\Support\Navigation;
    use Illuminate\Support\Facades\Auth;
    use Illuminate\Support\Facades\Route;

    $currentRoute = Route::currentRouteName();
    $user = Auth::user();
    $role = $user->role ?? '';
    $sections = Navigation::sections($role);

    $appName = config('app.name');
    $initials = collect(explode(' ', trim((string) $appName)))
        ->filter()
        ->take(2)
        ->map(fn ($word) => mb_strtoupper(mb_substr($word, 0, 1)))
        ->implode('') ?: 'R';
@endphp

<aside
    class="fixed inset-y-0 left-0 z-40 flex flex-col bg-navy-800 text-slate-300 transition-all duration-300 ease-in-out"
    :class="[
        collapsed ? 'w-[76px]' : 'w-64',
        sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0',
    ]"
>
    {{-- Logo --}}
    <div class="flex h-16 flex-shrink-0 items-center gap-3 px-4">
        <a href="{{ route('dashboard') }}" class="flex min-w-0 items-center gap-3">
            <span class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-lg bg-brand-600 text-sm font-bold text-white shadow-sm">
                {{ $initials }}
            </span>
            <span class="truncate text-[15px] font-semibold text-white transition-opacity duration-200"
                :class="collapsed ? 'hidden' : 'opacity-100'">{{ $appName }}</span>
        </a>
    </div>

    {{-- Profil singkat --}}
    <div class="mx-3 mb-2 flex items-center gap-3 rounded-lg bg-white/5 p-2" :class="collapsed && 'justify-center'">
        <img src="{{ $user?->foto_profil_url ?? 'https://ui-avatars.com/api/?name='.urlencode($user?->nama ?? 'U').'&background=2563eb&color=fff' }}"
            alt="" class="h-9 w-9 flex-shrink-0 rounded-full object-cover ring-2 ring-white/20">
        <div class="min-w-0" :class="collapsed ? 'hidden' : 'block'">
            <p class="truncate text-sm font-semibold text-white">{{ $user?->nama }}</p>
            <p class="truncate text-xs capitalize text-slate-400">{{ $user?->role }}</p>
        </div>
    </div>

    {{-- Menu --}}
    <nav class="scrollbar-slim flex-1 overflow-y-auto overflow-x-hidden px-3 py-2">
        @foreach ($sections as $section)
            <div class="mb-4">
                <p class="mb-1.5 px-2.5 text-[10px] font-bold uppercase tracking-[0.12em] text-slate-500"
                    :class="collapsed ? 'text-center' : ''">
                    <span :class="collapsed ? 'hidden' : 'inline'">{{ $section['title'] }}</span>
                    <span :class="collapsed ? 'inline' : 'hidden'">&middot;&middot;&middot;</span>
                </p>

                <ul class="space-y-1">
                    @foreach ($section['items'] as $item)
                        @if (! empty($item['children']))
                            @php $groupActive = Navigation::hasActiveChild($item['children'], $currentRoute); @endphp
                            <li x-data="{ open: {{ $groupActive ? 'true' : 'false' }} }">
                                <button type="button"
                                    @click="collapsed ? (window.location = '{{ $item['children'][0]['url'] }}') : (open = ! open)"
                                    class="group flex w-full items-center gap-3 rounded-lg px-2.5 py-2.5 text-sm font-medium transition {{ $groupActive ? 'bg-navy-600 text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}"
                                    :title="collapsed ? '{{ $item['label'] }}' : ''">
                                    @include('layouts.partials.sidebar-icon', ['name' => $item['icon']])
                                    <span class="flex-1 truncate text-left" :class="collapsed ? 'hidden' : 'block'">{{ $item['label'] }}</span>
                                    <svg class="h-4 w-4 flex-shrink-0 text-slate-400 transition-transform duration-200"
                                        :class="[collapsed ? 'hidden' : 'block', open && 'rotate-180']"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </button>

                                <ul x-show="open && ! collapsed" x-cloak class="mt-1 space-y-0.5 pl-3">
                                    @foreach ($item['children'] as $child)
                                        @php $childActive = Navigation::matches($child['patterns'] ?? [], $currentRoute); @endphp
                                        <li>
                                            <a href="{{ $child['url'] }}"
                                                class="flex items-center gap-2.5 rounded-lg px-2.5 py-2 text-[13px] transition {{ $childActive ? 'bg-brand-600 font-medium text-white shadow-sm' : 'text-slate-400 hover:bg-white/10 hover:text-white' }}">
                                                <span class="h-1.5 w-1.5 flex-shrink-0 rounded-full {{ $childActive ? 'bg-white' : 'bg-slate-500' }}"></span>
                                                <span class="truncate">{{ $child['label'] }}</span>
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </li>
                        @else
                            @php $active = Navigation::matches($item['patterns'] ?? [], $currentRoute); @endphp
                            <li>
                                <a href="{{ $item['url'] }}"
                                    class="flex items-center gap-3 rounded-lg px-2.5 py-2.5 text-sm font-medium transition {{ $active ? 'bg-brand-600 text-white shadow-sm' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}"
                                    :title="collapsed ? '{{ $item['label'] }}' : ''">
                                    @include('layouts.partials.sidebar-icon', ['name' => $item['icon']])
                                    <span class="truncate" :class="collapsed ? 'hidden' : 'block'">{{ $item['label'] }}</span>
                                </a>
                            </li>
                        @endif
                    @endforeach
                </ul>
            </div>
        @endforeach
    </nav>

    {{-- Logout --}}
    <div class="flex-shrink-0 border-t border-white/10 p-3">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                class="flex w-full items-center gap-3 rounded-lg px-2.5 py-2.5 text-sm font-medium text-slate-300 transition hover:bg-white/10 hover:text-white"
                :title="collapsed ? 'Logout' : ''">
                <svg class="h-5 w-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
                <span :class="collapsed ? 'hidden' : 'block'">Logout</span>
            </button>
        </form>
    </div>
</aside>
