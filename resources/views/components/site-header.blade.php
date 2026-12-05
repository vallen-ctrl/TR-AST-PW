@php
    $filters = [
        'program' => request()->query('program'),
        'lokasi' => request()->query('lokasi'),
        'semester' => request()->query('semester'),
        'q' => trim((string) request()->query('q')),
    ];

    $initial = auth()->check() ? mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) : '?';
    $statusUrl = auth()->check() ? route('dashboard') : route('login');
    $isHome = request()->routeIs('home');

    $navBase = 'font-hand text-lg transition focus:outline-none focus-visible:ring-4 focus-visible:ring-black/20';
@endphp

<header x-data="{ menu: false }" class="sticky top-0 z-50 border-b-[3px] border-black bg-[#FFFDF5] px-4 pb-4 pt-4 sm:px-6 sm:pb-5 sm:pt-5 lg:px-8">
    <div class="flex items-center gap-3">
        <a href="{{ route('home') }}"
           class="group flex shrink-0 items-center gap-2.5 focus:outline-none focus-visible:ring-4 focus-visible:ring-black/30">
            <x-application-logo class="h-11 w-11 transition group-hover:-rotate-6 sm:h-12 sm:w-12" />
            <span class="font-display text-2xl font-extrabold tracking-tight sm:text-[1.7rem]">
                Edu<span class="text-[#8A2BE2]">.</span>com
            </span>
        </a>

        {{-- Menu desktop --}}
        <nav class="ml-2 hidden items-center gap-4 lg:flex xl:gap-5">
            <a href="{{ route('home') }}"
               @if ($isHome) aria-current="page" @endif
               class="{{ $navBase }} {{ $isHome ? 'underline decoration-2 underline-offset-4' : 'hover:underline hover:decoration-2 hover:underline-offset-4' }}">
                Rekomendasi Beasiswa
            </a>
            <a href="{{ $statusUrl }}"
               class="{{ $navBase }} hover:underline hover:decoration-2 hover:underline-offset-4">
                Status Pengajuan
            </a>
        </nav>

        <div class="ml-auto flex items-center gap-2">
            {{-- Pencarian --}}
            <form method="GET" action="{{ route('home') }}" class="relative hidden md:block">
                @foreach (['program', 'lokasi', 'semester'] as $filterKey)
                    @if ($filters[$filterKey])
                        <input type="hidden" name="{{ $filterKey }}" value="{{ $filters[$filterKey] }}">
                    @endif
                @endforeach

                <label for="nav-search" class="sr-only">Cari beasiswa</label>
                <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true">
                    <circle cx="11" cy="11" r="7" />
                    <path d="m20 20-3.5-3.5" />
                </svg>
                <input id="nav-search"
                       type="search"
                       name="q"
                       value="{{ $filters['q'] }}"
                       placeholder="Cari beasiswa..."
                       class="w-40 rounded-full border-[3px] border-black bg-white py-1.5 pl-9 pr-3 font-hand text-base placeholder:text-black/40 focus:outline-none focus:ring-4 focus:ring-[#8A2BE2]/30 lg:w-56">
            </form>

            {{-- Notifikasi --}}
            <a href="{{ $statusUrl }}"
               class="hidden h-10 w-10 place-items-center rounded-full border-[3px] border-black bg-white shadow-[2px_2px_0_0_#000] transition hover:-translate-y-0.5 hover:bg-[#B8FF00] focus:outline-none focus-visible:ring-4 focus-visible:ring-black/30 sm:grid"
               title="Notifikasi">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M6 9a6 6 0 1 1 12 0c0 4 1.5 5.5 1.5 5.5h-15S6 13 6 9Z" />
                    <path d="M10 18.5a2.2 2.2 0 0 0 4 0" />
                </svg>
            </a>

            {{-- Akun --}}
            @auth
                <x-dropdown align="right" width="56" content-classes="p-1.5 bg-neo-cream">
                    <x-slot name="trigger">
                        <button type="button"
                                class="hidden items-center gap-2 rounded-full border-[3px] border-black bg-white py-1 pl-1 pr-2 shadow-[2px_2px_0_0_#000] transition hover:-translate-y-0.5 hover:bg-[#B8FF00] focus:outline-none focus-visible:ring-4 focus-visible:ring-black/30 sm:flex"
                                title="{{ auth()->user()->name }}">
                            <span class="grid h-8 w-8 place-items-center rounded-full border-2 border-black bg-[#8A2BE2] font-display text-sm font-extrabold text-white">
                                {{ $initial }}
                            </span>
                            <span class="max-w-[9rem] truncate font-hand text-sm">{{ auth()->user()->name }}</span>
                            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M5.3 7.3a1 1 0 0 1 1.4 0L10 10.6l3.3-3.3a1 1 0 1 1 1.4 1.4l-4 4a1 1 0 0 1-1.4 0l-4-4a1 1 0 0 1 0-1.4Z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="mb-1 border-b-2 border-black/10 px-4 pb-2 pt-1">
                            <p class="font-display text-sm font-extrabold leading-tight">{{ auth()->user()->name }}</p>
                            <p class="truncate font-hand text-xs text-black/60">{{ auth()->user()->email }}</p>
                        </div>

                        <x-dropdown-link :href="route('profile.edit')">Profil saya</x-dropdown-link>
                        <x-dropdown-link :href="route('dashboard')">Status pengajuan</x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}" class="mt-1 border-t-2 border-black/10 pt-1">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                             onclick="event.preventDefault(); this.closest('form').submit();">
                                Keluar
                            </x-dropdown-link>
                        </form>
                                  </x-slot>
                </x-dropdown>

                {{-- Tombol Keluar (desktop) --}}
                <form method="POST" action="{{ route('logout') }}" class="hidden sm:block">
                    @csrf
                    <button type="submit"
                            class="rounded-xl border-[3px] border-black bg-[#FF8A80] px-3 py-1.5 font-hand text-base shadow-[3px_3px_0_0_#000] transition hover:-translate-y-0.5 hover:bg-[#B8FF00] focus:outline-none focus-visible:ring-4 focus-visible:ring-black/30">
                        Keluar
                    </button>
                </form>
            @else
                <div class="hidden items-center gap-2 sm:flex">
                    @if (Route::has('login'))
                        <a href="{{ route('login') }}"
                           class="rounded-xl border-[3px] border-black bg-white px-3 py-1.5 font-hand text-base shadow-[3px_3px_0_0_#000] transition hover:-translate-y-0.5 hover:bg-[#B8FF00] focus:outline-none focus-visible:ring-4 focus-visible:ring-black/30">
                            Masuk
                        </a>
                    @endif
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}"
                           class="rounded-xl border-[3px] border-black bg-[#8A2BE2] px-3 py-1.5 font-hand text-base text-white shadow-[3px_3px_0_0_#000] transition hover:-translate-y-0.5 hover:bg-[#7A1FD0] focus:outline-none focus-visible:ring-4 focus-visible:ring-black/30">
                            Daftar
                        </a>
                    @endif
                </div>
            @endauth

            {{-- Hamburger --}}
            <button type="button"
                    @click="menu = ! menu"
                    class="grid h-10 w-10 place-items-center rounded-xl border-[3px] border-black bg-white shadow-[3px_3px_0_0_#000] transition hover:bg-[#B8FF00] focus:outline-none focus-visible:ring-4 focus-visible:ring-black/30 lg:hidden"
                    :aria-expanded="menu"
                    aria-label="Buka menu">
                <svg x-show="!menu" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" aria-hidden="true">
                    <path d="M4 7h16M4 12h16M4 17h16" />
                </svg>
                <svg x-show="menu" x-cloak class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" aria-hidden="true">
                    <path d="m6 6 12 12M18 6 6 18" />
                </svg>
            </button>
        </div>
    </div>

    {{-- Menu mobile --}}
    <div x-show="menu" x-cloak x-transition.opacity
         class="mt-4 rounded-2xl border-[3px] border-black bg-[#FFFDF5] p-4 shadow-[5px_5px_0_0_#000] lg:hidden">
        <form method="GET" action="{{ route('home') }}" class="relative">
            @foreach (['program', 'lokasi', 'semester'] as $filterKey)
                @if ($filters[$filterKey])
                    <input type="hidden" name="{{ $filterKey }}" value="{{ $filters[$filterKey] }}">
                @endif
            @endforeach

            <label for="mobile-search" class="sr-only">Cari beasiswa</label>
            <svg class="pointer-events-none absolute left-3.5 top-1/2 h-5 w-5 -translate-y-1/2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true">
                <circle cx="11" cy="11" r="7" />
                <path d="m20 20-3.5-3.5" />
            </svg>
            <input id="mobile-search"
                   type="search"
                   name="q"
                   value="{{ $filters['q'] }}"
                   placeholder="Cari beasiswa..."
                   class="w-full rounded-full border-[3px] border-black bg-white py-2 pl-10 pr-4 font-hand text-base placeholder:text-black/40 focus:outline-none focus:ring-4 focus:ring-[#8A2BE2]/30">
        </form>

        <nav class="mt-3 flex flex-col gap-1.5">
            <a href="{{ route('home') }}"
               class="rounded-lg border-2 border-black bg-[#B8FF00] px-3 py-2 font-hand text-base shadow-[2px_2px_0_0_#000]">
                Rekomendasi Beasiswa
            </a>
            <a href="{{ $statusUrl }}"
               class="rounded-lg border-2 border-black bg-white px-3 py-2 font-hand text-base shadow-[2px_2px_0_0_#000]">
                Status Pengajuan
            </a>
        </nav>

        <div class="mt-3 flex gap-2 border-t-2 border-black/10 pt-3">
            @auth
                <a href="{{ route('dashboard') }}"
                   class="flex flex-1 items-center justify-center gap-2 rounded-xl border-[3px] border-black bg-[#8A2BE2] px-3 py-2 font-hand text-base text-white shadow-[3px_3px_0_0_#000]">
                    Dashboard
                </a>
                <form method="POST" action="{{ route('logout') }}" class="flex-1">
                    @csrf
                    <button type="submit"
                            class="w-full rounded-xl border-[3px] border-black bg-[#FF8A80] px-3 py-2 text-center font-hand text-base shadow-[3px_3px_0_0_#000]">
                        Keluar
                    </button>
                </form>
            @else
                @if (Route::has('login'))
                    <a href="{{ route('login') }}"
                       class="flex-1 rounded-xl border-[3px] border-black bg-white px-3 py-2 text-center font-hand text-base shadow-[3px_3px_0_0_#000]">
                        Masuk
                    </a>
                @endif
                @if (Route::has('register'))
                    <a href="{{ route('register') }}"
                       class="flex-1 rounded-xl border-[3px] border-black bg-[#8A2BE2] px-3 py-2 text-center font-hand text-base text-white shadow-[3px_3px_0_0_#000]">
                        Daftar
                    </a>
                @endif
            @endauth
        </div>
    </div>
</header>
