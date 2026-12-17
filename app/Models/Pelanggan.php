<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    use HasFactory;

    protected $table = 'pelanggan';

    protected $fillable = [
        'nama',
        'no_telp',
        'alamat',
        'boleh_bayar_tempo',
    ];

    protected function casts(): array
    {
        return [
            'boleh_bayar_tempo' => 'boolean',
        ];
    }

    public function transaksi()
    {
        return $this->hasMany(TransaksiLaundry::class, 'pelanggan_id');
    }
}
