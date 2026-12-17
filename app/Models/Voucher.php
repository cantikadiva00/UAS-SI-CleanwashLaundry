<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Voucher extends Model
{
    use HasFactory;

    protected $table = 'voucher';

    protected $fillable = [
        'nomor_voucher',
        'nilai',
        'berlaku_sampai',
        'status', // TERSEDIA, TERPAKAI, KEDALUWARSA
    ];

    protected function casts(): array
    {
        return [
            'nilai' => 'decimal:2',
            'berlaku_sampai' => 'date',
        ];
    }

    public function isValid(): bool
    {
        if ($this->status !== 'TERSEDIA') {
            return false;
        }

        if ($this->berlaku_sampai < now()->startOfDay()->toDateString()) {
            return false;
        }

        return true;
    }

    public function transaksi()
    {
        return $this->hasOne(TransaksiLaundry::class, 'voucher_id');
    }
}
