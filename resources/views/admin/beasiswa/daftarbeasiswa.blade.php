<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@400;600;700;800&family=Patrick+Hand&display=swap" rel="stylesheet">

    <style>
        :root {
            --kuning: #FFE600;
            --oranye: #F7941D;
            --lime: #B8FF00;
            --ungu: #8A2BE2;
            --biru: #1E88E5;
            --krem: #FFFDF5;
            --langit: #9ED8FF;
            --pasir: #FFD27A;
            --blush: #FF8A80;
            --merah: #E53935;
            --tinta: #000;
        }

        * {
            box-sizing: border-box;
            margin: 0;
        }

        ::selection {
            background: var(--lime);
            color: #000;
        }

        body {
            font-family: 'Patrick Hand', cursive;
            font-size: 18px;
            line-height: 1.35;
            color: #000;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            -webkit-font-smoothing: antialiased;
            background-color: var(--kuning);
            background-image: radial-gradient(circle, var(--oranye) 0 11px, transparent 11.5px);
            background-size: 96px 96px;
            background-position: 12px 12px;
        }

        h1,
        h2,
        .display {
            font-family: 'Baloo 2', cursive;
        }

        nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
            padding: 14px 32px;
            border-bottom: 3px solid #000;
            background: #fff;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: #000;
            font-family: 'Baloo 2', cursive;
            font-weight: 800;
            font-size: 27px;
            letter-spacing: -.01em;
        }

        .logo svg {
            width: 44px;
            height: 44px;
            transition: transform .15s;
        }

        .logo:hover svg {
            transform: rotate(-6deg);
        }

        .logo b {
            color: var(--ungu);
        }

        .menu {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .menu a {
            color: #000;
            text-decoration: underline;
            text-decoration-thickness: 2px;
            text-underline-offset: 4px;
            border-radius: 6px;
            padding: 2px 8px;
            font-size: 19px;
            transition: background .15s;
        }

        .menu a:hover {
            background: var(--lime);
            text-decoration: none;
        }

        .menu a.aktif {
            background: var(--lime);
            text-decoration: none;
            box-shadow: 2px 2px 0 #000;
            outline: 2px solid #000;
        }

        .menu a:focus-visible,
        .btn:focus-visible,
        button:focus-visible {
            outline: 4px solid rgba(0, 0, 0, .35);
            outline-offset: 2px;
        }

        main {
            flex: 1;
            width: 100%;
            padding: 28px 20px 48px;
        }

        .badge {
            display: inline-block;
            border: 2px solid #000;
            border-radius: 6px;
            padding: 1px 12px;
            font-family: 'Baloo 2', cursive;
            font-weight: 800;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: .05em;
            box-shadow: 2px 2px 0 #000;
        }

        .b-ungu {
            background: var(--ungu);
            color: #fff;
        }

        h1 {
            margin-top: 12px;
            font-size: clamp(30px, 5vw, 40px);
            font-weight: 800;
            line-height: 1.1;
        }

        .sub {
            margin: 8px 0 22px;
            color: rgba(0, 0, 0, .75);
            max-width: 62ch;
        }

        .kartu {
            background: var(--krem);
            border: 3px solid #000;
            border-radius: 28px;
            box-shadow: 7px 7px 0 #000;
        }

        .flash {
            margin-bottom: 20px;
            padding: 10px 16px;
            background: var(--lime);
            border: 3px solid #000;
            border-radius: 14px;
            box-shadow: 4px 4px 0 #000;
        }

        .error-umum {
            margin-bottom: 20px;
            padding: 12px 16px;
            background: #FFE3E0;
            border: 3px solid var(--merah);
            border-radius: 14px;
        }

        .btn,
        button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-family: 'Baloo 2', cursive;
            font-weight: 800;
            font-size: 16px;
            cursor: pointer;
            text-decoration: none;
            color: #fff;
            background: var(--biru);
            border: 3px solid #000;
            border-radius: 12px;
            padding: 8px 22px;
            box-shadow: 4px 4px 0 #000;
            transition: transform .15s, box-shadow .15s;
        }

        .btn:hover,
        button:hover {
            transform: translateY(-2px);
            box-shadow: 5px 6px 0 #000;
        }

        .btn:active,
        button:active {
            transform: translateY(2px);
            box-shadow: 2px 2px 0 #000;
        }

        .btn-ghost {
            background: #fff;
            color: #000;
        }

        .btn-lime {
            background: var(--lime);
            color: #000;
        }

        .btn-bahaya {
            background: #fff;
            color: var(--merah);
        }

        .btn-kecil,
        button.btn-kecil {
            padding: 4px 14px;
            font-size: 14px;
            border-radius: 10px;
            box-shadow: 3px 3px 0 #000;
        }

        footer {
            border-top: 3px solid #000;
            background: var(--krem);
            text-align: center;
            padding: 16px;
            font-size: 15px;
            color: rgba(0, 0, 0, .7);
        }

        footer b {
            font-family: 'Baloo 2', cursive;
            font-weight: 800;
            color: #000;
        }

        .grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .penuh {
            grid-column: 1 / -1;
        }

        .form {
            padding: 28px;
            max-width: 820px;
            margin: 0 auto;
        }

        .kepala {
            margin-bottom: 22px;
            padding-bottom: 16px;
            border-bottom: 3px dashed #000;
        }

        .kepala .sub {
            margin-bottom: 0;
        }

        .f label {
            display: block;
            margin-bottom: 6px;
            font-family: 'Baloo 2', cursive;
            font-weight: 700;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: .04em;
        }

        input,
        textarea {
            width: 100%;
            font-family: 'Patrick Hand', cursive;
            font-size: 19px;
            color: #000;
            background: #fff;
            border: 3px solid #000;
            border-radius: 12px;
            padding: 10px 14px;
        }

        input::placeholder,
        textarea::placeholder {
            color: rgba(0, 0, 0, .4);
        }

        textarea {
            resize: vertical;
        }

        input:focus,
        textarea:focus {
            outline: none;
            box-shadow: 0 0 0 4px var(--lime);
        }

        .f-err input,
        .f-err textarea {
            background: #FFE3E0;
            box-shadow: 3px 3px 0 var(--merah);
        }

        .pesan {
            margin-top: 6px;
            display: inline-block;
            background: var(--blush);
            border: 2px solid #000;
            border-radius: 8px;
            padding: 1px 10px;
            font-size: 15px;
        }

        .bar {
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
            margin-top: 26px;
            padding-top: 20px;
            border-top: 3px dashed #000;
        }

        .b-lime {
            background: var(--lime);
        }

        .modal-latar {
            position: fixed;
            inset: 0;
            z-index: 50;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: rgba(0, 0, 0, .55);
        }

        .modal-kartu {
            width: 100%;
            max-width: 440px;
            background: var(--krem);
            border: 3px solid #000;
            border-radius: 28px;
            box-shadow: 7px 7px 0 #000;
            padding: 24px;
            animation: modal-muncul .18s ease-out;
        }

        .modal-pesan {
            margin-top: 12px;
            font-size: 19px;
            color: rgba(0, 0, 0, .8);
        }

        .modal-aksi {
            display: flex;
            justify-content: flex-end;
            margin-top: 20px;
        }

        @keyframes modal-muncul {
            from {
                opacity: 0;
                transform: translateY(10px) scale(.98);
            }

            to {
                opacity: 1;
                transform: none;
            }
        }

        @media (max-width: 640px) {
            nav {
                padding: 12px 16px;
            }

            main {
                padding: 20px 14px 36px;
            }

            .grid {
                grid-template-columns: 1fr;
            }

            .form {
                padding: 20px;
            }

            .penuh {
                grid-column: auto;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            * {
                transition: none !important;
            }
        }
    </style>



    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Kelola Beasiswa — Edu.com</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=baloo-2:400,600,700,800|patrick-hand:400" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    @php
    $badgeStyles = [
    'open' => 'bg-[#B8FF00] text-black',
    'soon' => 'bg-[#FF9F1C] text-black',
    'full' => 'bg-[#FFC46B] text-black',
    'closed' => 'bg-[#FF8A80] text-black',
    'not_open' => 'bg-[#FFD27A] text-black',
    ];

    $quotaStyles = [
    'open' => 'bg-[#E7FFB8]',
    'soon' => 'bg-[#FFC46B]',
    'full' => 'bg-[#FFC46B]',
    'closed' => 'bg-[#FFFDF5]',
    'not_open' => 'bg-[#FFFDF5]',
    ];
    @endphp


    <div class="flex min-h-screen w-full flex-col">
        <nav>
            <a href="{{ route('admin.dashboard') }}" class="logo">
                <svg viewBox="0 0 48 48" fill="none" aria-hidden="true">
                    <rect x="1.5" y="1.5" width="45" height="45" rx="11" fill="#fff" stroke="#000" stroke-width="3" />
                    <path d="M11 20.5 24 14l13 6.5-13 6.5-13-6.5Z" fill="#B8FF00" stroke="#000" stroke-width="2.5" stroke-linejoin="round" />
                    <path d="M15.5 23.5V30c0 2.5 3.8 4.5 8.5 4.5s8.5-2 8.5-4.5v-6.5" stroke="#000" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M37 21v8" stroke="#000" stroke-width="2.5" stroke-linecap="round" />
                </svg>
                <span>Edu<b>.</b>com</span>
            </a>

            <div class="menu">
                <a href="{{ route('admin.dashboard') }}">Pengajuan masuk</a>
                <a href="{{ route('admin.beasiswa.index') }}" class="aktif" aria-current="page">Daftar beasiswa</a>
                <a href="{{ route('admin.beasiswa.create') }}">Tambah beasiswa</a>
                <form method="POST" action="{{ route('logout') }}" style="display:inline">
                    @csrf
                    <button type="submit" class="btn btn-bahaya btn-kecil">Keluar</button>
                </form>
            </div>
        </nav>

        <div class="neo-dots w-full flex flex-1 flex-col">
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
                                <span class="block font-hand text-[11px] leading-none">Terdaftar</span>
                                <span class="font-display text-xl font-extrabold leading-tight">
                                    {{ $scholarship['taken'] }}/{{ $scholarship['quota'] }}
                                </span>
                            </div>

                            <div class="flex min-w-0 flex-1 flex-wrap items-center gap-2">
                                <div class="space-y-1.5">
                                    <span class="block whitespace-nowrap rounded-md border-2 border-black bg-[#E7FFB8] px-2 py-0.5 font-hand text-xs leading-tight">
                                        {{ $scholarship['period_name'] }}
                                    </span>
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
        </div>

        <footer>
            ©2026 <b>Edu.com</b> — Beasiswa untuk semua.
        </footer>
    </div>

    @if (session('status'))
    <div class="modal-latar" id="modal-status" role="dialog" aria-modal="true" aria-label="Status">
        <div class="modal-kartu">
            <span class="badge b-lime">Berhasil</span>
            <p class="modal-pesan">{{ session('status') }}</p>
            <div class="modal-aksi">
                <button type="button" class="btn btn-lime" data-tutup-modal>Mengerti</button>
            </div>
        </div>
    </div>
    <script>
        (function () {
            var modal = document.getElementById('modal-status');
            if (!modal) return;

            var tombol = modal.querySelector('[data-tutup-modal]');
            var tutup = function () {
                modal.remove();
                document.body.style.overflow = '';
            };

            document.body.style.overflow = 'hidden';
            if (tombol) tombol.focus();

            modal.addEventListener('click', function (e) {
                if (e.target === modal || e.target.closest('[data-tutup-modal]')) tutup();
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') tutup();
            });
        })();
    </script>
    @endif

</body>

</html>