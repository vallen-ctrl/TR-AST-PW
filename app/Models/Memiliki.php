<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Memiliki extends Model
{
    /**
     * Nama tabel pengajuan beasiswa.
     *
     * @var string
     */
    protected $table = 'memiliki';

    /**
     * Tabel memiliki tidak memakai kolom created_at / updated_at.
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'id_user',
        'id_beasiswa',
        'id_period',
        'NamaUniversitas',
        'Semester',
        'AlamatUniv',
        'UploadFilePath',
        'NamaFile',
        'TanggalDaftar',
        'StatusDiterima',
        'ipk',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'Semester' => 'integer',
            'TanggalDaftar' => 'datetime',
            'ipk' => 'float',
        ];
    }

    /**
     * Pemilik pengajuan.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    /**
     * Beasiswa yang diajukan.
     */
    public function beasiswa(): BelongsTo
    {
        return $this->belongsTo(Beasiswa::class, 'id_beasiswa');
    }

    /**
     * Periode beasiswa yang diajukan.
     */
    public function period(): BelongsTo
    {
        return $this->belongsTo(Period::class, 'id_period');
    }
}
