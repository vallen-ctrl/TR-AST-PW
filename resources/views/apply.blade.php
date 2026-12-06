<x-app-layout>
    @php
        $periodeAktif = $period ?? $scholarship->currentPeriod();
        $periodStatusLabels = [
            'dibuka' => 'Dibuka',
            'belum_dibuka' => 'Belum Dibuka',
            'ditutup' => 'Ditutup',
        ];
        $periodStatusStyles = [
            'dibuka' => 'bg-[#B8FF00]',
            'belum_dibuka' => 'bg-[#FFD27A]',
            'ditutup' => 'bg-[#FF8A80]',
        ];
    @endphp

    <div class="mx-auto max-w-3xl">
        <a href="{{ route('home') }}"
           class="mb-5 inline-flex items-center gap-2 rounded-xl border-[3px] border-black bg-white px-4 py-1.5 font-hand text-base shadow-[3px_3px_0_0_#000] transition hover:-translate-y-0.5 hover:bg-[#B8FF00] focus:outline-none focus-visible:ring-4 focus-visible:ring-black/30">
            <span aria-hidden="true">&larr;</span>
            Kembali ke daftar beasiswa
        </a>

        {{-- Ringkasan beasiswa --}}
        <section class="neo-card p-5 sm:p-6">
            <span class="neo-badge bg-[#B8FF00] text-black">Pengajuan</span>

            <h1 class="mt-3 font-display text-2xl font-extrabold leading-tight sm:text-3xl">
                {{ $scholarship->Nama }}
            </h1>
            <p class="mt-1 font-hand text-lg text-black/70">
                {{ $scholarship->Penyelenggara ?: '-' }}
            </p>

            <div class="mt-4 rounded-xl border-2 border-black bg-[#EEF1F8] p-3">
                <p class="font-display text-xs font-extrabold uppercase tracking-wide">Syarat utama:</p>
                <p class="mt-0.5 font-hand text-base leading-snug">{{ $scholarship->SyaratUtama }}</p>
            </div>

            <div class="mt-4 flex flex-wrap items-center gap-2">
                <div class="rounded-xl border-2 border-black bg-[#E7FFB8] px-3 py-1.5 text-center">
                    <span class="block font-hand text-xs leading-none">Terdaftar</span>
                    <span class="font-display text-xl font-extrabold leading-tight">
                        {{ $periodeAktif?->SudahMasuk ?? 0 }}/{{ $periodeAktif?->JumlahKursi ?? 0 }}
                    </span>
                </div>
                @if ($periodeAktif)
                    <span class="rounded-md border-2 border-black bg-[#E7FFB8] px-2 py-1 font-hand text-sm">
                        {{ $periodeAktif->Nama }}
                    </span>
                @endif
                <span class="rounded-md border-2 border-black bg-[#9ED8FF] px-2 py-1 font-hand text-sm">
                    Dibuka: {{ $periodeAktif?->Dibuka?->locale('id')->translatedFormat('d F Y') ?? '-' }}
                </span>
                <span class="rounded-md border-2 border-black bg-[#FFD27A] px-2 py-1 font-hand text-sm">
                    Ditutup: {{ $periodeAktif?->Ditutup?->locale('id')->translatedFormat('d F Y') ?? '-' }}
                </span>
                <span class="neo-chip bg-white">{{ $scholarship->Jenjang }}</span>
                <span class="neo-chip bg-white">{{ $scholarship->Lokasi }}</span>
            </div>

            @if ($scholarship->periods->count() > 1)
                <details class="mt-4 rounded-xl border-2 border-black bg-white">
                    <summary class="cursor-pointer px-3 py-2 font-display text-sm font-extrabold">
                        Lihat semua periode ({{ $scholarship->periods->count() }})
                    </summary>

                    <div class="space-y-2 border-t-2 border-black p-3">
                        @foreach ($scholarship->periods->sortBy('Dibuka') as $item)
                            <div class="rounded-xl border-2 border-black p-2.5 {{ $item->id === $periodeAktif?->id ? 'bg-[#E7FFB8]' : 'bg-[#FFFDF5]' }}">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <p class="font-display text-sm font-extrabold">{{ $item->Nama }}</p>
                                    <span class="rounded-md border-2 border-black bg-white px-2 py-0.5 font-hand text-xs leading-tight">
                                        {{ $item->SudahMasuk }}/{{ $item->JumlahKursi }} terdaftar
                                    </span>
                                </div>
                                <p class="mt-1 font-hand text-xs leading-snug">
                                    {{ $item->Dibuka?->locale('id')->translatedFormat('d F Y') ?? '-' }}
                                    &mdash;
                                    {{ $item->Ditutup?->locale('id')->translatedFormat('d F Y') ?? '-' }}
                                </p>
                                <div class="mt-1 flex flex-wrap items-center gap-1.5">
                                    <span class="rounded-md border-2 border-black px-1.5 py-0.5 font-hand text-[11px] leading-tight {{ $periodStatusStyles[$item->displayStatus()] ?? 'bg-[#FF8A80]' }}">
                                        {{ $periodStatusLabels[$item->displayStatus()] ?? 'Ditutup' }}
                                    </span>
                                    @if ($item->id === $periodeAktif?->id)
                                        <span class="rounded-md border-2 border-black bg-[#9ED8FF] px-1.5 py-0.5 font-hand text-[11px] leading-tight">
                                            Periode terdekat
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </details>
            @endif
        </section>

        {{-- Formulir pengajuan --}}
        <form method="POST"
              action="{{ route('applications.store', $scholarship) }}"
              enctype="multipart/form-data"
              class="neo-card mt-6 p-5 sm:p-6">
            @csrf

            <h2 class="font-display text-2xl font-extrabold">Formulir pengajuan</h2>
            <p class="mt-1 font-hand text-base text-black/70">
                Isi data berikut dengan benar. Berkas akan disimpan bersama pengajuanmu.
            </p>

            @if ($errors->any())
                <div class="mt-4 rounded-xl border-2 border-black bg-[#FF8A80] p-3" role="alert">
                    <p class="font-display text-sm font-extrabold">Pengajuan belum bisa dikirim:</p>
                    <ul class="mt-1 list-disc space-y-0.5 pl-5 font-hand text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="mt-5">
                <label for="name" class="neo-label">Nama pelamar</label>
                <input id="name"
                       type="text"
                       value="{{ auth()->user()->name }}"
                       readonly
                       class="neo-input cursor-not-allowed bg-black/5">
            </div>

            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label for="NamaUniversitas" class="neo-label">Nama universitas</label>
                    <input id="NamaUniversitas"
                           name="NamaUniversitas"
                           type="text"
                           value="{{ old('NamaUniversitas') }}"
                           placeholder="Contoh: Universitas Indonesia"
                           required
                           class="neo-input">
                </div>

                <div class="sm:col-span-2">
                    <label for="AlamatUniv" class="neo-label">Alamat universitas</label>
                    <textarea id="AlamatUniv"
                              name="AlamatUniv"
                              rows="2"
                              placeholder="Kota, provinsi, atau alamat lengkap kampus"
                              required
                              class="neo-input resize-y">{{ old('AlamatUniv') }}</textarea>
                </div>

                <div>
                    <label for="Semester" class="neo-label">Semester saat ini</label>
                    <input id="Semester"
                           name="Semester"
                           type="number"
                           min="{{ $scholarship->MinSemester }}"
                           max="14"
                           value="{{ old('Semester') }}"
                           required
                           class="neo-input">
                    <p class="mt-1 font-hand text-sm text-black/60">
                        Minimal semester {{ $scholarship->MinSemester }}.
                    </p>
                </div>

                <div>
                    <label for="ipk" class="neo-label">IPK</label>
                    <input id="ipk"
                           name="ipk"
                           type="number"
                           step="0.01"
                           min="{{ $scholarship->MinIpk }}"
                           max="4"
                           value="{{ old('ipk') }}"
                           required
                           class="neo-input">
                    <p class="mt-1 font-hand text-sm text-black/60">
                        Minimal IPK {{ number_format($scholarship->MinIpk, 2) }}.
                    </p>
                </div>
            </div>

            <div class="mt-4">
                <label for="document" class="neo-label">Berkas persyaratan (PDF, maks. 2 MB)</label>
                <input id="document"
                       name="document"
                       type="file"
                       accept="application/pdf"
                       required
                       class="w-full rounded-xl border-[3px] border-black bg-white px-3 py-2 font-hand text-base file:mr-3 file:rounded-lg file:border-2 file:border-black file:bg-[#9ED8FF] file:px-3 file:py-1 focus:outline-none focus-visible:ring-4 focus-visible:ring-[#B8FF00]">
                <p class="mt-1 font-hand text-sm text-black/60">
                    Gabungkan transkrip nilai resmi dan dokumen pendukung dalam satu file PDF.
                </p>
            </div>

            <div class="mt-6 flex flex-wrap gap-3">
                <button type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-xl border-[3px] border-black bg-[#1E88E5] px-6 py-2.5 font-display text-base font-extrabold text-white shadow-[4px_4px_0_0_#000] transition hover:-translate-y-0.5 hover:shadow-[5px_6px_0_0_#000] active:translate-y-0.5 active:shadow-[2px_2px_0_0_#000] focus:outline-none focus-visible:ring-4 focus-visible:ring-black/30">
                    Kirim pengajuan
                    <span aria-hidden="true">&rarr;</span>
                </button>
                <a href="{{ route('home') }}"
                   class="inline-flex items-center justify-center rounded-xl border-[3px] border-black bg-white px-6 py-2.5 font-display text-base font-extrabold shadow-[4px_4px_0_0_#000] transition hover:-translate-y-0.5 hover:bg-[#B8FF00] focus:outline-none focus-visible:ring-4 focus-visible:ring-black/30">
                    Batal
                </a>
            </div>
        </form>
    </div>
</x-app-layout>
