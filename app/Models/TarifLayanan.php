<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TarifLayanan extends Model
{
    use HasFactory;

    protected $table = 'tarif_layanan';

    protected $fillable = [
        'jenis_layanan_id',
        'tingkat_kecepatan', // REGULER, EXPRESS, KILAT
        'harga_per_satuan',
        'berlaku_mulai',
        'berlaku_sampai',
    ];

    protected function casts(): array
    {
        return [
            'harga_per_satuan' => 'decimal:2',
            'berlaku_mulai' => 'date',
            'berlaku_sampai' => 'date',
        ];
    }

    public function jenisLayanan()
    {
        return $this->belongsTo(JenisLayanan::class, 'jenis_layanan_id');
    }
}
