<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Period extends Model
{
    /**
     * Nama tabel yang dipakai model ini.
     *
     * @var string
     */
    protected $table = 'periods';

    /**
     * Tabel periods tidak memakai kolom created_at / updated_at.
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
        'id_beasiswa',
        'Nama',
        'Dibuka',
        'Ditutup',
        'status',
        'JumlahKursi',
        'SudahMasuk',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'Dibuka' => 'datetime',
            'Ditutup' => 'datetime',
            'JumlahKursi' => 'integer',
            'SudahMasuk' => 'integer',
        ];
    }

    /**
     * Beasiswa pemilik periode ini.
     */
    public function beasiswa(): BelongsTo
    {
        return $this->belongsTo(Beasiswa::class, 'id_beasiswa');
    }

    /**
     * Semua pengajuan pada periode ini.
     */
    public function applications(): HasMany
    {
        return $this->hasMany(Memiliki::class, 'id_period');
    }

    /**
     * Kuota pendaftaran periode ini sudah penuh.
     */
    public function isFull(): bool
    {
        return $this->SudahMasuk >= $this->JumlahKursi;
    }

    /**
     * Sisa kuota pendaftaran periode ini.
     */
    public function remainingQuota(): int
    {
        return max(0, $this->JumlahKursi - $this->SudahMasuk);
    }

    /**
     * Periode sedang dibuka berdasarkan status dan tanggalnya.
     */
    public function isOpen(): bool
    {
        return $this->status === 'dibuka'
            && $this->Dibuka
            && $this->Ditutup
            && now()->between($this->Dibuka, $this->Ditutup);
    }

    /**
     * Status periode untuk tampilan: dibuka, belum_dibuka, atau ditutup.
     */
    public function displayStatus(): string
    {
        if ($this->isOpen()) {
            return 'dibuka';
        }

        if ($this->status === 'dibuka' && $this->Dibuka && now()->lessThan($this->Dibuka)) {
            return 'belum_dibuka';
        }

        return 'ditutup';
    }
}
