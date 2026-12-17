@extends('layouts.app')

@section('title', 'Daftar Transaksi - Front Office')

@section('content')
<div class="space-y-8">

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-6">
        <div class="space-y-1">
            <h1 class="text-3xl font-black text-slate-800 tracking-tight">Kasir Front Office</h1>
            <p class="text-sm text-slate-500">Pencatatan nota masuk, penerimaan pakaian, timbang ulang, dan serah terima kasir</p>
        </div>
        <a href="{{ route('fo.transaksi.create') }}" class="px-6 py-3.5 bg-gradient-to-r from-sky-600 to-indigo-600 hover:from-sky-700 hover:to-indigo-700 text-white font-extrabold rounded-2xl shadow-lg hover:shadow-xl text-sm flex items-center justify-center transition space-x-2 shrink-0">
            <i class="fa-solid fa-plus-circle text-base"></i>
            <span>Buat Transaksi Baru (UC-01)</span>
        </a>
    </div>

    <!-- Filter & Search Bar (Roomy Padding) -->
    <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm">
        <form action="{{ route('fo.transaksi.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-4 gap-4">
            <div class="sm:col-span-2 relative">
                <span class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 text-sm">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </span>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nomor nota, nama pelanggan, atau no telp..."
                    class="w-full pl-11 pr-4 py-3 text-sm bg-slate-50 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-sky-500 focus:bg-white focus:outline-none transition">
            </div>

            <div>
                <select name="status" class="w-full py-3 px-4 text-sm bg-slate-50 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-sky-500 focus:bg-white focus:outline-none transition font-medium">
                    <option value="">Semua Status Cucian</option>
                    <option value="DITERIMA" {{ request('status') === 'DITERIMA' ? 'selected' : '' }}>DITERIMA</option>
                    <option value="DICUCI" {{ request('status') === 'DICUCI' ? 'selected' : '' }}>DICUCI</option>
                    <option value="DIKERINGKAN" {{ request('status') === 'DIKERINGKAN' ? 'selected' : '' }}>DIKERINGKAN</option>
                    <option value="DISETRIKA" {{ request('status') === 'DISETRIKA' ? 'selected' : '' }}>DISETRIKA</option>
                    <option value="SELESAI" {{ request('status') === 'SELESAI' ? 'selected' : '' }}>SELESAI</option>
                </select>
            </div>

            <div class="flex space-x-3">
                <select name="status_pembayaran" class="flex-1 py-3 px-4 text-sm bg-slate-50 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-sky-500 focus:bg-white focus:outline-none transition font-medium">
                    <option value="">Status Bayar</option>
                    <option value="LUNAS" {{ request('status_pembayaran') === 'LUNAS' ? 'selected' : '' }}>LUNAS</option>
                    <option value="BELUM_LUNAS" {{ request('status_pembayaran') === 'BELUM_LUNAS' ? 'selected' : '' }}>BELUM LUNAS</option>
                    <option value="PIUTANG" {{ request('status_pembayaran') === 'PIUTANG' ? 'selected' : '' }}>PIUTANG TEMPO</option>
                </select>
                <button type="submit" class="px-6 py-3 bg-slate-800 hover:bg-slate-700 text-white font-extrabold rounded-2xl text-sm transition shadow-sm">
                    Filter
                </button>
            </div>
        </form>
    </div>

    <!-- Tabel Transaksi (Spacious Table Padding & Readable Font) -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-slate-50/80 text-slate-500 uppercase font-extrabold tracking-wider border-b border-slate-200/80 text-xs">
                        <th class="p-5">Nomor Nota</th>
                        <th class="p-5">Pelanggan</th>
                        <th class="p-5">Tanggal Masuk</th>
                        <th class="p-5">Item Pakaian</th>
                        <th class="p-5">Status Cucian</th>
                        <th class="p-5">Total & Pembayaran</th>
                        <th class="p-5 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse($transaksi as $t)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="p-5">
                                <a href="{{ route('fo.transaksi.show', $t->id) }}" class="font-mono font-extrabold text-base text-sky-600 hover:underline">
                                    {{ $t->nomor_nota }}
                                </a>
                                @if($t->voucher)
                                    <span class="block text-xs text-emerald-600 font-bold mt-0.5"><i class="fa-solid fa-ticket mr-1"></i> {{ $t->voucher->nomor_voucher }}</span>
                                @endif
                            </td>
                            <td class="p-5">
                                <div class="font-extrabold text-slate-800 text-base">{{ $t->pelanggan->nama }}</div>
                                <div class="text-xs text-slate-400 font-medium mt-0.5">{{ $t->pelanggan->no_telp }}</div>
                                @if($t->pelanggan->boleh_bayar_tempo)
                                    <span class="inline-block px-2 py-0.5 rounded text-[10px] font-extrabold bg-purple-100 text-purple-700 mt-1">
                                        Hak Bayar Tempo
                                    </span>
                                @endif
                            </td>
                            <td class="p-5 text-slate-600 whitespace-nowrap font-medium">
                                {{ \Carbon\Carbon::parse($t->tanggal_terima)->isoFormat('D MMM Y') }}
                            </td>
                            <td class="p-5">
                                <span class="text-slate-800 font-extrabold">{{ $t->detailPakaian->count() }} item</span>
                                <div class="text-xs text-slate-400 truncate max-w-xs mt-0.5">
                                    {{ $t->detailPakaian->pluck('nama_item')->join(', ') }}
                                </div>
                            </td>
                            <td class="p-5 whitespace-nowrap">
                                <span class="px-3.5 py-1.5 rounded-full text-xs font-extrabold
                                    @if($t->status === 'SELESAI') bg-emerald-100 text-emerald-800
                                    @elseif($t->status === 'DISETRIKA') bg-indigo-100 text-indigo-800
                                    @elseif($t->status === 'DIKERINGKAN') bg-amber-100 text-amber-800
                                    @elseif($t->status === 'DICUCI') bg-blue-100 text-blue-800
                                    @else bg-slate-100 text-slate-700 @endif">
                                    {{ $t->status }}
                                </span>
                            </td>
                            <td class="p-5 whitespace-nowrap">
                                <div class="font-black text-slate-800 text-base">Rp {{ number_format($t->total, 0, ',', '.') }}</div>
                                <div class="text-xs font-bold mt-0.5
                                    @if($t->status_pembayaran === 'LUNAS') text-emerald-600
                                    @elseif($t->status_pembayaran === 'PIUTANG') text-purple-600
                                    @else text-rose-500 @endif">
                                    {{ $t->status_pembayaran }} &bull; Sisa: Rp {{ number_format($t->sisa_bayar, 0, ',', '.') }}
                                </div>
                            </td>
                            <td class="p-5 text-center whitespace-nowrap">
                                <a href="{{ route('fo.transaksi.show', $t->id) }}" class="inline-flex items-center px-4 py-2 bg-slate-100 hover:bg-sky-50 hover:text-sky-700 text-slate-700 font-bold rounded-xl transition text-xs sm:text-sm">
                                    <i class="fa-solid fa-receipt mr-1.5 text-slate-400"></i> Rincian & Struk
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-12 text-center text-sm text-slate-400">
                                Tidak ada transaksi yang sesuai kriteria pencarian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-6 border-t border-slate-100">
            {{ $transaksi->links() }}
        </div>
    </div>

</div>
@endsection
