@php
    $defaultPeriod = [
        'id' => null,
        'Nama' => '',
        'Dibuka' => '',
        'Ditutup' => '',
        'status' => 'dibuka',
        'JumlahKursi' => '',
        'SudahMasuk' => 0,
    ];

    $periodItems = old('periods');

    if ($periodItems !== null && isset($beasiswa)) {
        $tersimpan = $beasiswa->periods->keyBy('id');

        foreach ($periodItems as $index => $item) {
            if (! empty($item['id']) && $tersimpan->has($item['id'])) {
                $periodItems[$index]['SudahMasuk'] = $tersimpan[$item['id']]->SudahMasuk;
            }
        }
    }

    if ($periodItems === null) {
        $periodItems = isset($beasiswa)
            ? $beasiswa->periods
                ->sortBy('Dibuka')
                ->map(fn ($period) => [
                    'id' => $period->id,
                    'Nama' => $period->Nama,
                    'Dibuka' => $period->Dibuka?->format('Y-m-d'),
                    'Ditutup' => $period->Ditutup?->format('Y-m-d'),
                    'status' => $period->status,
                    'JumlahKursi' => $period->JumlahKursi,
                    'SudahMasuk' => $period->SudahMasuk,
                ])
                ->all()
            : [];
    }

    if (empty($periodItems)) {
        $periodItems = [$defaultPeriod];
    }

    $periodItems = array_values($periodItems);
@endphp

<div class="f penuh" id="periode-section">
    <div class="periode-kepala">
        <div>
            <label>Periode beasiswa</label>
            <p class="periode-hint">
                Minimal 1 periode. Nama periode, tanggal dibuka, dan tanggal ditutup wajib diisi.
            </p>
        </div>
        <button type="button" id="tambah-periode" class="btn btn-lime btn-kecil">
            + Tambah periode
        </button>
    </div>

    @error('periods')
        <div class="pesan">{{ $message }}</div>
    @enderror

    <div id="periode-list">
        @foreach ($periodItems as $i => $period)
            @php($terdaftar = (int) ($period['SudahMasuk'] ?? 0))
            <div class="periode-item" data-index="{{ $i }}">
                <div class="periode-judul">
                    <span>Periode <span class="periode-nomor">{{ $i + 1 }}</span></span>
                    <button type="button"
                            class="btn btn-bahaya btn-kecil periode-hapus"
                            data-terdaftar="{{ $terdaftar }}"
                            @disabled($terdaftar > 0)
                            title="{{ $terdaftar > 0 ? 'Tidak bisa dihapus karena sudah ada '.$terdaftar.' pendaftar pada periode ini.' : 'Hapus periode ini' }}">
                        Hapus
                    </button>
                </div>

                @if ($terdaftar > 0)
                    <p class="pesan periode-kunci">
                        Periode ini sudah memiliki {{ $terdaftar }} pendaftar, jadi tidak bisa dihapus.
                    </p>
                @endif

                <input type="hidden" name="periods[{{ $i }}][id]" value="{{ $period['id'] ?? '' }}">

                <div class="grid">
                    <div class="f penuh @error("periods.$i.Nama") f-err @enderror">
                        <label for="periods-{{ $i }}-Nama">Nama periode</label>
                        <input id="periods-{{ $i }}-Nama"
                               type="text"
                               name="periods[{{ $i }}][Nama]"
                               value="{{ $period['Nama'] ?? '' }}"
                               maxlength="255"
                               required
                               placeholder="Contoh: Periode September 2026">
                        @error("periods.$i.Nama") <div class="pesan">{{ $message }}</div> @enderror
                    </div>

                    <div class="f @error("periods.$i.Dibuka") f-err @enderror">
                        <label for="periods-{{ $i }}-Dibuka">Dibuka</label>
                        <input id="periods-{{ $i }}-Dibuka"
                               type="date"
                               name="periods[{{ $i }}][Dibuka]"
                               value="{{ $period['Dibuka'] ?? '' }}"
                               required>
                        @error("periods.$i.Dibuka") <div class="pesan">{{ $message }}</div> @enderror
                    </div>

                    <div class="f @error("periods.$i.Ditutup") f-err @enderror">
                        <label for="periods-{{ $i }}-Ditutup">Ditutup</label>
                        <input id="periods-{{ $i }}-Ditutup"
                               type="date"
                               name="periods[{{ $i }}][Ditutup]"
                               value="{{ $period['Ditutup'] ?? '' }}"
                               required>
                        @error("periods.$i.Ditutup") <div class="pesan">{{ $message }}</div> @enderror
                    </div>

                    <div class="f penuh @error("periods.$i.JumlahKursi") f-err @enderror">
                        <label for="periods-{{ $i }}-JumlahKursi">Kuota pendaftaran</label>
                        <input id="periods-{{ $i }}-JumlahKursi"
                               type="number"
                               name="periods[{{ $i }}][JumlahKursi]"
                               value="{{ $period['JumlahKursi'] ?? '' }}"
                               min="{{ max(1, (int) ($period['SudahMasuk'] ?? 0)) }}"
                               max="100000"
                               required
                               placeholder="30">
                        <p class="periode-hint">
                            Sudah terdaftar: <strong>{{ (int) ($period['SudahMasuk'] ?? 0) }}</strong> orang.
                        </p>
                        @error("periods.$i.JumlahKursi") <div class="pesan">{{ $message }}</div> @enderror
                    </div>

                    <div class="f penuh @error("periods.$i.status") f-err @enderror">
                        <input type="hidden" name="periods[{{ $i }}][status]" value="ditutup">
                        <label for="periods-{{ $i }}-status" class="periode-status">
                            <input id="periods-{{ $i }}-status"
                                   type="checkbox"
                                   name="periods[{{ $i }}][status]"
                                   value="dibuka"
                                   @checked(($period['status'] ?? 'dibuka') === 'dibuka')>
                            <span>Periode ini dibuka</span>
                        </label>
                        <p class="periode-hint">
                            Centang jika periode sedang dibuka. Jika tidak dicentang, statusnya ditutup.
                        </p>
                        @error("periods.$i.status") <div class="pesan">{{ $message }}</div> @enderror
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

