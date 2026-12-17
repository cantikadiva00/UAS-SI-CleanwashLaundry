@extends('layouts.app')

@section('title', 'Persetujuan Laporan Kompensasi - CleanWash')

@section('content')
<div class="space-y-8">

    <!-- Header Section -->
    <div class="space-y-1">
        <h1 class="text-3xl font-black text-slate-800 tracking-tight">Persetujuan Kompensasi Kerusakan & Kehilangan</h1>
        <p class="text-sm text-slate-500">Skenario UC-03: Peninjauan insiden dari divisi produksi dan penetapan nilai ganti rugi oleh Manajer (Diva Cantika)</p>
    </div>

    <!-- Tabel Laporan Kompensasi (Roomy Padding & Readable Font) -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-slate-50/80 text-slate-500 uppercase font-extrabold tracking-wider border-b border-slate-200/80 text-xs">
                        <th class="p-5">Tanggal & Nota</th>
                        <th class="p-5">Pelanggan</th>
                        <th class="p-5">Jenis & Deskripsi Insiden</th>
                        <th class="p-5">Pelapor (Produksi)</th>
                        <th class="p-5">Nilai Kompensasi</th>
                        <th class="p-5 text-center">Status Keputusan</th>
                        <th class="p-5 text-center">Tindakan Manajer</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse($laporan as $lap)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="p-5">
                                <a href="{{ route('fo.transaksi.show', $lap->transaksi->id) }}" class="font-mono font-black text-base text-sky-600 hover:underline">
                                    {{ $lap->transaksi->nomor_nota }}
                                </a>
                                <span class="block text-xs text-slate-400 mt-1">
                                    {{ \Carbon\Carbon::parse($lap->tanggal_laporan)->isoFormat('D MMM Y') }}
                                </span>
                            </td>
                            <td class="p-5">
                                <div class="font-black text-slate-800 text-base">{{ $lap->transaksi->pelanggan->nama }}</div>
                                <div class="text-xs text-slate-400 font-medium">{{ $lap->transaksi->pelanggan->no_telp }}</div>
                            </td>
                            <td class="p-5 max-w-sm space-y-1.5">
                                <span class="inline-block px-3 py-1 rounded-full text-xs font-black
                                    {{ $lap->jenis === 'RUSAK' ? 'bg-amber-100 text-amber-800' : 'bg-rose-100 text-rose-800' }}">
                                    {{ $lap->jenis }}
                                </span>
                                <p class="text-slate-700 text-sm leading-relaxed">{{ $lap->deskripsi }}</p>
                                @if($lap->catatan_manajer)
                                    <div class="mt-2 text-xs text-slate-600 bg-slate-50 p-2.5 rounded-xl border border-slate-100">
                                        <span class="font-extrabold text-slate-800">Catatan Manajer:</span> {{ $lap->catatan_manajer }}
                                    </div>
                                @endif
                            </td>
                            <td class="p-5 text-slate-600 font-semibold">
                                {{ $lap->pelapor ? $lap->pelapor->name : 'Prasetya (Produksi)' }}
                            </td>
                            <td class="p-5 font-black text-slate-900 text-base">
                                Rp {{ number_format($lap->nilai_kompensasi, 0, ',', '.') }}
                            </td>
                            <td class="p-5 text-center whitespace-nowrap">
                                <span class="px-3.5 py-1.5 rounded-full text-xs font-black
                                    @if($lap->status_persetujuan === 'DISETUJUI') bg-emerald-100 text-emerald-800
                                    @elseif($lap->status_persetujuan === 'DITOLAK') bg-rose-100 text-rose-800
                                    @else bg-amber-100 text-amber-800 @endif">
                                    {{ $lap->status_persetujuan }}
                                </span>
                            </td>
                            <td class="p-5 text-center whitespace-nowrap">
                                <button type="button" onclick="openModalApprove({{ $lap->id }}, '{{ $lap->transaksi->nomor_nota }}', '{{ $lap->jenis }}', {{ $lap->nilai_kompensasi }}, '{{ addslashes($lap->catatan_manajer ?? '') }}')"
                                    class="px-4 py-2.5 bg-slate-800 hover:bg-slate-700 text-white font-extrabold rounded-xl text-xs transition shadow-sm">
                                    <i class="fa-solid fa-gavel mr-1.5"></i> Tinjau & Putuskan
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-12 text-center text-sm text-slate-400">Belum ada laporan kerusakan atau kehilangan pakaian.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-6 border-t border-slate-100">
            {{ $laporan->links() }}
        </div>
    </div>

