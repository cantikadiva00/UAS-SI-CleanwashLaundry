@extends('layouts.app')

@section('title', 'Kelola Voucher Diskon - CleanWash')

@section('content')
<div class="space-y-8">

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-6">
        <div class="space-y-1">
            <h1 class="text-3xl font-black text-slate-800 tracking-tight">Manajemen Voucher Diskon</h1>
            <p class="text-sm text-slate-500">Pembuatan kupon promosi, validasi masa berlaku, dan pencatatan status penggunaan transaksi</p>
        </div>

        <button type="button" onclick="document.getElementById('modalTambahVoucher').classList.remove('hidden')"
            class="px-6 py-3.5 bg-gradient-to-r from-sky-600 to-indigo-600 hover:from-sky-700 hover:to-indigo-700 text-white font-extrabold rounded-2xl shadow-lg hover:shadow-xl text-sm flex items-center justify-center transition space-x-2 shrink-0">
            <i class="fa-solid fa-ticket text-base"></i>
            <span>Buat Voucher Baru</span>
        </button>
    </div>

    <!-- Tabel Voucher (Roomy Padding & Readable Font) -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-slate-50/80 text-slate-500 uppercase font-extrabold tracking-wider border-b border-slate-200/80 text-xs">
                        <th class="p-5">Nomor / Kode Voucher</th>
                        <th class="p-5">Nilai Potongan (Diskon)</th>
                        <th class="p-5">Masa Berlaku Sampai</th>
                        <th class="p-5 text-center">Status Kupon</th>
                        <th class="p-5">Digunakan Pada Transaksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse($vouchers as $v)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="p-5 font-mono font-black text-base text-slate-800">
                                <span class="bg-sky-50 text-sky-700 px-3.5 py-1.5 rounded-xl border border-sky-100 shadow-2xs">
                                    <i class="fa-solid fa-ticket mr-1.5 text-xs"></i> {{ $v->nomor_voucher }}
                                </span>
                            </td>
                            <td class="p-5 font-black text-emerald-600 text-base">
                                Rp {{ number_format($v->nilai, 0, ',', '.') }}
                            </td>
                            <td class="p-5 text-slate-600 font-medium">
                                {{ \Carbon\Carbon::parse($v->berlaku_sampai)->isoFormat('D MMMM Y') }}
                            </td>
                            <td class="p-5 text-center whitespace-nowrap">
                                <span class="px-3.5 py-1.5 rounded-full text-xs font-black
                                    @if($v->status === 'TERSEDIA') bg-emerald-100 text-emerald-800
                                    @elseif($v->status === 'TERPAKAI') bg-blue-100 text-blue-800
                                    @else bg-rose-100 text-rose-800 @endif">
                                    {{ $v->status }}
                                </span>
                            </td>
                            <td class="p-5">
                                @if($v->transaksi)
                                    <a href="{{ route('fo.transaksi.show', $v->transaksi->id) }}" class="font-mono font-extrabold text-sky-600 hover:underline">
                                        {{ $v->transaksi->nomor_nota }} ({{ $v->transaksi->pelanggan->nama }})
                                    </a>
                                @else
                                    <span class="text-slate-400 font-medium">Belum Digunakan</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-12 text-center text-sm text-slate-400">Belum ada voucher terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-6 border-t border-slate-100">
            {{ $vouchers->links() }}
        </div>
    </div>

</div>

<!-- Modal Tambah Voucher -->
<div id="modalTambahVoucher" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center hidden p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-8 shadow-2xl border border-slate-200 space-y-6">
        <div class="flex items-center justify-between border-b border-slate-100 pb-4">
            <h3 class="font-black text-slate-800 text-lg flex items-center">
                <i class="fa-solid fa-ticket text-sky-500 mr-2.5"></i> Tambah Voucher Baru
            </h3>
            <button onclick="document.getElementById('modalTambahVoucher').classList.add('hidden')" class="text-slate-400 hover:text-slate-700 p-2"><i class="fa-solid fa-xmark text-lg"></i></button>
        </div>

        <form action="{{ route('admin.voucher.store') }}" method="POST" class="space-y-5">
            @csrf
            <div class="space-y-1.5">
                <label class="block text-xs font-extrabold uppercase text-slate-600 tracking-wider">Kode / Nomor Voucher Unik</label>
                <input type="text" name="nomor_voucher" required placeholder="Contoh: MERDEKA15K"
                    class="w-full py-3 px-4 text-sm uppercase bg-slate-50 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-sky-500 focus:outline-none font-black tracking-wider">
            </div>

            <div class="space-y-1.5">
                <label class="block text-xs font-extrabold uppercase text-slate-600 tracking-wider">Nilai Diskon Nominal (Rp)</label>
                <input type="number" name="nilai" required min="1000" placeholder="Contoh: 15000"
                    class="w-full py-3 px-4 text-base bg-slate-50 border border-slate-200 rounded-2xl font-black">
            </div>

            <div class="space-y-1.5">
                <label class="block text-xs font-extrabold uppercase text-slate-600 tracking-wider">Masa Berlaku Sampai Tanggal</label>
                <input type="date" name="berlaku_sampai" value="{{ now()->addMonth()->toDateString() }}" required
                    class="w-full py-3 px-4 text-sm bg-slate-50 border border-slate-200 rounded-2xl font-medium">
            </div>

            <div class="flex justify-end space-x-3 pt-3 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('modalTambahVoucher').classList.add('hidden')" class="px-5 py-3 bg-slate-200 rounded-2xl text-sm font-extrabold text-slate-700">Batal</button>
                <button type="submit" class="px-6 py-3 bg-sky-600 hover:bg-sky-700 text-white rounded-2xl text-sm font-black shadow-lg">
                    Terbitkan Voucher
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
