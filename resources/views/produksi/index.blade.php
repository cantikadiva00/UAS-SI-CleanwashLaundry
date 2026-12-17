@extends('layouts.app')

@section('title', 'Pengerjaan Produksi Cuci - CleanWash')

@section('content')
<div class="space-y-8">

    <!-- Header Section -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
        <div class="space-y-1">
            <h1 class="text-3xl font-black text-slate-800 tracking-tight">Divisi Produksi & Pencucian</h1>
            <p class="text-sm text-slate-500">Skenario UC-03: Perbarui tahapan cuci, kering, setrika, dan buat laporan kerusakan/kehilangan pakaian</p>
        </div>

        <!-- Quick Status Filter Pills (Spacious) -->
        <div class="flex flex-wrap gap-2 bg-white p-2 rounded-2xl border border-slate-200/80 shadow-xs self-start lg:self-auto">
            <a href="{{ route('produksi.index', ['status' => 'ALL']) }}" class="px-4 py-2 rounded-xl text-xs sm:text-sm font-extrabold transition {{ $statusFilter === 'ALL' ? 'bg-slate-800 text-white shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">
                Semua Status
            </a>
            @foreach(['DITERIMA' => 'Diterima', 'DICUCI' => 'Dicuci', 'DIKERINGKAN' => 'Dikeringkan', 'DISETRIKA' => 'Disetrika', 'SELESAI' => 'Selesai'] as $key => $lbl)
                <a href="{{ route('produksi.index', ['status' => $key]) }}" class="px-4 py-2 rounded-xl text-xs sm:text-sm font-extrabold transition {{ $statusFilter === $key ? 'bg-sky-600 text-white shadow-sm' : 'text-slate-600 hover:text-sky-600' }}">
                    {{ $lbl }} ({{ $counts[$key] }})
                </a>
            @endforeach
        </div>
    </div>

    <!-- Grid Card Antrean Cucian (Roomy Padding & Readable Font) -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse($transaksi as $t)
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-7 flex flex-col justify-between space-y-6 hover:shadow-md transition">
                <div class="space-y-4">
                    <!-- Top Info Card -->
                    <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                        <div>
                            <span class="text-xs font-mono font-black text-sky-600 tracking-wider">{{ $t->nomor_nota }}</span>
                            <h3 class="font-black text-base text-slate-800 mt-1">{{ $t->pelanggan->nama }}</h3>
                        </div>
                        <span class="px-3.5 py-1.5 rounded-full text-xs font-extrabold
                            @if($t->status === 'SELESAI') bg-emerald-100 text-emerald-800
                            @elseif($t->status === 'DISETRIKA') bg-indigo-100 text-indigo-800
                            @elseif($t->status === 'DIKERINGKAN') bg-amber-100 text-amber-800
                            @elseif($t->status === 'DICUCI') bg-blue-100 text-blue-800
                            @else bg-slate-100 text-slate-700 @endif">
                            <i class="fa-solid fa-spinner fa-spin mr-1.5 text-[9px] {{ $t->status === 'SELESAI' ? 'hidden' : '' }}"></i> {{ $t->status }}
                        </span>
                    </div>

                    <!-- Items Pakaian -->
                    <div class="space-y-2.5">
                        <span class="text-xs font-extrabold uppercase text-slate-400 tracking-wider block">Daftar Pakaian ({{ $t->detailPakaian->count() }} Item):</span>
                        @foreach($t->detailPakaian as $dp)
                            <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-100 text-sm flex justify-between items-start">
                                <div>
                                    <div class="font-extrabold text-slate-800">{{ $dp->nama_item }}</div>
                                    <div class="text-xs text-slate-500 font-medium mt-0.5">
                                        {{ $dp->jenisLayanan->nama }}
                                        &bull; {{ $dp->jenisLayanan->metode_hitung === 'BERAT' ? $dp->berat_kg . ' Kg' : $dp->jumlah . ' Pcs' }}
                                        @if(!$dp->jenisLayanan->perlu_setrika)
                                            <span class="text-amber-600 font-bold">(Tanpa Setrika)</span>
                                        @endif
                                    </div>
                                    @if($dp->catatan_khusus)
                                        <div class="mt-1.5 text-xs text-amber-800 bg-amber-50 p-2 rounded-xl font-medium border border-amber-200/60">
                                            <i class="fa-solid fa-circle-exclamation mr-1 text-amber-600"></i> {{ $dp->catatan_khusus }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Laporan Kerusakan Terkait -->
                    @if($t->laporanKompensasi->count() > 0)
                        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-sm space-y-1">
                            <span class="font-extrabold text-rose-800 flex items-center">
                                <i class="fa-solid fa-triangle-exclamation mr-2 text-rose-600"></i>
                                Laporan Insiden {{ $t->laporanKompensasi->first()->jenis }}
                            </span>
                            <p class="text-rose-700 text-xs sm:text-sm leading-relaxed">{{ $t->laporanKompensasi->first()->deskripsi }}</p>
                            <span class="inline-block mt-1 text-[10px] font-black px-2.5 py-0.5 rounded-md bg-white text-rose-700 border border-rose-200 uppercase">
                                Status: {{ $t->laporanKompensasi->first()->status_persetujuan }}
                            </span>
                        </div>
                    @endif
                </div>

                <!-- Bagian Tombol Aksi Tahapan -->
                <div class="pt-4 border-t border-slate-100 space-y-3">
                    <form action="{{ route('produksi.updateStatus', $t->id) }}" method="POST">
                        @csrf
                        <div>
                            @if($t->status === 'DITERIMA')
                                <button type="submit" name="status_tujuan" value="DICUCI" class="w-full py-3 bg-blue-600 hover:bg-blue-700 text-white font-extrabold rounded-2xl text-sm shadow-md hover:shadow-lg transition flex items-center justify-center space-x-2">
                                    <i class="fa-solid fa-play text-xs"></i>
                                    <span>Mulai Pencucian (DICUCI)</span>
                                </button>
                            @elseif($t->status === 'DICUCI')
                                <button type="submit" name="status_tujuan" value="DIKERINGKAN" class="w-full py-3 bg-amber-500 hover:bg-amber-600 text-white font-extrabold rounded-2xl text-sm shadow-md hover:shadow-lg transition flex items-center justify-center space-x-2">
                                    <i class="fa-solid fa-wind text-xs"></i>
                                    <span>Lanjut Pengeringan (DIKERINGKAN)</span>
                                </button>
                            @elseif($t->status === 'DIKERINGKAN')
                                @php
                                    $semuaTanpaSetrika = $t->detailPakaian->every(fn($item) => $item->jenisLayanan && !$item->jenisLayanan->perlu_setrika);
                                @endphp
                                @if($semuaTanpaSetrika)
                                    <button type="submit" name="status_tujuan" value="SELESAI" class="w-full py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold rounded-2xl text-sm shadow-md hover:shadow-lg transition flex items-center justify-center space-x-2">
                                        <i class="fa-solid fa-check text-xs"></i>
                                        <span>Selesai (Setrika Dilewati)</span>
                                    </button>
                                @else
                                    <button type="submit" name="status_tujuan" value="DISETRIKA" class="w-full py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold rounded-2xl text-sm shadow-md hover:shadow-lg transition flex items-center justify-center space-x-2">
                                        <i class="fa-solid fa-shirt text-xs"></i>
                                        <span>Masuk Penyetrikaan (DISETRIKA)</span>
                                    </button>
                                @endif
                            @elseif($t->status === 'DISETRIKA')
                                <button type="submit" name="status_tujuan" value="SELESAI" class="w-full py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold rounded-2xl text-sm shadow-md hover:shadow-lg transition flex items-center justify-center space-x-2">
                                    <i class="fa-solid fa-circle-check text-xs"></i>
                                    <span>Selesaikan Cucian (SELESAI)</span>
                                </button>
                            @else
                                <div class="w-full py-3 bg-emerald-50 text-emerald-800 font-extrabold rounded-2xl text-sm text-center border border-emerald-200">
                                    <i class="fa-solid fa-circle-check mr-1.5 text-emerald-600"></i> Cucian Siap Diambil / Diantar
                                </div>
                            @endif
                        </div>
                    </form>

                    <!-- Tombol Lapor Kerusakan / Kehilangan -->
                    <button type="button" onclick="openModalLapor({{ $t->id }}, '{{ $t->nomor_nota }}')"
                        class="w-full py-2.5 bg-rose-50 hover:bg-rose-100 text-rose-700 font-bold rounded-2xl text-xs transition flex items-center justify-center space-x-1.5">
                        <i class="fa-solid fa-circle-exclamation text-rose-600"></i>
                        <span>Lapor Pakaian Rusak / Hilang (UC-03)</span>
                    </button>
                </div>
            </div>
        @empty
            <div class="col-span-full p-16 bg-white rounded-3xl border border-slate-200 text-center text-sm text-slate-400 space-y-3">
                <i class="fa-solid fa-soap text-5xl mb-2 text-slate-300 block"></i>
                Tidak ada cucian dalam kategori ini.
            </div>
        @endforelse
    </div>

    <div class="p-6 bg-white rounded-3xl border border-slate-200/80">
        {{ $transaksi->links() }}
    </div>

</div>

<!-- Modal Lapor Kerusakan / Kehilangan (UC-03) -->
<div id="modalLapor" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center hidden p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-8 shadow-2xl border border-slate-200 space-y-6">
        <div class="flex items-center justify-between border-b border-slate-100 pb-4">
            <h3 class="font-black text-slate-800 text-lg flex items-center">
                <i class="fa-solid fa-triangle-exclamation text-rose-500 mr-2.5"></i>
                Laporan Insiden Kerusakan / Kehilangan
            </h3>
            <button onclick="document.getElementById('modalLapor').classList.add('hidden')" class="text-slate-400 hover:text-slate-700 p-2">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <form id="formLapor" method="POST" class="space-y-5">
            @csrf
            <div class="space-y-1.5">
                <label class="block text-xs font-extrabold uppercase text-slate-600 tracking-wider">Nomor Nota Transaksi</label>
                <input type="text" id="laporNomorNota" readonly class="w-full py-3 px-4 text-sm bg-slate-100 rounded-2xl font-black font-mono text-slate-700">
            </div>

            <div class="space-y-1.5">
                <label class="block text-xs font-extrabold uppercase text-slate-600 tracking-wider">Jenis Insiden Pakaian</label>
                <select name="jenis" required class="w-full py-3 px-4 text-sm bg-slate-50 border border-slate-200 rounded-2xl font-medium">
                    <option value="RUSAK">PAKAIAN RUSAK (Sobek / Kancing Lepas / Luntur)</option>
                    <option value="HILANG">PAKAIAN HILANG (Tertukar / Hilang)</option>
                </select>
            </div>

            <div class="space-y-1.5">
                <label class="block text-xs font-extrabold uppercase text-slate-600 tracking-wider">Deskripsi Detail Kejadian</label>
                <textarea name="deskripsi" required rows="3" placeholder="Uraikan kondisi pakaian yang rusak/hilang..."
                    class="w-full py-3 px-4 text-sm bg-slate-50 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-sky-500 focus:outline-none font-medium"></textarea>
            </div>

            <div class="space-y-1.5">
                <label class="block text-xs font-extrabold uppercase text-slate-600 tracking-wider">Usulan Estimasi Kompensasi (Rp) (Opsional)</label>
                <input type="number" name="nilai_kompensasi" min="0" value="0"
                    class="w-full py-3 px-4 text-base bg-slate-50 border border-slate-200 rounded-2xl font-black">
                <span class="text-xs text-slate-400 block">Keputusan final dan nilai ganti rugi akan ditetapkan oleh Manajer (Diva Cantika) sesuai kebijakan laundry.</span>
            </div>

            <div class="flex justify-end space-x-3 pt-3 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('modalLapor').classList.add('hidden')" class="px-5 py-3 bg-slate-200 rounded-2xl text-sm font-extrabold text-slate-700">Batal</button>
                <button type="submit" class="px-6 py-3 bg-rose-600 hover:bg-rose-700 text-white rounded-2xl text-sm font-black shadow-lg">
                    Kirim Laporan ke Manajer
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function openModalLapor(trxId, noNota) {
        document.getElementById('laporNomorNota').value = noNota;
        document.getElementById('formLapor').setAttribute('action', `/produksi/${trxId}/laporan-kompensasi`);
        document.getElementById('modalLapor').classList.remove('hidden');
    }
</script>
@endpush
@endsection
