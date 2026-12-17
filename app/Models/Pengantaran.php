<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengantaran extends Model
{
    use HasFactory;

    protected $table = 'pengantaran';

    protected $fillable = [
        'kurir_id',
        'tanggal_jadwal',
        'status', // MENUNGGU, DIAMBIL, DALAM_PERJALANAN, DITERIMA, GAGAL
        'catatan_gagal',
        'tanggal_jadwal_ulang',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_jadwal' => 'datetime',
            'tanggal_jadwal_ulang' => 'datetime',
        ];
    }

    public function kurir()
    {
        return $this->belongsTo(User::class, 'kurir_id');
    }

    public function detailPengantaran()
    {
        return $this->hasMany(DetailPengantaran::class, 'pengantaran_id')->orderBy('urutan_tujuan');
    }
}
