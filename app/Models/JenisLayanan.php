<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JenisLayanan extends Model
{
    use HasFactory;

    protected $table = 'jenis_layanan';

    protected $fillable = [
        'nama',
        'metode_hitung', // BERAT, JUMLAH
        'perlu_setrika',
        'daftar_tahap_proses',
    ];

    protected function casts(): array
    {
        return [
            'perlu_setrika' => 'boolean',
            'daftar_tahap_proses' => 'array',
        ];
    }

    public function tarif()
    {
        return $this->hasMany(TarifLayanan::class, 'jenis_layanan_id');
    }

    public function detailPakaian()
    {
        return $this->hasMany(DetailPakaian::class, 'jenis_layanan_id');
    }
}
