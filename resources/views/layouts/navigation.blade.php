@php
    $user = Auth::user();
    $userName = $user?->name ?? 'Guest';
    $userEmail = $user?->email ?? '';

    if ($user && ((method_exists($user, 'hasRole') && $user->hasRole('Super Admin')) || ($user->relationLoaded('role') && $user->role?->name === 'Super Admin'))) {
        $roleLabel = 'Super Admin';
    } elseif ($user?->usertype === 'admin') {
        $roleLabel = 'Admin K3';
    } elseif ($user?->usertype === 'pgo') {
        $roleLabel = 'Karyawan PGO';
    } elseif ($user?->usertype === 'user') {
        $roleLabel = 'Vendor';
    } else {
        $roleLabel = 'Pengguna';
    }

    $words = preg_split('/\s+/', trim($userName)) ?: [];
    $words = array_values(array_filter($words, fn ($word) => $word !== ''));
    $businessPrefixes = ['PT', 'PT.', 'CV', 'CV.', 'UD', 'UD.'];

    while (count($words) > 1 && in_array(strtoupper($words[0]), $businessPrefixes, true)) {
        array_shift($words);
    }

    $initials = collect($words)
        ->take(2)
        ->map(function ($word) {
            $cleaned = preg_replace('/^[^\p{L}\p{N}]+/u', '', $word);
            $source = $cleaned !== '' ? $cleaned : $word;

            return mb_strtoupper(mb_substr($source, 0, 1));
        })
        ->implode('');

    $initials = $initials !== '' ? $initials : 'U';
@endphp

<nav
    x-data="{ open: false }"
    @click.outside="open = false"
    @keydown.escape.window="open = false"
    class="sticky top-0 z-50 px-3 pt-3 sm:px-6 lg:px-8"
