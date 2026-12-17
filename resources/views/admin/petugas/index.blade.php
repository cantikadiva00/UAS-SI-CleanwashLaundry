@extends('layouts.app')

@section('title', 'Data Petugas & Peran - CleanWash')

@section('content')
<div class="space-y-8">

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-6">
        <div class="space-y-1">
            <h1 class="text-3xl font-black text-slate-800 tracking-tight">Data Petugas Operasional</h1>
            <p class="text-sm text-slate-500">Pengaturan akun staf CleanWash: Diva Cantika (Admin), Azizah Rahma (FO), Prasetya (Produksi), Jonathan (Kurir)</p>
        </div>

        <button type="button" onclick="document.getElementById('modalTambahPetugas').classList.remove('hidden')"
            class="px-6 py-3.5 bg-gradient-to-r from-sky-600 to-indigo-600 hover:from-sky-700 hover:to-indigo-700 text-white font-extrabold rounded-2xl shadow-lg hover:shadow-xl text-sm flex items-center justify-center transition space-x-2 shrink-0">
            <i class="fa-solid fa-user-plus text-base"></i>
            <span>Tambah Petugas Baru</span>
        </button>
    </div>

    <!-- Tabel Petugas (Roomy Padding & Readable Font) -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-slate-50/80 text-slate-500 uppercase font-extrabold tracking-wider border-b border-slate-200/80 text-xs">
                        <th class="p-5">Nama Petugas</th>
                        <th class="p-5">Email Akun</th>
                        <th class="p-5">No. HP / WA</th>
                        <th class="p-5 text-center">Peran / Role Aktor</th>
                        <th class="p-5 text-center">Status Akun</th>
                        <th class="p-5 text-center">Bergabung</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse($petugas as $p)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="p-5 font-black text-slate-800 text-base flex items-center space-x-3.5">
                                <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-sky-100 to-indigo-100 text-sky-700 flex items-center justify-center font-black text-sm shrink-0">
                                    {{ substr($p->name, 0, 1) }}
                                </div>
                                <span>{{ $p->name }}</span>
                            </td>
                            <td class="p-5 text-slate-600 font-medium">{{ $p->email }}</td>
                            <td class="p-5 text-slate-600 font-semibold">{{ $p->no_telp ?? '-' }}</td>
                            <td class="p-5 text-center whitespace-nowrap">
                                <span class="px-3.5 py-1.5 rounded-full text-xs font-black uppercase
                                    @if($p->role === 'admin') bg-purple-100 text-purple-800
                                    @elseif($p->role === 'fo') bg-sky-100 text-sky-800
                                    @elseif($p->role === 'produksi') bg-amber-100 text-amber-800
                                    @elseif($p->role === 'kurir') bg-emerald-100 text-emerald-800
                                    @endif">
                                    {{ $p->role }}
                                </span>
                            </td>
                            <td class="p-5 text-center">
                                <span class="px-3 py-1 rounded-full text-xs font-extrabold {{ $p->is_active ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
                                    {{ $p->is_active ? 'Aktif' : 'Non-aktif' }}
                                </span>
                            </td>
                            <td class="p-5 text-center text-slate-400 font-medium">
                                {{ $p->created_at->format('d/m/Y') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-12 text-center text-sm text-slate-400">Belum ada petugas terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-6 border-t border-slate-100">
            {{ $petugas->links() }}
        </div>
    </div>

</div>

<!-- Modal Tambah Petugas -->
<div id="modalTambahPetugas" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center hidden p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-8 shadow-2xl border border-slate-200 space-y-6">
        <div class="flex items-center justify-between border-b border-slate-100 pb-4">
            <h3 class="font-black text-slate-800 text-lg flex items-center">
                <i class="fa-solid fa-user-shield text-sky-500 mr-2.5"></i> Tambah Petugas Baru
            </h3>
            <button onclick="document.getElementById('modalTambahPetugas').classList.add('hidden')" class="text-slate-400 hover:text-slate-700 p-2"><i class="fa-solid fa-xmark text-lg"></i></button>
        </div>

        <form action="{{ route('admin.petugas.store') }}" method="POST" class="space-y-5">
            @csrf
            <div class="space-y-1.5">
                <label class="block text-xs font-extrabold uppercase text-slate-600 tracking-wider">Nama Lengkap Petugas</label>
                <input type="text" name="name" required placeholder="Contoh: Azizah Rahma / Prasetya"
                    class="w-full py-3 px-4 text-sm bg-slate-50 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-sky-500 focus:outline-none font-medium">
            </div>

            <div class="space-y-1.5">
                <label class="block text-xs font-extrabold uppercase text-slate-600 tracking-wider">Email Akun</label>
                <input type="email" name="email" required placeholder="nama@cleanwash.com"
                    class="w-full py-3 px-4 text-sm bg-slate-50 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-sky-500 focus:outline-none font-medium">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label class="block text-xs font-extrabold uppercase text-slate-600 tracking-wider">Peran (Role)</label>
                    <select name="role" required class="w-full py-3 px-4 text-sm bg-slate-50 border border-slate-200 rounded-2xl font-medium">
                        <option value="fo">Front Office (Kasir)</option>
                        <option value="produksi">Petugas Produksi (Cuci)</option>
                        <option value="kurir">Kurir Antar-Jemput</option>
                        <option value="admin">Admin / Manajer</option>
                    </select>
                </div>

                <div class="space-y-1.5">
                    <label class="block text-xs font-extrabold uppercase text-slate-600 tracking-wider">No. Handphone</label>
                    <input type="text" name="no_telp" placeholder="08xxxxxxxx"
                        class="w-full py-3 px-4 text-sm bg-slate-50 border border-slate-200 rounded-2xl font-medium">
                </div>
            </div>

            <div class="space-y-1.5">
                <label class="block text-xs font-extrabold uppercase text-slate-600 tracking-wider">Password Awal</label>
                <input type="password" name="password" required minlength="6" value="password"
                    class="w-full py-3 px-4 text-sm bg-slate-50 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-sky-500 focus:outline-none font-medium">
                <span class="text-xs text-slate-400 block">Default: password (petugas dapat mengubahnya secara berkala).</span>
            </div>

            <div class="flex justify-end space-x-3 pt-3 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('modalTambahPetugas').classList.add('hidden')" class="px-5 py-3 bg-slate-200 rounded-2xl text-sm font-extrabold text-slate-700">Batal</button>
                <button type="submit" class="px-6 py-3 bg-sky-600 hover:bg-sky-700 text-white rounded-2xl text-sm font-black shadow-lg">
                    Daftarkan Petugas
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
