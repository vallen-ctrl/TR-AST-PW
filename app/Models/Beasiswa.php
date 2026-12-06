<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Beasiswa extends Model
{
    /**
     * Nama tabel yang dipakai model ini.
     *
     * @var string
     */
    protected $table = 'beasiswa';

    /**
     * Tabel beasiswa tidak memakai kolom created_at / updated_at.
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * Kolom yang boleh diisi secara massal.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'Nama',
        'Penyelenggara',
        'Deskripsi',
        'SyaratUtama',
        'Jenjang',
        'Lokasi',
        'MinSemester',
        'MinIpk',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'MinSemester' => 'integer',
            'MinIpk' => 'float',
        ];
    }

    /**
     * Periode yang dihitung sebagai periode aktif saat ini.
     */
    private ?Period $resolvedCurrentPeriod = null;

    private bool $currentPeriodResolved = false;

    /**
     * Semua pengajuan untuk beasiswa ini.
     */
    public function applications(): HasMany
    {
        return $this->hasMany(Memiliki::class, 'id_beasiswa');
    }

    /**
     * Semua periode milik beasiswa ini.
     */
    public function periods(): HasMany
    {
        return $this->hasMany(Period::class, 'id_beasiswa');
    }

    /**
     * Periode yang sedang dibuka, atau periode terdekat berikutnya.
     */
    public function currentPeriod(): ?Period
    {
        if ($this->currentPeriodResolved) {
            return $this->resolvedCurrentPeriod;
        }

        $periods = $this->relationLoaded('periods')
            ? $this->getRelation('periods')
            : $this->periods()->get();

        $now = now();

        $current = $periods
            ->filter(fn (Period $period) => $period->status === 'dibuka'
                && $period->Dibuka
                && $period->Ditutup
                && $now->between($period->Dibuka, $period->Ditutup))
            ->sortBy('Dibuka')
            ->first();

        if (! $current) {
            $current = $periods
                ->filter(fn (Period $period) => $period->status === 'dibuka'
                    && $period->Dibuka
                    && $period->Dibuka->greaterThan($now))
                ->sortBy('Dibuka')
                ->first();
        }

        $this->resolvedCurrentPeriod = $current ?? $periods->sortByDesc('Ditutup')->first();
        $this->currentPeriodResolved = true;

        return $this->resolvedCurrentPeriod;
    }

    /**
     * Tanggal buka periode aktif (kompatibilitas tampilan lama).
     */
    public function getDibukaAttribute(): mixed
    {
        return $this->currentPeriod()?->Dibuka;
    }

    /**
     * Tanggal tutup periode aktif (kompatibilitas tampilan lama).
     */
    public function getDitutupAttribute(): mixed
    {
        return $this->currentPeriod()?->Ditutup;
    }

    /**
     * Status periode aktif (kompatibilitas tampilan lama).
     */
    public function getStatusAttribute(): string
    {
        return $this->currentPeriod()?->status ?? 'ditutup';
    }

    /**
     * Beasiswa sudah ditutup: tidak ada periode yang dibuka atau akan dibuka.
     */
    public function isClosed(): bool
    {
        $current = $this->currentPeriod();

        return $current === null || (! $current->isOpen() && ! $this->hasNotOpened());
    }

    /**
     * Belum ada periode yang dibuka, tetapi ada periode mendatang.
     */
    public function hasNotOpened(): bool
    {
        $current = $this->currentPeriod();

        return $current !== null
            && $current->status === 'dibuka'
            && $current->Dibuka
            && now()->lessThan($current->Dibuka);
    }

    /**
     * Kuota pendaftaran periode terdekat sudah penuh.
     */
    public function isFull(): bool
    {
        return $this->currentPeriod()?->isFull() ?? true;
    }

    /**
     * Beasiswa sedang bisa diajukan.
     */
    public function isOpen(): bool
    {
        $current = $this->currentPeriod();

        return $current !== null && $current->isOpen() && ! $current->isFull();
    }

    /**
     * Sisa kuota pendaftaran periode terdekat.
     */
    public function remainingQuota(): int
    {
        return $this->currentPeriod()?->remainingQuota() ?? 0;
    }
}