<template id="periode-template">
    <div class="periode-item" data-index="__INDEX__">
        <div class="periode-judul">
            <span>Periode <span class="periode-nomor"></span></span>
            <button type="button" class="btn btn-bahaya btn-kecil periode-hapus" data-terdaftar="0">Hapus</button>
        </div>

        <input type="hidden" name="periods[__INDEX__][id]" value="">

        <div class="grid">
            <div class="f penuh">
                <label for="periods-__INDEX__-Nama">Nama periode</label>
                <input id="periods-__INDEX__-Nama"
                       type="text"
                       name="periods[__INDEX__][Nama]"
                       value=""
                       maxlength="255"
                       required
                       placeholder="Contoh: Periode September 2026">
            </div>

            <div class="f">
                <label for="periods-__INDEX__-Dibuka">Dibuka</label>
                <input id="periods-__INDEX__-Dibuka"
                       type="date"
                       name="periods[__INDEX__][Dibuka]"
                       value=""
                       required>
            </div>

            <div class="f">
                <label for="periods-__INDEX__-Ditutup">Ditutup</label>
                <input id="periods-__INDEX__-Ditutup"
                       type="date"
                       name="periods[__INDEX__][Ditutup]"
                       value=""
                       required>
            </div>

            <div class="f penuh">
                <label for="periods-__INDEX__-JumlahKursi">Kuota pendaftaran</label>
                <input id="periods-__INDEX__-JumlahKursi"
                       type="number"
                       name="periods[__INDEX__][JumlahKursi]"
                       value=""
                       min="1"
                       max="100000"
                       required
                       placeholder="30">
                <p class="periode-hint">
                    Sudah terdaftar: <strong>0</strong> orang.
                </p>
            </div>

            <div class="f penuh">
                <input type="hidden" name="periods[__INDEX__][status]" value="ditutup">
                <label for="periods-__INDEX__-status" class="periode-status">
                    <input id="periods-__INDEX__-status"
                           type="checkbox"
                           name="periods[__INDEX__][status]"
                           value="dibuka"
                           checked>
                    <span>Periode ini dibuka</span>
                </label>
                <p class="periode-hint">
                    Centang jika periode sedang dibuka. Jika tidak dicentang, statusnya ditutup.
                </p>
            </div>
        </div>
    </div>
