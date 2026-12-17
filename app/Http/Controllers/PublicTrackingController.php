<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\TransaksiLaundry;
use Illuminate\Http\Request;

class PublicTrackingController extends Controller
{
    public function index(Request $request)
    {
        $hasil = null;
        $search = $request->query('q');

        if ($request->filled('q')) {
            $queryStr = trim($request->q);
            $hasil = TransaksiLaundry::with([
                'pelanggan',
                'detailPakaian.jenisLayanan',
                'riwayatStatus.petugas',
                'pembayaran',
                'detailPengantaran.pengantaran.kurir'
            ])
            ->where('nomor_nota', $queryStr)
            ->orWhereHas('pelanggan', function ($q) use ($queryStr) {
                $q->where('no_telp', $queryStr);
            })
            ->latest()
            ->first();
        }

        return view('tracking.index', compact('hasil', 'search'));
    }
}
