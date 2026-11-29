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
        'Dibuka',
        'Ditutup',
        'JumlahKursi',
        'SudahMasuk',
        'status',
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
            'Dibuka' => 'datetime',
            'Ditutup' => 'datetime',
            'JumlahKursi' => 'integer',
            'SudahMasuk' => 'integer',
            'MinSemester' => 'integer',
            'MinIpk' => 'float',
        ];
    }

    /**
     * Semua pengajuan untuk beasiswa ini.
     */
    public function applications(): HasMany
    {
        return $this->hasMany(Memiliki::class, 'id_beasiswa');
    }

    /**
     * Beasiswa sudah ditutup, baik dari status maupun tanggal.
     */
    public function isClosed(): bool
    {
        return $this->status === 'ditutup'
            || ($this->Ditutup && now()->greaterThan($this->Ditutup));
    }

    /**
     * Beasiswa belum masuk tanggal buka.
     */
    public function hasNotOpened(): bool
    {
        return $this->Dibuka && now()->lessThan($this->Dibuka);
    }

    /**
     * Kuota beasiswa sudah penuh.
     */
    public function isFull(): bool
    {
        return $this->SudahMasuk >= $this->JumlahKursi;
    }

    /**
     * Beasiswa sedang bisa diajukan.
     */
    public function isOpen(): bool
    {
        return ! $this->isClosed() && ! $this->hasNotOpened() && ! $this->isFull();
    }

    /**
     * Sisa kuota yang masih tersedia.
     */
    public function remainingQuota(): int
    {
        return max(0, $this->JumlahKursi - $this->SudahMasuk);
    }
}