</div>

<!-- Modal Approval Kompensasi -->
<div id="modalApprove" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center hidden p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-8 shadow-2xl border border-slate-200 space-y-6">
        <div class="flex items-center justify-between border-b border-slate-100 pb-4">
            <h3 class="font-black text-slate-800 text-lg flex items-center">
                <i class="fa-solid fa-gavel text-amber-500 mr-2.5"></i>
                Keputusan Kompensasi Manajer
            </h3>
            <button onclick="document.getElementById('modalApprove').classList.add('hidden')" class="text-slate-400 hover:text-slate-700 p-2"><i class="fa-solid fa-xmark text-lg"></i></button>
        </div>

        <form id="formApprove" method="POST" class="space-y-5">
            @csrf

            <div class="p-4 rounded-2xl bg-slate-50 text-sm space-y-1">
                <div>Nota Transaksi: <strong id="apprNota" class="font-mono font-black text-sky-700 text-base"></strong></div>
                <div>Jenis Insiden: <strong id="apprJenis" class="font-black text-slate-800"></strong></div>
            </div>

            <div class="space-y-1.5">
                <label class="block text-xs font-extrabold uppercase text-slate-600 tracking-wider">Keputusan Manajer</label>
                <select name="status_persetujuan" required class="w-full py-3 px-4 text-sm bg-slate-50 border border-slate-200 rounded-2xl font-medium">
                    <option value="DISETUJUI">DISETUJUI (Kompensasi diberikan)</option>
                    <option value="DITOLAK">DITOLAK (Tidak memenuhi kebijakan)</option>
                </select>
            </div>

            <div class="space-y-1.5">
                <label class="block text-xs font-extrabold uppercase text-slate-600 tracking-wider">Nilai Kompensasi Ganti Rugi (Rp)</label>
                <input type="number" name="nilai_kompensasi" id="apprNilai" min="0" required
                    class="w-full py-3 px-4 text-base bg-slate-50 border border-slate-200 rounded-2xl font-black">
                <span class="text-xs text-slate-400 block">Jika disetujui, nilai kompensasi ini otomatis memotong sisa tagihan transaksi pelanggan terkait.</span>
            </div>

            <div class="space-y-1.5">
                <label class="block text-xs font-extrabold uppercase text-slate-600 tracking-wider">Catatan Pertimbangan Kebijakan</label>
                <textarea name="catatan_manajer" id="apprCatatan" rows="3" placeholder="Alasan penetapan ganti rugi atau pertimbangan manajer..."
                    class="w-full py-3 px-4 text-sm bg-slate-50 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-sky-500 focus:outline-none font-medium"></textarea>
            </div>

            <div class="flex justify-end space-x-3 pt-3 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('modalApprove').classList.add('hidden')" class="px-5 py-3 bg-slate-200 rounded-2xl text-sm font-extrabold text-slate-700">Batal</button>
                <button type="submit" class="px-6 py-3 bg-slate-800 hover:bg-slate-700 text-white rounded-2xl text-sm font-black shadow-lg">
                    Simpan Keputusan Manajer
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function openModalApprove(id, nota, jenis, nilai, catatan) {
        document.getElementById('apprNota').textContent = nota;
        document.getElementById('apprJenis').textContent = jenis;
        document.getElementById('apprNilai').value = nilai;
        document.getElementById('apprCatatan').value = catatan || '';
        document.getElementById('formApprove').setAttribute('action', `/admin/kompensasi/${id}/approve`);
        document.getElementById('modalApprove').classList.remove('hidden');
    }
</script>
@endpush
@endsection
