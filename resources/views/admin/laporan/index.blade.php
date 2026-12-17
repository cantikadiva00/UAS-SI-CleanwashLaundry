@extends('layouts.app')

@section('title', 'Laporan Rekapitulasi - CleanWash')

@section('content')
<div class="space-y-8">

    <!-- Header Section -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
        <div class="space-y-1">
            <h1 class="text-3xl font-black text-slate-800 tracking-tight">Laporan Rekapitulasi Bisnis</h1>
            <p class="text-sm text-slate-500">Monitoring omzet kasir, piutang tempo pelanggan, dan beban kompensasi laundry</p>
        </div>

        <!-- Filter Rentang Tanggal (Spacious) -->
        <form action="{{ route('admin.laporan.index') }}" method="GET" class="flex flex-wrap items-center gap-3 bg-white p-3 rounded-2xl border border-slate-200/80 shadow-xs">
            <div class="flex items-center space-x-2">
                <input type="date" name="start_date" value="{{ $startDate }}" class="py-2.5 px-3.5 text-sm bg-slate-50 border border-slate-200 rounded-xl font-medium">
                <span class="text-sm text-slate-400 font-extrabold">s/d</span>
                <input type="date" name="end_date" value="{{ $endDate }}" class="py-2.5 px-3.5 text-sm bg-slate-50 border border-slate-200 rounded-xl font-medium">
            </div>
            <button type="submit" class="px-5 py-2.5 bg-slate-800 hover:bg-slate-700 text-white font-extrabold rounded-xl text-sm transition shadow-sm">
                Filter Periode
            </button>
        </form>
    </div>

    <!-- Ringkasan Angka Finansial (Spacious Padding & Readable Font) -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
        <div class="bg-white p-8 rounded-3xl border border-slate-200/80 shadow-sm flex items-center space-x-5">
            <div class="w-16 h-16 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-3xl shrink-0 ring-1 ring-emerald-100">
                <i class="fa-solid fa-money-bill-wave"></i>
            </div>
            <div>
                <span class="text-xs font-extrabold uppercase tracking-wider text-slate-400 block">Total Pemasukan Kasir</span>
                <div class="text-2xl sm:text-3xl font-black text-emerald-600 mt-1 leading-tight">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div>
                <span class="text-xs text-slate-400 font-medium">Pembayaran DP & pelunasan kasir</span>
            </div>
        </div>

        <div class="bg-white p-8 rounded-3xl border border-slate-200/80 shadow-sm flex items-center space-x-5">
            <div class="w-16 h-16 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center text-3xl shrink-0 ring-1 ring-purple-100">
                <i class="fa-solid fa-file-invoice-dollar"></i>
            </div>
            <div>
                <span class="text-xs font-extrabold uppercase tracking-wider text-slate-400 block">Saldo Piutang Tempo</span>
                <div class="text-2xl sm:text-3xl font-black text-purple-700 mt-1 leading-tight">Rp {{ number_format($totalPiutang, 0, ',', '.') }}</div>
                <span class="text-xs text-slate-400 font-medium">Tagihan pelanggan dengan hak tempo</span>
            </div>
        </div>

        <div class="bg-white p-8 rounded-3xl border border-slate-200/80 shadow-sm flex items-center space-x-5">
            <div class="w-16 h-16 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center text-3xl shrink-0 ring-1 ring-rose-100">
                <i class="fa-solid fa-hand-holding-dollar"></i>
            </div>
            <div>
                <span class="text-xs font-extrabold uppercase tracking-wider text-slate-400 block">Total Beban Kompensasi</span>
                <div class="text-2xl sm:text-3xl font-black text-rose-600 mt-1 leading-tight">Rp {{ number_format($totalKompensasi, 0, ',', '.') }}</div>
                <span class="text-xs text-slate-400 font-medium">Ganti rugi pakaian rusak / hilang disetujui</span>
            </div>
        </div>
    </div>

    <!-- Tabel Detail Transaksi Periode (Roomy Padding & Readable Font) -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="p-8 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="font-black text-slate-800 text-lg">Rincian Transaksi Laundry Periode Ini</h3>
                <p class="text-xs text-slate-400 mt-0.5">Total {{ $transaksi->count() }} transaksi tercatat</p>
            </div>
            <button onclick="window.print()" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-black rounded-xl transition flex items-center space-x-2">
                <i class="fa-solid fa-print"></i>
                <span>Cetak Rekap</span>
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-slate-50/80 text-slate-500 uppercase font-extrabold tracking-wider border-b border-slate-200/80 text-xs">
                        <th class="p-5">Nota & Tanggal</th>
                        <th class="p-5">Pelanggan</th>
                        <th class="p-5">Petugas FO</th>
                        <th class="p-5 text-right">Nilai Bruto</th>
                        <th class="p-5 text-right">Diskon</th>
                        <th class="p-5 text-right">Total Netto</th>
                        <th class="p-5 text-right">Sisa Tagihan</th>
                        <th class="p-5 text-center">Status Bayar</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse($transaksi as $t)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="p-5">
                                <a href="{{ route('fo.transaksi.show', $t->id) }}" class="font-mono font-black text-base text-sky-600 hover:underline">
                                    {{ $t->nomor_nota }}
                                </a>
                                <div class="text-xs text-slate-400 mt-0.5">{{ \Carbon\Carbon::parse($t->tanggal_terima)->format('d/m/Y') }}</div>
                            </td>
                            <td class="p-5">
                                <div class="font-black text-slate-800 text-base">{{ $t->pelanggan->nama }}</div>
                                <div class="text-xs text-slate-400 font-medium">{{ $t->pelanggan->no_telp }}</div>
                            </td>
                            <td class="p-5 text-slate-600 font-semibold">{{ $t->petugas ? $t->petugas->name : '-' }}</td>
                            <td class="p-5 text-right font-black text-slate-700">Rp {{ number_format($t->total_harga_saat_transaksi, 0, ',', '.') }}</td>
                            <td class="p-5 text-right text-emerald-600 font-extrabold">
                                {{ $t->diskon_voucher > 0 ? '- Rp ' . number_format($t->diskon_voucher, 0, ',', '.') : '-' }}
                            </td>
                            <td class="p-5 text-right font-black text-slate-900 text-base">Rp {{ number_format($t->total, 0, ',', '.') }}</td>
                            <td class="p-5 text-right font-black {{ $t->sisa_bayar > 0 ? 'text-rose-600' : 'text-emerald-600' }}">
                                Rp {{ number_format($t->sisa_bayar, 0, ',', '.') }}
                            </td>
                            <td class="p-5 text-center whitespace-nowrap">
                                <span class="px-3 py-1.5 rounded-full text-xs font-black
                                    @if($t->status_pembayaran === 'LUNAS') bg-emerald-100 text-emerald-800
                                    @elseif($t->status_pembayaran === 'PIUTANG') bg-purple-100 text-purple-800
                                    @else bg-rose-100 text-rose-800 @endif">
                                    {{ $t->status_pembayaran }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="p-12 text-center text-sm text-slate-400">Tidak ada transaksi dalam rentang tanggal yang dipilih.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
