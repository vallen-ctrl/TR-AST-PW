<x-app-layout>
    @php
        $statusStyles = [
            'menunggu' => 'bg-[#FFD27A] text-black',
            'diterima' => 'bg-[#B8FF00] text-black',
            'ditolak' => 'bg-[#FF8A80] text-black',
        ];
    @endphp

    <div class="mx-auto max-w-4xl">
        <div class="mb-6">
            <span class="neo-badge bg-[#8A2BE2] text-white">Status Pengajuan</span>
            <h1 class="mt-3 font-display text-3xl font-extrabold leading-tight sm:text-4xl">
                Pengajuan Beasiswa
            </h1>
            <p class="mt-1 font-hand text-lg text-black/70">
                Semua beasiswa yang kamu ajukan ada di sini, lengkap dengan statusnya.
            </p>
        </div>

        @if (session('status'))
            <div class="mb-5 rounded-xl border-[3px] border-black bg-[#B8FF00] p-3 shadow-[4px_4px_0_0_#000]" role="status">
                <p class="font-hand text-base">{{ session('status') }}</p>
            </div>
        @endif

        @if (session('error'))
            <div class="mb-5 rounded-xl border-[3px] border-black bg-[#FF8A80] p-3 shadow-[4px_4px_0_0_#000]" role="alert">
                <p class="font-hand text-base">{{ session('error') }}</p>
            </div>
        @endif

        @if ($applications->isEmpty())
            <div class="neo-card p-8 text-center">
                <p class="font-display text-2xl font-extrabold">Belum ada pengajuan</p>
                <p class="mt-2 font-hand text-lg text-black/70">
                    Kamu belum mengajukan beasiswa apa pun. Yuk cari beasiswa yang cocok dulu.
                </p>
                <a href="{{ route('home') }}"
                   class="mt-5 inline-flex items-center justify-center gap-2 rounded-xl border-[3px] border-black bg-[#B8FF00] px-5 py-2.5 font-display text-base font-extrabold shadow-[4px_4px_0_0_#000] transition hover:-translate-y-0.5 focus:outline-none focus-visible:ring-4 focus-visible:ring-black/30">
                    Lihat daftar beasiswa
                    <span aria-hidden="true">&rarr;</span>
                </a>
            </div>
        @else
            <div class="space-y-4">
                @foreach ($applications as $application)
                    <article class="neo-card p-5">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div class="min-w-0">
                                <span class="neo-badge {{ $statusStyles[$application->StatusDiterima] ?? 'bg-white text-black' }}">
                                    {{ $application->StatusDiterima }}
                                </span>
                                <h2 class="mt-2 font-display text-xl font-extrabold leading-tight sm:text-2xl">
                                    {{ $application->beasiswa?->Nama ?? 'Beasiswa' }}
                                </h2>
                                <p class="font-hand text-base text-black/70">
                                    {{ $application->beasiswa?->Penyelenggara ?? '-' }}
                                </p>
                            </div>

                            <div class="rounded-xl border-2 border-black bg-white px-3 py-1.5 text-center">
                                <span class="block font-hand text-[11px] leading-none text-black/60">Diajukan</span>
                                <span class="font-display text-sm font-extrabold">
                                    {{ $application->TanggalDaftar?->locale('id')->translatedFormat('d M Y') ?? '-' }}
                                </span>
                            </div>
                        </div>

                        <dl class="mt-4 grid gap-3 rounded-xl border-2 border-black bg-[#EEF1F8] p-3 sm:grid-cols-2">
                            <div>
                                <dt class="font-display text-xs font-extrabold uppercase tracking-wide">Universitas</dt>
                                <dd class="font-hand text-base">{{ $application->NamaUniversitas }}</dd>
                            </div>
                            <div>
                                <dt class="font-display text-xs font-extrabold uppercase tracking-wide">Alamat</dt>
                                <dd class="font-hand text-base">{{ $application->AlamatUniv }}</dd>
                            </div>
                            <div>
                                <dt class="font-display text-xs font-extrabold uppercase tracking-wide">Semester</dt>
                                <dd class="font-hand text-base">{{ $application->Semester }}</dd>
                            </div>
                            <div>
                                <dt class="font-display text-xs font-extrabold uppercase tracking-wide">IPK</dt>
                                <dd class="font-hand text-base">{{ number_format($application->ipk, 2) }}</dd>
                            </div>
                        </dl>

                        <div class="mt-3 flex flex-wrap items-center gap-2">
                            @if ($application->period)
                                <span class="neo-chip bg-[#E7FFB8]">{{ $application->period->Nama }}</span>
                            @endif
                            <span class="neo-chip bg-white">{{ $application->beasiswa?->Jenjang ?? '-' }}</span>
                            <span class="neo-chip bg-white">{{ $application->beasiswa?->Lokasi ?? '-' }}</span>
                            <a href="{{ route('applications.download', $application) }}"
                               class="neo-chip bg-[#9ED8FF] hover:bg-[#B8FF00]">
                                Unduh berkas: {{ $application->NamaFile }}
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</x-app-layout>
