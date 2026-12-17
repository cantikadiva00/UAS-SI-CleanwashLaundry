@extends('layouts.app')

@section('title', 'Layanan Pengantaran & Kurir - CleanWash')

@section('content')
<div class="space-y-8">

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-6">
        <div class="space-y-1">
            <h1 class="text-3xl font-black text-slate-800 tracking-tight">Manajemen Pengantaran Kurir</h1>
            <p class="text-sm text-slate-500">Skenario UC-05: Pengelompokan pengantaran multi-transaksi, status perjalanan, serah terima, dan penanganan gagal antar</p>
        </div>

        @if(Auth::user()->role === 'admin' || Auth::user()->role === 'fo')
            <button type="button" onclick="document.getElementById('modalBuatPenugasan').classList.remove('hidden')"
                class="px-6 py-3.5 bg-gradient-to-r from-sky-600 to-indigo-600 hover:from-sky-700 hover:to-indigo-700 text-white font-extrabold rounded-2xl shadow-lg hover:shadow-xl text-sm flex items-center justify-center transition space-x-2 shrink-0">
                <i class="fa-solid fa-route text-base"></i>
                <span>Jadwalkan Rute Kurir Baru</span>
            </button>
        @endif
    </div>

    <!-- Daftar Penugasan Pengantaran (Roomy Padding & Readable Font) -->
    <div class="space-y-6">
        @forelse($pengantaran as $antar)
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-8 space-y-6">
                <!-- Header Perjalanan -->
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 border-b border-slate-100 pb-5">
                    <div class="flex items-center space-x-4">
                        <div class="w-14 h-14 rounded-2xl bg-sky-50 text-sky-600 flex items-center justify-center text-2xl shrink-0 ring-1 ring-sky-100">
                            <i class="fa-solid fa-motorcycle"></i>
                        </div>
                        <div>
                            <div class="flex items-center space-x-3">
                                <h3 class="font-black text-slate-800 text-lg">Kurir: {{ $antar->kurir->name }}</h3>
                                <span class="text-xs font-semibold text-slate-400 bg-slate-100 px-2.5 py-0.5 rounded-lg">{{ $antar->kurir->no_telp }}</span>
                            </div>
                            <div class="text-sm text-slate-500 mt-1 font-medium">
                                Jadwal: <strong class="text-slate-700">{{ \Carbon\Carbon::parse($antar->tanggal_jadwal)->isoFormat('dddd, D MMM Y &bull; HH:mm') }} WIB</strong>
                                &bull; Total Titik: <strong class="text-sky-600">{{ $antar->detailPengantaran->count() }} Alamat</strong>
                            </div>
                        </div>
                    </div>

                    <!-- Status Pengantaran Pill & Form Update -->
                    <div class="flex flex-wrap items-center gap-3">
                        <span class="px-4 py-2 rounded-full text-xs font-black
                            @if($antar->status === 'DITERIMA') bg-emerald-100 text-emerald-800
                            @elseif($antar->status === 'GAGAL') bg-rose-100 text-rose-800
                            @elseif($antar->status === 'DALAM_PERJALANAN') bg-amber-100 text-amber-800
                            @elseif($antar->status === 'DIAMBIL') bg-blue-100 text-blue-800
                            @else bg-slate-100 text-slate-700 @endif">
                            <i class="fa-solid fa-circle-dot mr-1.5 text-[9px] animate-pulse"></i> {{ $antar->status }}
                        </span>

                        @if($antar->status !== 'DITERIMA')
                            <!-- Tombol Update Cepat Status -->
                            <form action="{{ route('kurir.updateStatus', $antar->id) }}" method="POST" class="inline-flex space-x-2">
                                @csrf
                                @if($antar->status === 'MENUNGGU')
                                    <button type="submit" name="status" value="DIAMBIL" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-black shadow-sm transition">
                                        Ambil Paket (DIAMBIL)
                                    </button>
                                @elseif($antar->status === 'DIAMBIL')
                                    <button type="submit" name="status" value="DALAM_PERJALANAN" class="px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white rounded-xl text-xs font-black shadow-sm transition">
                                        Mulai Jalan (DALAM_PERJALANAN)
                                    </button>
                                @elseif($antar->status === 'DALAM_PERJALANAN')
                                    <button type="submit" name="status" value="DITERIMA" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-black shadow-sm transition">
                                        Paket Diterima (DITERIMA)
                                    </button>
                                    <button type="button" onclick="openModalGagal({{ $antar->id }})" class="px-4 py-2 bg-rose-50 hover:bg-rose-100 text-rose-700 rounded-xl text-xs font-black transition">
                                        Lapor Gagal Antar
                                    </button>
                                @endif
                            </form>
                        @endif
                    </div>
                </div>

                <!-- Jika Gagal Antar, Tampilkan Alasan & Jadwal Ulang -->
                @if($antar->status === 'GAGAL')
                    <div class="p-5 rounded-3xl bg-rose-50 border border-rose-200 text-sm text-rose-900 space-y-2">
                        <div class="font-black flex items-center text-base text-rose-800">
                            <i class="fa-solid fa-triangle-exclamation mr-2 text-rose-600 text-lg"></i> Pengantaran GAGAL (Pelanggan Tidak di Lokasi / Tidak Merespons)
                        </div>
                        <div class="text-rose-700">Keterangan Catatan: <strong>{{ $antar->catatan_gagal }}</strong></div>
                        @if($antar->tanggal_jadwal_ulang)
                            <div class="text-rose-800 font-extrabold pt-1">
                                Kunjungan Dijadwalkan Ulang Pada: {{ \Carbon\Carbon::parse($antar->tanggal_jadwal_ulang)->isoFormat('dddd, D MMM Y &bull; HH:mm') }} WIB
                            </div>
                        @endif
                    </div>
                @endif

                <!-- Rute Titik Tujuan (DetailPengantaran Multi-stop) -->
                <div class="space-y-3">
                    <h4 class="text-xs font-extrabold uppercase tracking-wider text-slate-400">Daftar Titik Alamat Rute Pengantaran (Multi-Stop):</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($antar->detailPengantaran as $stop)
                            <div class="p-5 rounded-3xl bg-slate-50 border border-slate-200/80 text-sm flex justify-between items-start space-x-4 hover:bg-white hover:shadow-xs transition">
                                <div class="flex items-start space-x-3.5">
                                    <span class="w-8 h-8 rounded-xl bg-sky-100 text-sky-800 font-black flex items-center justify-center shrink-0 mt-0.5 text-xs">
                                        {{ $stop->urutan_tujuan }}
                                    </span>
                                    <div class="space-y-1">
                                        <div class="flex items-center space-x-2">
                                            <span class="font-black text-slate-800 text-base">{{ $stop->transaksi->pelanggan->nama }}</span>
                                            <span class="px-2 py-0.5 rounded text-[10px] font-extrabold {{ $stop->jenis_tugas === 'JEMPUT' ? 'bg-amber-100 text-amber-800' : 'bg-sky-100 text-sky-800' }}">
                                                {{ $stop->jenis_tugas }}
                                            </span>
                                        </div>
                                        <div class="text-xs text-slate-500 font-mono">Nota: {{ $stop->transaksi->nomor_nota }} &bull; {{ $stop->transaksi->pelanggan->no_telp }}</div>
                                        <div class="text-xs sm:text-sm text-slate-600 pt-1 leading-relaxed"><i class="fa-solid fa-location-dot text-rose-500 mr-1.5"></i> {{ $stop->alamat_tujuan }}</div>
                                    </div>
                                </div>

                                <div class="text-right">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-black
                                        @if($stop->status_per_stop === 'SELESAI') bg-emerald-100 text-emerald-800
                                        @elseif($stop->status_per_stop === 'GAGAL') bg-rose-100 text-rose-800
                                        @else bg-slate-200 text-slate-700 @endif">
                                        {{ $stop->status_per_stop }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @empty
            <div class="p-16 bg-white rounded-3xl border border-slate-200 text-center text-sm text-slate-400 space-y-3">
                <i class="fa-solid fa-truck text-5xl mb-2 text-slate-300 block"></i>
                Belum ada jadwal penugasan rute kurir.
            </div>
        @endforelse
    </div>

    <div class="p-6 bg-white rounded-3xl border border-slate-200/80">
        {{ $pengantaran->links() }}
    </div>

</div>

<!-- Modal Jadwal Rute Kurir Baru -->
<div id="modalBuatPenugasan" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center hidden p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-8 shadow-2xl border border-slate-200 space-y-6 max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between border-b border-slate-100 pb-4">
            <h3 class="font-black text-slate-800 text-lg flex items-center">
                <i class="fa-solid fa-calendar-plus text-sky-500 mr-2.5"></i>
                Penugasan Rute Kurir (Multi-Transaksi)
            </h3>
            <button onclick="document.getElementById('modalBuatPenugasan').classList.add('hidden')" class="text-slate-400 hover:text-slate-700 p-2"><i class="fa-solid fa-xmark text-lg"></i></button>
        </div>

        <form action="{{ route('kurir.store') }}" method="POST" class="space-y-5">
            @csrf

            <div class="space-y-1.5">
                <label class="block text-xs font-extrabold uppercase text-slate-600 tracking-wider">Pilih Kurir Petugas</label>
                <select name="kurir_id" required class="w-full py-3 px-4 text-sm bg-slate-50 border border-slate-200 rounded-2xl font-medium">
                    <option value="">-- Pilih Kurir --</option>
                    @foreach($kurirList as $k)
                        <option value="{{ $k->id }}">{{ $k->name }} ({{ $k->no_telp }})</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label class="block text-xs font-extrabold uppercase text-slate-600 tracking-wider">Jenis Tugas</label>
                    <select name="jenis_tugas" class="w-full py-3 px-4 text-sm bg-slate-50 border border-slate-200 rounded-2xl font-medium">
                        <option value="ANTAR">PENGANTARAN (Pakaian Selesai)</option>
                        <option value="JEMPUT">PENJEMPUTAN (Cucian Kotor)</option>
                    </select>
                </div>

                <div class="space-y-1.5">
                    <label class="block text-xs font-extrabold uppercase text-slate-600 tracking-wider">Waktu Jadwal</label>
                    <input type="datetime-local" name="tanggal_jadwal" value="{{ now()->format('Y-m-d\TH:i') }}" required
                        class="w-full py-3 px-4 text-sm bg-slate-50 border border-slate-200 rounded-2xl font-medium">
                </div>
            </div>

            <div class="space-y-2">
                <label class="block text-xs font-extrabold uppercase text-slate-600 tracking-wider">Pilih Transaksi yang Dibawa (Multi-Select)</label>
                <div class="border border-slate-200 rounded-2xl p-4 max-h-52 overflow-y-auto space-y-2.5 bg-slate-50 text-sm">
                    @forelse($transaksiSiapAntar as $trx)
                        <label class="flex items-center p-3 rounded-xl bg-white border border-slate-200/80 hover:bg-sky-50 cursor-pointer transition">
                            <input type="checkbox" name="transaksi_ids[]" value="{{ $trx->id }}" class="rounded-lg border-slate-300 text-sky-600 mr-3 w-4 h-4">
                            <div>
                                <span class="font-black font-mono text-slate-800">{{ $trx->nomor_nota }}</span>
                                <span class="text-slate-500 block text-xs mt-0.5">{{ $trx->pelanggan->nama }} &bull; {{ $trx->pelanggan->alamat }}</span>
                            </div>
                        </label>
                    @empty
                        <div class="text-center text-slate-400 py-4 text-sm">Semua transaksi siap antar sudah dijadwalkan.</div>
                    @endforelse
                </div>
            </div>

            <div class="flex justify-end space-x-3 pt-3 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('modalBuatPenugasan').classList.add('hidden')" class="px-5 py-3 bg-slate-200 rounded-2xl text-sm font-extrabold text-slate-700">Batal</button>
                <button type="submit" class="px-6 py-3 bg-sky-600 hover:bg-sky-700 text-white rounded-2xl text-sm font-black shadow-lg">
                    Tetapkan Rute & Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Lapor Gagal Antar & Reschedule (Alt-1 & Alt-2) -->
<div id="modalGagal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center hidden p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-8 shadow-2xl border border-slate-200 space-y-6">
        <div class="flex items-center justify-between border-b border-slate-100 pb-4">
            <h3 class="font-black text-slate-800 text-lg flex items-center">
                <i class="fa-solid fa-circle-xmark text-rose-500 mr-2.5"></i>
                Laporan Pengantaran Gagal & Jadwal Ulang
            </h3>
            <button onclick="document.getElementById('modalGagal').classList.add('hidden')" class="text-slate-400 hover:text-slate-700 p-2"><i class="fa-solid fa-xmark text-lg"></i></button>
        </div>

        <form id="formGagal" method="POST" class="space-y-5">
            @csrf
            <input type="hidden" name="status" value="GAGAL">

            <div class="space-y-1.5">
                <label class="block text-xs font-extrabold uppercase text-slate-600 tracking-wider">Penyebab / Alasan Gagal Antar</label>
                <textarea name="catatan_gagal" required rows="3" placeholder="Contoh: Rumah kosong / pelanggan tidak dapat dihubungi melalui telepon..."
                    class="w-full py-3 px-4 text-sm bg-slate-50 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-sky-500 focus:outline-none font-medium"></textarea>
            </div>

            <div class="space-y-1.5">
                <label class="block text-xs font-extrabold uppercase text-slate-600 tracking-wider">Jadwalkan Kunjungan Ulang</label>
                <input type="datetime-local" name="tanggal_jadwal_ulang" value="{{ now()->addDay()->format('Y-m-d\T10:00') }}"
                    class="w-full py-3 px-4 text-sm bg-slate-50 border border-slate-200 rounded-2xl font-medium">
                <span class="text-xs text-slate-400 block">Status tidak akan dianggap DITERIMA dan rute kunjungan berikutnya tersimpan di sistem.</span>
            </div>

            <div class="flex justify-end space-x-3 pt-3 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('modalGagal').classList.add('hidden')" class="px-5 py-3 bg-slate-200 rounded-2xl text-sm font-extrabold text-slate-700">Batal</button>
                <button type="submit" class="px-6 py-3 bg-rose-600 hover:bg-rose-700 text-white rounded-2xl text-sm font-black shadow-lg">
                    Simpan Laporan Gagal
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function openModalGagal(id) {
        document.getElementById('formGagal').setAttribute('action', `/kurir/${id}/status`);
        document.getElementById('modalGagal').classList.remove('hidden');
    }
</script>
@endpush
@endsection
