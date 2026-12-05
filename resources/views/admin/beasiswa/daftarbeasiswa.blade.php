
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Kelola Beasiswa — Edu.com</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=baloo-2:400,600,700,800|patrick-hand:400" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-[#FFE600] font-hand text-black antialiased">
        @php
            $badgeStyles = [
                'open' => 'bg-[#B8FF00] text-black',
                'soon' => 'bg-[#FF9F1C] text-black',
                'closed' => 'bg-[#FF8A80] text-black',
                'not_open' => 'bg-[#FFD27A] text-black',
            ];

            $quotaStyles = [
                'open' => 'bg-[#E7FFB8]',
                'soon' => 'bg-[#FFC46B]',
                'closed' => 'bg-[#FFFDF5]',
                'not_open' => 'bg-[#FFFDF5]',
            ];
        @endphp

        <div class="flex min-h-screen w-full flex-col">
            <div class="neo-dots flex flex-1 flex-col">
                {{-- Header --}}
                <x-site-header />

                {{-- Judul & aksi admin --}}
                <section class="px-4 pt-5 sm:px-6 sm:pt-6 lg:px-8">
                    @if (session('status'))
                        <div class="mb-4 rounded-2xl border-[3px] border-black bg-[#B8FF00] px-4 py-2 shadow-[4px_4px_0_0_#000]" role="status">
                            {{ session('status') }}
                        </div>
                    @endif

                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <span class="neo-badge bg-[#8A2BE2] text-white">Admin</span>
                            <h1 class="mt-2 font-display text-2xl font-extrabold leading-tight sm:text-3xl">Daftar beasiswa</h1>
                            <p class="font-hand text-base text-black/70">Semua beasiswa yang sudah dibuat. Klik Edit untuk mengubah datanya.</p>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            <a href="{{ route('admin.dashboard') }}"
                               class="rounded-xl border-[3px] border-black bg-white px-3 py-1.5 font-hand text-base shadow-[3px_3px_0_0_#000] transition hover:-translate-y-0.5 hover:bg-[#B8FF00] focus:outline-none focus-visible:ring-4 focus-visible:ring-black/30">
                                Pengajuan masuk
                            </a>
                            <a href="{{ route('admin.beasiswa.create') }}"
                               class="rounded-xl border-[3px] border-black bg-[#8A2BE2] px-3 py-1.5 font-hand text-base text-white shadow-[3px_3px_0_0_#000] transition hover:-translate-y-0.5 focus:outline-none focus-visible:ring-4 focus-visible:ring-black/30">
                                Tambah beasiswa
                            </a>
                        </div>
                    </div>
                </section>

                {{-- Filter --}}
                <section class="px-4 pt-5 sm:px-6 sm:pt-6 lg:px-8">
                    <form method="GET" action="{{ route('admin.beasiswa.index') }}"
                          class="rounded-[26px] border-[3px] border-black bg-[#8A2BE2] p-3 shadow-[6px_6px_0_0_#000] sm:rounded-[28px] sm:p-4">
                        @if ($filters['q'] !== '')
                            <input type="hidden" name="q" value="{{ $filters['q'] }}">
                        @endif

                        <div class="grid gap-3 md:grid-cols-3">
                            {{-- Program --}}
                            <label for="filter-program"
                                   class="relative flex cursor-pointer items-center gap-3 rounded-2xl border-[3px] border-black bg-[#B8FF00] px-3 py-2 shadow-[3px_3px_0_0_#000] transition focus-within:ring-4 focus-within:ring-black/20 hover:-translate-y-0.5">
                                <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl border-[3px] border-black bg-white">
                                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M12 4 2.5 8.5 12 13l9.5-4.5L12 4Z" />
                                        <path d="M6 10.5V15c0 1.7 2.7 3 6 3s6-1.3 6-3v-4.5" />
                                        <path d="M21.5 9v5" />
                                    </svg>
                                </span>
                                <span class="min-w-0 flex-1">
                                    <span class="block font-hand text-xs leading-none text-black/60">Program</span>
                                    <select id="filter-program" name="program" class="neo-select mt-1 pr-7">
                                        <option value="">Semua Program</option>
                                        @foreach ($programs as $program)
                                            <option value="{{ $program }}" @selected($filters['program'] === $program)>{{ $program }}</option>
                                        @endforeach
                                    </select>
                                </span>
                                <svg class="pointer-events-none absolute right-3.5 top-1/2 h-5 w-5 -translate-y-1/2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="m6 9 6 6 6-6" />
                                </svg>
                            </label>

                            {{-- Lokasi --}}
                            <label for="filter-lokasi"
                                   class="relative flex cursor-pointer items-center gap-3 rounded-2xl border-[3px] border-black bg-[#B8FF00] px-3 py-2 shadow-[3px_3px_0_0_#000] transition focus-within:ring-4 focus-within:ring-black/20 hover:-translate-y-0.5">
                                <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl border-[3px] border-black bg-white">
                                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M12 21s7-5.5 7-11a7 7 0 1 0-14 0c0 5.5 7 11 7 11Z" />
                                        <circle cx="12" cy="10" r="2.6" />
                                    </svg>
                                </span>
                                <span class="min-w-0 flex-1">
                                    <span class="block font-hand text-xs leading-none text-black/60">Lokasi</span>
                                    <select id="filter-lokasi" name="lokasi" class="neo-select mt-1 pr-7">
                                        <option value="">Semua Lokasi</option>
                                        @foreach ($locations as $location)
                                            <option value="{{ $location }}" @selected($filters['lokasi'] === $location)>{{ $location }}</option>
                                        @endforeach
                                    </select>
                                </span>
                                <svg class="pointer-events-none absolute right-3.5 top-1/2 h-5 w-5 -translate-y-1/2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="m6 9 6 6 6-6" />
                                </svg>
                            </label>

                            {{-- Semester --}}
                            <label for="filter-semester"
                                   class="relative flex cursor-pointer items-center gap-3 rounded-2xl border-[3px] border-black bg-[#B8FF00] px-3 py-2 shadow-[3px_3px_0_0_#000] transition focus-within:ring-4 focus-within:ring-black/20 hover:-translate-y-0.5">
                                <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl border-[3px] border-black bg-white">
                                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <rect x="3.5" y="5" width="17" height="15" rx="2.5" />
                                        <path d="M3.5 10h17M8 3v4M16 3v4" />
                                    </svg>
                                </span>
                                <span class="min-w-0 flex-1">
                                    <span class="block font-hand text-xs leading-none text-black/60">Semester</span>
                                    <select id="filter-semester" name="semester" class="neo-select mt-1 pr-7">
                                        <option value="">Semua Semester</option>
                                        @foreach ($semesters as $semester)
                                            <option value="{{ $semester }}" @selected((string) $filters['semester'] === (string) $semester)>Semester {{ $semester }}</option>
                                        @endforeach
                                    </select>
                                </span>
                                <svg class="pointer-events-none absolute right-3.5 top-1/2 h-5 w-5 -translate-y-1/2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="m6 9 6 6 6-6" />
                                </svg>
                            </label>
                        </div>
                    </form>
                </section>

                {{-- Daftar beasiswa --}}
                <main id="beasiswa" class="flex-1 px-4 py-6 sm:px-6 sm:py-8 lg:px-8">
                    @if ($scholarships->isNotEmpty())
                        <div class="grid gap-5 md:grid-cols-2 md:gap-6">
                            @foreach ($scholarships as $scholarship)
                                <article class="flex flex-col rounded-[28px] border-[3px] border-black bg-[#FFFDF5] p-4 shadow-[6px_6px_0_0_#000] sm:p-5">
                                    <div class="flex items-start justify-between gap-3">
                                        <span class="neo-badge {{ $badgeStyles[$scholarship['status']] ?? 'bg-white text-black' }}">
                                            {{ $scholarship['badge'] }}
                                        </span>
                                    </div>

                                    <h2 class="mt-3 font-display text-xl font-extrabold leading-tight sm:text-[1.35rem]">
                                        {{ $scholarship['name'] }}
                                    </h2>
                                    <p class="mt-1 font-hand text-base leading-snug text-black/70">
                                        {{ $scholarship['institution'] }}
                                    </p>

                                    <div class="mt-3 rounded-xl border-2 border-black bg-[#EEF1F8] p-3">
                                        <p class="font-display text-xs font-extrabold uppercase tracking-wide">Syarat Utama:</p>
                                        <p class="mt-0.5 font-hand text-sm leading-snug">{{ $scholarship['requirements'] }}</p>
                                    </div>

                                    <div class="mt-3 flex flex-wrap items-center gap-2">
                                        <div class="w-[86px] shrink-0 rounded-xl border-2 border-black {{ $quotaStyles[$scholarship['status']] ?? 'bg-[#FFFDF5]' }} px-2 py-1.5 text-center">
                                            <span class="block font-hand text-[11px] leading-none">Sisa Kuota</span>
                                            <span class="font-display text-xl font-extrabold leading-tight">
                                                {{ $scholarship['taken'] }}/{{ $scholarship['quota'] }}
                                            </span>
                                        </div>

                                        <div class="flex min-w-0 flex-1 flex-wrap items-center gap-2">
                                            <div class="space-y-1.5">
                                                <span class="block whitespace-nowrap rounded-md border-2 border-black bg-[#9ED8FF] px-2 py-0.5 font-hand text-xs leading-tight">
                                                    Dibuka: {{ $scholarship['open_date'] }}
                                                </span>
                                                <span class="block whitespace-nowrap rounded-md border-2 border-black bg-[#FFD27A] px-2 py-0.5 font-hand text-xs leading-tight">
                                                    Ditutup: {{ $scholarship['close_date'] }}
                                                </span>
                                            </div>

                                            <ul class="space-y-0.5 font-hand text-xs leading-tight">
                                                <li>- {{ $scholarship['program'] }}</li>
                                                <li>- {{ $scholarship['lokasi'] }}</li>
                                                <li>- IPK min. {{ number_format((float) $scholarship['min_ipk'], 2) }}</li>
                                            </ul>
                                        </div>
                                    </div>

                                    <a href="{{ route('admin.beasiswa.edit', $scholarship['id']) }}"
                                       class="mt-4 inline-flex w-full items-center justify-center gap-2 rounded-xl border-[3px] border-black bg-[#8A2BE2] px-4 py-2.5 font-display text-base font-extrabold text-white shadow-[4px_4px_0_0_#000] transition hover:-translate-y-0.5 hover:shadow-[5px_6px_0_0_#000] active:translate-y-0.5 active:shadow-[2px_2px_0_0_#000] focus:outline-none focus-visible:ring-4 focus-visible:ring-black/30">
                                        Edit beasiswa
                                        <span aria-hidden="true">✎</span>
                                    </a>
                                </article>
                            @endforeach
                        </div>
                    @else
                        <div class="rounded-[28px] border-[3px] border-black bg-[#FFFDF5] p-8 text-center shadow-[6px_6px_0_0_#000]">
                            <p class="font-display text-2xl font-extrabold">Belum ada beasiswa yang cocok</p>
                            <p class="mt-2 font-hand text-lg text-black/70">
                                Coba ubah kata kunci atau filter program, lokasi, dan semester.
                            </p>
                            <a href="{{ route('admin.beasiswa.index') }}"
                               class="mt-5 inline-flex items-center justify-center rounded-xl border-[3px] border-black bg-[#B8FF00] px-5 py-2 font-display text-base font-extrabold shadow-[4px_4px_0_0_#000] transition hover:-translate-y-0.5 focus:outline-none focus-visible:ring-4 focus-visible:ring-black/30">
                                Reset pencarian
                            </a>
                        </div>
                    @endif
                </main>

                {{-- Footer --}}
                <footer class="border-t-[3px] border-black px-4 py-4 text-center lg:px-8">
                    <p class="font-display text-lg font-extrabold tracking-tight">&#64;2026 Edu.com</p>
                </footer>
            </div>
        </div>
    </body>
</html>