>
    {{-- Floating Frosted Glass Bar --}}
    <div class="mx-auto max-w-7xl rounded-2xl bg-white/90 backdrop-blur-xl border border-slate-200/80 shadow-[0_8px_30px_rgb(15,23,42,0.06)] transition-all">
        <div class="flex items-center justify-between gap-3 h-16 sm:h-[72px] px-3 sm:px-5">

            {{-- KIRI: Brand Capsule & Tipografi --}}
            <div class="flex items-center gap-3 min-w-0">
                <div class="inline-flex items-center gap-1.5 sm:gap-2 rounded-xl bg-emerald-50/80 border border-emerald-100/90 p-1.5 shrink-0">
                    <img
                        src="{{ asset('images/logo-k3-128.png') }}"
                        width="36"
                        height="36"
                        alt="Logo K3"
                        class="w-8 h-8 sm:w-9 sm:h-9 rounded-lg bg-white p-0.5 object-contain shadow-sm"
                    >
                    <img
                        src="{{ asset('images/logo-st-128.png') }}"
                        width="36"
                        height="36"
                        alt="Logo Semen Tonasa"
                        class="w-8 h-8 sm:w-9 sm:h-9 rounded-lg bg-white p-0.5 object-contain shadow-sm"
                    >
                </div>

                {{-- Desktop Title & Tagline --}}
                <div class="hidden sm:flex flex-col min-w-0">
                    <h1 class="text-sm md:text-[15px] font-semibold tracking-tight text-slate-900 truncate">
                        Unit Occupational Health & Safety
                    </h1>
                    <div class="flex items-center gap-2 mt-0.5 flex-wrap">
                        <span class="text-xs font-medium text-slate-500">PT. Semen Tonasa</span>
                        <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 border border-emerald-200/70 px-2.5 py-0.5 text-[11px] font-medium text-emerald-700">
                            <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M12 3l7 4v5c0 5-3.5 7.5-7 9-3.5-1.5-7-4-7-9V7l7-4z" />
                                <path d="M9 12l2 2 4-4" />
                            </svg>
                            <span>Berangkat sehat, pulang selamat</span>
                        </span>
                    </div>
                </div>

                {{-- Mobile Title & Tagline --}}
                <div class="flex sm:hidden flex-col min-w-0">
                    <h1 class="text-sm font-semibold tracking-tight text-slate-900 truncate">
                        OHS Semen Tonasa
                    </h1>
                    <p class="text-[10px] font-medium text-emerald-700 truncate">
                        Berangkat sehat, pulang selamat
                    </p>
                </div>
            </div>

            {{-- TENGAH-KANAN & KANAN --}}
            <div class="flex items-center gap-3 shrink-0">
                {{-- Pill Status Portal (Desktop >= lg) --}}
                <div class="hidden lg:inline-flex items-center gap-2 rounded-full bg-slate-50/90 border border-slate-200/80 px-3 py-1.5 text-xs font-medium text-slate-600 shrink-0">
                    <span class="w-2 h-2 rounded-full bg-emerald-500" aria-hidden="true"></span>
                    <span>Izin Kerja K3 &bull; Aktif</span>
                </div>

                {{-- User Chip & Dropdown Modern (Desktop >= sm) --}}
                <div class="hidden sm:flex items-center gap-3">
                    <div
                        x-data="{ userMenuOpen: false }"
                        @click.outside="userMenuOpen = false"
                        @keydown.escape.window="userMenuOpen = false"
                        class="relative"
                    >
                        <button
                            type="button"
                            @click="userMenuOpen = !userMenuOpen"
                            :aria-expanded="userMenuOpen.toString()"
                            aria-haspopup="menu"
                            class="flex items-center gap-2.5 rounded-full bg-white hover:bg-slate-50 border border-slate-200/90 pl-1.5 pr-3 py-1 shadow-sm hover:shadow transition focus:outline-none focus:ring-2 focus:ring-emerald-500/30"
                        >
                            <span class="w-9 h-9 rounded-full bg-gradient-to-br from-emerald-500 to-teal-600 text-white text-xs font-semibold flex items-center justify-center ring-2 ring-emerald-100 shadow-sm shrink-0">
                                {{ $initials }}
                            </span>

                            <span class="text-left min-w-0">
                                <span class="block text-xs font-semibold text-slate-800 max-w-[180px] truncate">
                                    {{ $userName }}
                                </span>
                                <span class="inline-block mt-0.5 rounded-full bg-emerald-50 px-2 py-0.5 text-[10px] font-medium text-emerald-700 leading-tight">
                                    {{ $roleLabel }}
                                </span>
                            </span>

                            <svg
                                class="w-4 h-4 text-slate-400 transition-transform duration-200 shrink-0"
                                :class="{ 'rotate-180': userMenuOpen }"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.75"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                aria-hidden="true"
                            >
                                <path d="M6 9l6 6 6-6" />
                            </svg>
                        </button>

                        {{-- Dropdown Card --}}
                        <div
                            x-show="userMenuOpen"
                            x-cloak
                            x-transition:enter="transition ease-out duration-150"
                            x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                            x-transition:leave="transition ease-in duration-100"
                            x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                            x-transition:leave-end="opacity-0 scale-95 -translate-y-1"
                            role="menu"
                            class="absolute right-0 mt-2.5 w-64 origin-top-right rounded-2xl bg-white border border-slate-200/90 shadow-[0_12px_36px_rgb(15,23,42,0.12)] overflow-hidden z-50"
                        >
                            {{-- Header Ringkasan Akun --}}
                            <div class="px-4 py-3 bg-slate-50/70 border-b border-slate-100">
                                <div class="flex items-center justify-between gap-2">
                                    <p class="text-xs font-semibold text-slate-800 truncate">
                                        {{ $userName }}
                                    </p>
                                    <span class="rounded-full bg-emerald-50 border border-emerald-200/70 px-2 py-0.5 text-[10px] font-medium text-emerald-700 shrink-0">
                                        {{ $roleLabel }}
                                    </span>
                                </div>
                                @if ($userEmail !== '')
                                    <p class="mt-0.5 text-xs text-slate-500 truncate">
                                        {{ $userEmail }}
                                    </p>
                                @endif
                            </div>

                            {{-- Item Menu --}}
                            <div class="p-1.5 space-y-0.5">
                                <a
                                    href="{{ route('profile.edit') }}"
                                    role="menuitem"
                                    class="flex items-center gap-2.5 w-full rounded-xl px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100/80 hover:text-slate-900 transition"
                                >
                                    <svg class="w-4 h-4 text-slate-400 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                                        <circle cx="12" cy="7" r="4" />
                                    </svg>
                                    <span>Profile</span>
                                </a>

                                <div class="my-1 border-t border-slate-100"></div>

                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button
                                        type="submit"
                                        role="menuitem"
                                        class="rounded-xl px-3 py-2 text-sm font-medium text-rose-600 hover:bg-rose-50 transition flex items-center gap-2.5 w-full text-left"
                                    >
                                        <svg class="w-4 h-4 text-rose-500 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                                            <polyline points="16 17 21 12 16 7" />
                                            <line x1="21" y1="12" x2="9" y2="12" />
                                        </svg>
                                        <span>Log Out</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Mobile Hamburger Toggle --}}
                <div class="sm:hidden">
                    <button
                        type="button"
                        @click="open = !open"
                        :aria-expanded="open.toString()"
                        aria-label="Buka menu navigasi"
                        class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-slate-50 hover:bg-slate-100 border border-slate-200/80 text-slate-700 transition focus:outline-none focus:ring-2 focus:ring-emerald-500/30"
                    >
                        <svg
                            x-show="!open"
                            class="w-5 h-5"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.75"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            aria-hidden="true"
                        >
                            <line x1="4" y1="7" x2="20" y2="7" />
                            <line x1="4" y1="12" x2="20" y2="12" />
                            <line x1="4" y1="17" x2="20" y2="17" />
                        </svg>
                        <svg
                            x-show="open"
                            x-cloak
                            class="w-5 h-5"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.75"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            aria-hidden="true"
                        >
                            <line x1="18" y1="6" x2="6" y2="18" />
                            <line x1="6" y1="6" x2="18" y2="18" />
                        </svg>
                    </button>
                </div>
            </div>

        </div>
    </div>

    {{-- Mobile Floating Slide-Down Menu --}}
    <div
        x-show="open"
        x-cloak
        x-transition:enter="transition ease-out duration-150"
        x-transition:enter-start="opacity-0 -translate-y-2 scale-[0.99]"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-100"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 -translate-y-2 scale-[0.99]"
        class="sm:hidden max-w-7xl mx-auto mt-2 rounded-2xl bg-white/95 backdrop-blur-xl border border-slate-200/80 shadow-[0_12px_36px_rgb(15,23,42,0.12)] overflow-hidden"
    >
        {{-- Ringkasan Profil --}}
        <div class="flex items-center gap-3 px-4 py-3.5 bg-slate-50/80 border-b border-slate-100">
            <span class="w-10 h-10 rounded-full bg-gradient-to-br from-emerald-500 to-teal-600 text-white text-xs font-semibold flex items-center justify-center ring-2 ring-emerald-100 shadow-sm shrink-0">
                {{ $initials }}
            </span>
            <div class="min-w-0 flex-1">
                <div class="flex items-center gap-2">
                    <p class="text-sm font-semibold text-slate-800 truncate">
                        {{ $userName }}
                    </p>
                    <span class="rounded-full bg-emerald-50 border border-emerald-200/70 px-2 py-0.5 text-[10px] font-medium text-emerald-700 shrink-0">
                        {{ $roleLabel }}
                    </span>
                </div>
                @if ($userEmail !== '')
                    <p class="text-xs text-slate-500 truncate mt-0.5">
                        {{ $userEmail }}
                    </p>
                @endif
            </div>
        </div>

        {{-- Daftar Menu --}}
        <div class="p-2 space-y-1">
            <a
                href="{{ route('dashboard') }}"
                class="flex items-center gap-2.5 w-full rounded-xl px-3 py-2.5 text-sm font-medium transition {{ request()->routeIs('dashboard') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-700 hover:bg-slate-100/80' }}"
            >
                <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('dashboard') ? 'text-emerald-600' : 'text-slate-400' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 10.5L12 3l9 7.5" />
                    <path d="M5 9.5V20a1 1 0 0 0 1 1h4v-6h4v6h4a1 1 0 0 0 1-1V9.5" />
                </svg>
                <span>Dashboard</span>
            </a>

            <a
                href="{{ route('profile.edit') }}"
                class="flex items-center gap-2.5 w-full rounded-xl px-3 py-2.5 text-sm font-medium transition {{ request()->routeIs('profile.edit') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-700 hover:bg-slate-100/80' }}"
            >
                <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('profile.edit') ? 'text-emerald-600' : 'text-slate-400' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                    <circle cx="12" cy="7" r="4" />
                </svg>
                <span>Profile</span>
            </a>

            <div class="my-1 border-t border-slate-100"></div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button
                    type="submit"
                    class="flex items-center gap-2.5 w-full rounded-xl px-3 py-2.5 text-sm font-medium text-rose-600 hover:bg-rose-50 transition text-left"
                >
                    <svg class="w-4 h-4 text-rose-500 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                        <polyline points="16 17 21 12 16 7" />
                        <line x1="21" y1="12" x2="9" y2="12" />
                    </svg>
                    <span>Log Out</span>
                </button>
            </form>
        </div>
    </div>
</nav>
