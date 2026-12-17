@extends('layouts.app')

@section('title', 'Kelola Layanan & Tarif - CleanWash')

@section('content')
<div class="space-y-8">

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-6">
        <div class="space-y-1">
            <h1 class="text-3xl font-black text-slate-800 tracking-tight">Jenis Layanan & Tarif</h1>
            <p class="text-sm text-slate-500">Konfigurasi metode hitung (BERAT vs JUMLAH), tahapan wajib (perlu setrika ya/tidak), dan tingkatan kecepatan</p>
        </div>

        <button type="button" onclick="document.getElementById('modalTambahLayanan').classList.remove('hidden')"
            class="px-6 py-3.5 bg-gradient-to-r from-sky-600 to-indigo-600 hover:from-sky-700 hover:to-indigo-700 text-white font-extrabold rounded-2xl shadow-lg hover:shadow-xl text-sm flex items-center justify-center transition space-x-2 shrink-0">
            <i class="fa-solid fa-plus-circle text-base"></i>
            <span>Tambah Layanan Baru</span>
        </button>
    </div>

    <!-- Cards Layanan & Tarif (Roomy Padding & Readable Font) -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        @foreach($layanan as $l)
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-8 space-y-6 flex flex-col justify-between hover:shadow-md transition">
                <div class="space-y-5">
                    <div class="flex items-start justify-between border-b border-slate-100 pb-4 gap-4">
                        <div>
                            <h3 class="font-black text-xl text-slate-800">{{ $l->nama }}</h3>
                            <div class="flex items-center space-x-2 mt-2">
                                <span class="px-3 py-1 rounded-full text-xs font-black {{ $l->metode_hitung === 'BERAT' ? 'bg-sky-100 text-sky-800' : 'bg-purple-100 text-purple-800' }}">
                                    Metode: {{ $l->metode_hitung }}
                                </span>
                                <span class="px-3 py-1 rounded-full text-xs font-black {{ $l->perlu_setrika ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                    {{ $l->perlu_setrika ? 'Perlu Disetrika' : 'Setrika Dilewati' }}
                                </span>
                            </div>
                        </div>

                        <button type="button" onclick="openModalTambahTarif({{ $l->id }}, '{{ $l->nama }}')"
                            class="px-4 py-2 bg-sky-50 text-sky-700 hover:bg-sky-100 font-extrabold rounded-xl text-xs transition shrink-0">
                            + Tambah Tarif
                        </button>
                    </div>

                    <!-- Tahapan Proses -->
                    <div class="space-y-2">
                        <span class="font-extrabold uppercase text-xs text-slate-400 tracking-wider block">Tahapan Pengerjaan Wajib:</span>
                        <div class="flex flex-wrap gap-2">
                            @if($l->daftar_tahap_proses)
                                @foreach($l->daftar_tahap_proses as $tahap)
                                    <span class="px-3 py-1 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold">
                                        {{ $tahap }}
                                    </span>
                                @endforeach
                            @else
                                <span class="text-slate-400 text-xs">Standar pengerjaan cuci komplit</span>
                            @endif
                        </div>
                    </div>

                    <!-- Tabel Tarif Kecepatan (Spacious) -->
                    <div class="space-y-2">
                        <span class="font-extrabold uppercase text-xs text-slate-400 tracking-wider block">Tarif Menurut Tingkat Kecepatan:</span>
                        <div class="border border-slate-200/80 rounded-2xl overflow-hidden text-sm">
                            <table class="w-full text-left">
                                <thead class="bg-slate-50 text-slate-500 font-extrabold text-xs uppercase tracking-wider border-b border-slate-200/80">
                                    <tr>
                                        <th class="p-3.5">Kecepatan</th>
                                        <th class="p-3.5">Harga / Satuan</th>
                                        <th class="p-3.5">Masa Berlaku</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 font-medium">
                                    @forelse($l->tarif as $tar)
                                        <tr>
                                            <td class="p-3.5 font-black text-slate-800">{{ $tar->tingkat_kecepatan }}</td>
                                            <td class="p-3.5 font-black text-sky-600 text-base">Rp {{ number_format($tar->harga_per_satuan, 0, ',', '.') }}</td>
                                            <td class="p-3.5 text-slate-500 text-xs">
                                                {{ \Carbon\Carbon::parse($tar->berlaku_mulai)->format('d/m/Y') }}
                                                {{ $tar->berlaku_sampai ? 's/d ' . \Carbon\Carbon::parse($tar->berlaku_sampai)->format('d/m/Y') : '(Aktif)' }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="p-4 text-center text-slate-400 text-xs">Belum ada tarif ditetapkan.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

</div>

<!-- Modal Tambah Layanan Baru -->
<div id="modalTambahLayanan" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center hidden p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-8 shadow-2xl border border-slate-200 space-y-6">
        <div class="flex items-center justify-between border-b border-slate-100 pb-4">
            <h3 class="font-black text-slate-800 text-lg flex items-center">
                <i class="fa-solid fa-plus-circle text-sky-500 mr-2.5"></i> Tambah Jenis Layanan
            </h3>
            <button onclick="document.getElementById('modalTambahLayanan').classList.add('hidden')" class="text-slate-400 hover:text-slate-700 p-2"><i class="fa-solid fa-xmark text-lg"></i></button>
        </div>

        <form action="{{ route('admin.layanan.store') }}" method="POST" class="space-y-5">
            @csrf
            <div class="space-y-1.5">
                <label class="block text-xs font-extrabold uppercase text-slate-600 tracking-wider">Nama Layanan</label>
                <input type="text" name="nama" required placeholder="Contoh: Cuci Karpet / Cuci Jas"
                    class="w-full py-3 px-4 text-sm bg-slate-50 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-sky-500 focus:outline-none font-medium">
            </div>

            <div class="space-y-1.5">
                <label class="block text-xs font-extrabold uppercase text-slate-600 tracking-wider">Metode Penghitungan Tarif</label>
                <select name="metode_hitung" required class="w-full py-3 px-4 text-sm bg-slate-50 border border-slate-200 rounded-2xl font-medium">
                    <option value="BERAT">BERAT (Dihitung per Kilogram / Kg)</option>
                    <option value="JUMLAH">JUMLAH (Dihitung per Lembar / Item / Pasang)</option>
                </select>
            </div>

            <div class="pt-2">
                <label class="flex items-center text-sm font-extrabold text-slate-800">
                    <input type="checkbox" name="perlu_setrika" value="1" checked class="rounded-lg border-slate-300 text-sky-600 mr-3 w-4 h-4">
                    Layanan Ini Memerlukan Penyetrikaan
                </label>
                <span class="text-xs text-slate-400 block ml-7 mt-1">Jika tidak dicentang (misal cuci sepatu), tahapan pengerjaan akan otomatis melewati penyetrikaan.</span>
            </div>

            <div class="flex justify-end space-x-3 pt-3 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('modalTambahLayanan').classList.add('hidden')" class="px-5 py-3 bg-slate-200 rounded-2xl text-sm font-extrabold text-slate-700">Batal</button>
                <button type="submit" class="px-6 py-3 bg-sky-600 hover:bg-sky-700 text-white rounded-2xl text-sm font-black shadow-lg">
                    Simpan Layanan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Tambah Tarif Baru -->
<div id="modalTambahTarif" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center hidden p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-8 shadow-2xl border border-slate-200 space-y-6">
        <div class="flex items-center justify-between border-b border-slate-100 pb-4">
            <h3 class="font-black text-slate-800 text-lg flex items-center">
                <i class="fa-solid fa-tags text-sky-500 mr-2.5"></i> Tambah Tarif Kecepatan
            </h3>
            <button onclick="document.getElementById('modalTambahTarif').classList.add('hidden')" class="text-slate-400 hover:text-slate-700 p-2"><i class="fa-solid fa-xmark text-lg"></i></button>
        </div>

        <form action="{{ route('admin.tarif.store') }}" method="POST" class="space-y-5">
            @csrf
            <input type="hidden" name="jenis_layanan_id" id="tarifLayananId">

            <div class="space-y-1.5">
                <label class="block text-xs font-extrabold uppercase text-slate-600 tracking-wider">Layanan</label>
                <input type="text" id="tarifNamaLayanan" readonly class="w-full py-3 px-4 text-sm bg-slate-100 rounded-2xl font-black text-slate-700">
            </div>

            <div class="space-y-1.5">
                <label class="block text-xs font-extrabold uppercase text-slate-600 tracking-wider">Tingkat Kecepatan</label>
                <select name="tingkat_kecepatan" required class="w-full py-3 px-4 text-sm bg-slate-50 border border-slate-200 rounded-2xl font-medium">
                    <option value="REGULER">REGULER (Standar 2-3 Hari)</option>
                    <option value="EXPRESS">EXPRESS (1 Hari / 24 Jam)</option>
                    <option value="KILAT">KILAT (Super Cepat 6-8 Jam)</option>
                </select>
            </div>

            <div class="space-y-1.5">
                <label class="block text-xs font-extrabold uppercase text-slate-600 tracking-wider">Harga per Satuan (Rp)</label>
                <input type="number" name="harga_per_satuan" required min="100" placeholder="Contoh: 8000"
                    class="w-full py-3 px-4 text-base bg-slate-50 border border-slate-200 rounded-2xl font-black">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label class="block text-xs font-extrabold uppercase text-slate-600 tracking-wider">Berlaku Mulai</label>
                    <input type="date" name="berlaku_mulai" value="{{ date('Y-m-d') }}" required
                        class="w-full py-3 px-4 text-sm bg-slate-50 border border-slate-200 rounded-2xl font-medium">
                </div>
                <div class="space-y-1.5">
                    <label class="block text-xs font-extrabold uppercase text-slate-600 tracking-wider">Berlaku Sampai (Opsional)</label>
                    <input type="date" name="berlaku_sampai"
                        class="w-full py-3 px-4 text-sm bg-slate-50 border border-slate-200 rounded-2xl font-medium">
                </div>
            </div>

            <div class="flex justify-end space-x-3 pt-3 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('modalTambahTarif').classList.add('hidden')" class="px-5 py-3 bg-slate-200 rounded-2xl text-sm font-extrabold text-slate-700">Batal</button>
                <button type="submit" class="px-6 py-3 bg-sky-600 hover:bg-sky-700 text-white rounded-2xl text-sm font-black shadow-lg">
                    Simpan Tarif
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function openModalTambahTarif(id, nama) {
        document.getElementById('tarifLayananId').value = id;
        document.getElementById('tarifNamaLayanan').value = nama;
        document.getElementById('modalTambahTarif').classList.remove('hidden');
    }
</script>
@endpush
@endsection
