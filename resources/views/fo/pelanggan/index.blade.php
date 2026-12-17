@extends('layouts.app')

@section('title', 'Data Pelanggan - CleanWash')

@section('content')
<div class="space-y-8">

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-6">
        <div class="space-y-1">
            <h1 class="text-3xl font-black text-slate-800 tracking-tight">Data Pelanggan CleanWash</h1>
            <p class="text-sm text-slate-500">Kelola master pelanggan, riwayat cucian, dan otorisasi hak pembayaran tempo (piutang)</p>
        </div>
        <button type="button" onclick="document.getElementById('modalTambahPelanggan').classList.remove('hidden')"
            class="px-6 py-3.5 bg-gradient-to-r from-sky-600 to-indigo-600 hover:from-sky-700 hover:to-indigo-700 text-white font-extrabold rounded-2xl shadow-lg hover:shadow-xl text-sm flex items-center justify-center transition space-x-2 shrink-0">
            <i class="fa-solid fa-user-plus text-base"></i>
            <span>Tambah Pelanggan Baru</span>
        </button>
    </div>

    <!-- Filter Search -->
    <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm">
        <form action="{{ route('fo.pelanggan.index') }}" method="GET" class="flex gap-4">
            <div class="relative flex-1">
                <span class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 text-sm">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </span>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau no telepon pelanggan..."
                    class="w-full pl-11 pr-4 py-3 text-sm bg-slate-50 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-sky-500 focus:bg-white focus:outline-none transition">
            </div>
            <button type="submit" class="px-6 py-3 bg-slate-800 hover:bg-slate-700 text-white font-extrabold rounded-2xl text-sm transition shadow-sm">
                Cari Pelanggan
            </button>
        </form>
    </div>

    <!-- Tabel Pelanggan (Roomy Padding & Readable Font) -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-slate-50/80 text-slate-500 uppercase font-extrabold tracking-wider border-b border-slate-200/80 text-xs">
                        <th class="p-5">Nama Pelanggan</th>
                        <th class="p-5">No. Telepon / WA</th>
                        <th class="p-5">Alamat Domisili</th>
                        <th class="p-5 text-center">Hak Bayar Tempo</th>
                        <th class="p-5 text-center">Total Nota</th>
                        <th class="p-5 text-center">Aksi / Otorisasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse($pelanggan as $p)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="p-5 font-black text-slate-800 text-base">{{ $p->nama }}</td>
                            <td class="p-5 text-slate-600 font-semibold">{{ $p->no_telp }}</td>
                            <td class="p-5 text-slate-600 max-w-sm leading-relaxed">{{ $p->alamat }}</td>
                            <td class="p-5 text-center whitespace-nowrap">
                                @if($p->boleh_bayar_tempo)
                                    <span class="px-3 py-1.5 rounded-full text-xs font-black bg-purple-100 text-purple-800">
                                        <i class="fa-solid fa-shield-check mr-1"></i> Diizinkan Tempo
                                    </span>
                                @else
                                    <span class="px-3 py-1.5 rounded-full text-xs font-bold bg-slate-100 text-slate-500">
                                        Wajib Tunai/Lunas
                                    </span>
                                @endif
                            </td>
                            <td class="p-5 text-center">
                                <span class="font-extrabold text-sky-700 bg-sky-50 px-3 py-1 rounded-xl text-xs">{{ $p->transaksi_count }} nota</span>
                            </td>
                            <td class="p-5 text-center whitespace-nowrap">
                                <form action="{{ route('fo.pelanggan.toggleTempo', $p->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="px-4 py-2 rounded-xl text-xs font-black transition
                                        {{ $p->boleh_bayar_tempo ? 'bg-rose-50 text-rose-700 hover:bg-rose-100' : 'bg-purple-50 text-purple-700 hover:bg-purple-100' }}">
                                        {{ $p->boleh_bayar_tempo ? 'Cabut Hak Tempo' : 'Beri Hak Tempo' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-12 text-center text-sm text-slate-400">Belum ada data pelanggan terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-6 border-t border-slate-100">
            {{ $pelanggan->links() }}
        </div>
    </div>

</div>

<!-- Modal Tambah Pelanggan -->
<div id="modalTambahPelanggan" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center hidden p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-8 shadow-2xl border border-slate-200 space-y-6">
        <div class="flex items-center justify-between border-b border-slate-100 pb-4">
            <h3 class="font-black text-slate-800 text-lg flex items-center">
                <i class="fa-solid fa-user-plus text-sky-500 mr-2.5"></i> Tambah Pelanggan Baru
            </h3>
            <button onclick="document.getElementById('modalTambahPelanggan').classList.add('hidden')" class="text-slate-400 hover:text-slate-700 p-2">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <form action="{{ route('fo.pelanggan.store') }}" method="POST" class="space-y-5">
            @csrf
            <div class="space-y-1.5">
                <label class="block text-xs font-extrabold uppercase text-slate-600 tracking-wider">Nama Lengkap Pelanggan</label>
                <input type="text" name="nama" required placeholder="Contoh: Anisa Pertiwi / Hotel Merdeka"
                    class="w-full py-3 px-4 text-sm bg-slate-50 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-sky-500 focus:outline-none font-medium">
            </div>

            <div class="space-y-1.5">
                <label class="block text-xs font-extrabold uppercase text-slate-600 tracking-wider">No. Handphone / WhatsApp</label>
                <input type="text" name="no_telp" required placeholder="08xxxxxxxxxx"
                    class="w-full py-3 px-4 text-sm bg-slate-50 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-sky-500 focus:outline-none font-medium">
            </div>

            <div class="space-y-1.5">
                <label class="block text-xs font-extrabold uppercase text-slate-600 tracking-wider">Alamat Domisili / Penjemputan</label>
                <textarea name="alamat" required rows="3" placeholder="Alamat lengkap beserta patokan rumah atau nomor kamar..."
                    class="w-full py-3 px-4 text-sm bg-slate-50 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-sky-500 focus:outline-none font-medium"></textarea>
            </div>

            <div class="pt-2">
                <label class="flex items-center text-sm font-extrabold text-slate-800">
                    <input type="checkbox" name="boleh_bayar_tempo" value="1" class="rounded-lg border-slate-300 text-purple-600 mr-3 w-4 h-4">
                    Berikan Hak Pembayaran Tempo (Piutang Resmi)
                </label>
                <span class="text-xs text-slate-400 block ml-7 mt-1">Gunakan untuk pelanggan langganan korporat/hotel yang memiliki jadwal pembayaran berkala.</span>
            </div>

            <div class="flex justify-end space-x-3 pt-3 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('modalTambahPelanggan').classList.add('hidden')" class="px-5 py-3 bg-slate-200 rounded-2xl text-sm font-extrabold text-slate-700">Batal</button>
                <button type="submit" class="px-6 py-3 bg-sky-600 hover:bg-sky-700 text-white rounded-2xl text-sm font-black shadow-lg">
                    Simpan Pelanggan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