</template>

<style>
    .periode-kepala {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 12px;
    }

    .periode-hint {
        margin: 4px 0 0;
        font-size: 15px;
        color: rgba(0, 0, 0, .65);
    }

    .periode-item {
        margin-bottom: 14px;
        padding: 14px;
        background: #fff;
        border: 3px dashed #000;
        border-radius: 16px;
    }

    .periode-judul {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 10px;
        font-family: 'Baloo 2', cursive;
        font-weight: 800;
        font-size: 17px;
    }

    .periode-item .grid {
        gap: 12px;
    }

    .periode-item .pesan {
        margin-top: 6px;
    }

    .periode-kunci {
        margin: 0 0 10px;
    }

    .periode-hapus:disabled {
        opacity: .45;
        cursor: not-allowed;
    }

    .periode-item .periode-status {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 0;
        font-family: 'Patrick Hand', cursive;
        font-size: 18px;
        font-weight: 400;
        letter-spacing: 0;
        text-transform: none;
        cursor: pointer;
    }

    .periode-status input[type="checkbox"] {
        appearance: none;
        -webkit-appearance: none;
        display: grid;
        place-content: center;
        flex: 0 0 auto;
        width: 26px;
        height: 26px;
        margin: 0;
        padding: 0;
        background: #fff;
        border: 3px solid #000;
        border-radius: 7px;
        box-shadow: 2px 2px 0 #000;
        cursor: pointer;
    }

    .periode-status input[type="checkbox"]::before {
        content: "";
        width: 13px;
        height: 13px;
        background: #000;
        clip-path: polygon(14% 44%, 0 65%, 40% 100%, 100% 16%, 82% 0, 40% 68%);
        transform: scale(0);
        transition: transform .12s ease-in-out;
    }

    .periode-status input[type="checkbox"]:checked {
        background: #B8FF00;
    }

    .periode-status input[type="checkbox"]:checked::before {
        transform: scale(1);
    }

    .periode-status input[type="checkbox"]:focus-visible {
        outline: 4px solid rgba(0, 0, 0, .35);
        outline-offset: 2px;
        box-shadow: 2px 2px 0 #000;
    }
</style>

<script>
    (function () {
        const list = document.getElementById('periode-list');
        const addButton = document.getElementById('tambah-periode');
        const template = document.getElementById('periode-template');

        if (!list || !addButton || !template) {
            return;
        }

        let nextIndex = {{ count($periodItems) }};

        function refresh() {
            const items = list.querySelectorAll('.periode-item');

            items.forEach(function (item, index) {
                item.querySelector('.periode-nomor').textContent = index + 1;

                const removeButton = item.querySelector('.periode-hapus');
                removeButton.disabled = items.length === 1 || Number(removeButton.dataset.terdaftar) > 0;
            });
        }

        addButton.addEventListener('click', function () {
            const markup = template.innerHTML.replaceAll('__INDEX__', String(nextIndex));
            nextIndex += 1;

            list.insertAdjacentHTML('beforeend', markup);
            refresh();
        });

        list.addEventListener('click', function (event) {
            const removeButton = event.target.closest('.periode-hapus');

            if (!removeButton || removeButton.disabled || list.querySelectorAll('.periode-item').length === 1) {
                return;
            }

            removeButton.closest('.periode-item').remove();
            refresh();
        });

        refresh();
    })();
</script>
