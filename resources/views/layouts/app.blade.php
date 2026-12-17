<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Informasi Laundry CleanWash')</title>
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#f0f9ff',
                            100: '#e0f2fe',
                            200: '#bae6fd',
                            500: '#0284c7',
                            600: '#0369a1',
                            700: '#075985',
                            800: '#0c4a6e',
                        }
                    }
                }
            }
        }
    </script>
    <!-- FontAwesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            letter-spacing: -0.01em;
        }
        @media print {
            .no-print { display: none !important; }
            .print-only { display: block !important; }
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex flex-col selection:bg-sky-500 selection:text-white">

    <!-- Top Navigation Bar -->
    <nav class="bg-white/90 backdrop-blur-md border-b border-slate-200/80 sticky top-0 z-40 no-print shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                
                <!-- Logo & Brand -->
                <div class="flex items-center space-x-4">
                    <a href="{{ route('dashboard') }}" class="flex items-center space-x-3 group">
                        <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-sky-600 via-sky-500 to-indigo-600 flex items-center justify-center text-white shadow-lg shadow-sky-500/25 group-hover:scale-105 transition-transform duration-200">
                            <i class="fa-solid fa-shirt text-xl"></i>
                        </div>
                        <div>
                            <span class="font-extrabold text-2xl text-slate-800 tracking-tight">Clean<span class="text-sky-600">Wash</span></span>
                            <span class="block text-xs text-slate-400 font-bold uppercase tracking-wider">Laundry Management</span>
                        </div>
                    </a>

                    <!-- Role Badge -->
                    @auth
                    <span class="hidden md:inline-flex items-center px-3 py-1 rounded-full text-xs font-bold
                        @if(Auth::user()->role === 'admin') bg-purple-100 text-purple-800 ring-1 ring-purple-200
                        @elseif(Auth::user()->role === 'fo') bg-sky-100 text-sky-800 ring-1 ring-sky-200
                        @elseif(Auth::user()->role === 'produksi') bg-amber-100 text-amber-800 ring-1 ring-amber-200
                        @elseif(Auth::user()->role === 'kurir') bg-emerald-100 text-emerald-800 ring-1 ring-emerald-200
                        @endif">
                        <i class="fa-solid fa-user-shield mr-1.5"></i> {{ strtoupper(Auth::user()->role) }}
                    </span>
                    @endauth
                </div>

                <!-- Nav Links for Desktop -->
                <div class="hidden lg:flex items-center space-x-2">
                    @auth
                        <a href="{{ route('dashboard') }}" class="px-4 py-2.5 rounded-xl text-sm font-bold transition {{ request()->routeIs('dashboard') ? 'bg-sky-50 text-sky-700 shadow-sm' : 'text-slate-600 hover:text-sky-600 hover:bg-slate-100' }}">
                            <i class="fa-solid fa-gauge mr-1.5 text-base"></i> Dashboard
                        </a>

                        @if(Auth::user()->role === 'admin' || Auth::user()->role === 'fo')
                        <a href="{{ route('fo.transaksi.index') }}" class="px-4 py-2.5 rounded-xl text-sm font-bold transition {{ request()->routeIs('fo.transaksi.*') ? 'bg-sky-50 text-sky-700 shadow-sm' : 'text-slate-600 hover:text-sky-600 hover:bg-slate-100' }}">
                            <i class="fa-solid fa-cash-register mr-1.5 text-base"></i> Kasir FO
                        </a>
                        <a href="{{ route('fo.pelanggan.index') }}" class="px-4 py-2.5 rounded-xl text-sm font-bold transition {{ request()->routeIs('fo.pelanggan.*') ? 'bg-sky-50 text-sky-700 shadow-sm' : 'text-slate-600 hover:text-sky-600 hover:bg-slate-100' }}">
                            <i class="fa-solid fa-users mr-1.5 text-base"></i> Pelanggan
                        </a>
                        @endif

                        @if(Auth::user()->role === 'admin' || Auth::user()->role === 'produksi')
                        <a href="{{ route('produksi.index') }}" class="px-4 py-2.5 rounded-xl text-sm font-bold transition {{ request()->routeIs('produksi.*') ? 'bg-sky-50 text-sky-700 shadow-sm' : 'text-slate-600 hover:text-sky-600 hover:bg-slate-100' }}">
                            <i class="fa-solid fa-soap mr-1.5 text-base"></i> Divisi Cuci
                        </a>
                        @endif

                        @if(Auth::user()->role === 'admin' || Auth::user()->role === 'kurir')
                        <a href="{{ route('kurir.index') }}" class="px-4 py-2.5 rounded-xl text-sm font-bold transition {{ request()->routeIs('kurir.*') ? 'bg-sky-50 text-sky-700 shadow-sm' : 'text-slate-600 hover:text-sky-600 hover:bg-slate-100' }}">
                            <i class="fa-solid fa-truck-fast mr-1.5 text-base"></i> Kurir
                        </a>
                        @endif

                        @if(Auth::user()->role === 'admin')
                        <div class="relative" id="menuManajerWrapper">
                            <button type="button" id="btnManajerDropdown" onclick="toggleManajerDropdown(event)" 
                                class="px-4 py-2.5 rounded-xl text-sm font-bold transition flex items-center cursor-pointer {{ request()->routeIs('admin.*') ? 'bg-sky-50 text-sky-700 ring-1 ring-sky-200' : 'text-slate-600 hover:text-sky-600 hover:bg-slate-100' }}">
                                <i class="fa-solid fa-gears mr-1.5 text-base"></i> Manajer <i class="fa-solid fa-chevron-down ml-2 text-xs transition-transform duration-200" id="iconPanahManajer"></i>
                            </button>
                            <!-- Dropdown Statis: Buka & Diam saat diklik, TIDAK hilang saat kursor bergeser -->
                            <div id="dropdownManajerMenu" class="absolute right-0 w-64 mt-2 bg-white border border-slate-200 rounded-2xl shadow-2xl py-3 hidden z-50">
                                <a href="{{ route('admin.layanan.index') }}" class="block px-5 py-3 text-sm font-semibold transition {{ request()->routeIs('admin.layanan.*') ? 'bg-sky-50 text-sky-700 font-extrabold' : 'text-slate-700 hover:bg-slate-50 hover:text-sky-700' }}">
                                    <i class="fa-solid fa-list-check w-5 mr-2 text-slate-400"></i> Layanan & Tarif
                                </a>
                                <a href="{{ route('admin.voucher.index') }}" class="block px-5 py-3 text-sm font-semibold transition {{ request()->routeIs('admin.voucher.*') ? 'bg-sky-50 text-sky-700 font-extrabold' : 'text-slate-700 hover:bg-slate-50 hover:text-sky-700' }}">
                                    <i class="fa-solid fa-ticket w-5 mr-2 text-slate-400"></i> Voucher Diskon
                                </a>
                                <a href="{{ route('admin.kompensasi.index') }}" class="block px-5 py-3 text-sm font-semibold transition {{ request()->routeIs('admin.kompensasi.*') ? 'bg-sky-50 text-sky-700 font-extrabold' : 'text-slate-700 hover:bg-slate-50 hover:text-sky-700' }}">
                                    <i class="fa-solid fa-hand-holding-dollar w-5 mr-2 text-slate-400"></i> Persetujuan Kompensasi
                                </a>
                                <a href="{{ route('admin.petugas.index') }}" class="block px-5 py-3 text-sm font-semibold transition {{ request()->routeIs('admin.petugas.*') ? 'bg-sky-50 text-sky-700 font-extrabold' : 'text-slate-700 hover:bg-slate-50 hover:text-sky-700' }}">
                                    <i class="fa-solid fa-id-badge w-5 mr-2 text-slate-400"></i> Data Petugas
                                </a>
                                <a href="{{ route('admin.laporan.index') }}" class="block px-5 py-3 text-sm font-semibold transition {{ request()->routeIs('admin.laporan.*') ? 'bg-sky-50 text-sky-700 font-extrabold' : 'text-slate-700 hover:bg-slate-50 hover:text-sky-700' }}">
                                    <i class="fa-solid fa-chart-pie w-5 mr-2 text-slate-400"></i> Laporan Rekap
                                </a>
                            </div>
                        </div>
                        @endif
                    @endauth

                    <a href="{{ route('tracking.index') }}" target="_blank" class="px-4 py-2.5 rounded-xl text-sm font-bold text-sky-700 bg-sky-50 hover:bg-sky-100 transition shadow-sm">
                        <i class="fa-solid fa-magnifying-glass mr-1.5 text-sky-600"></i> Lacak Nota
                    </a>
                </div>

                <!-- Right Side Profile & Role Switcher -->
                <div class="flex items-center space-x-4">
                    @auth
                        <!-- 1-Click Role Switcher Demo -->
                        <div class="hidden xl:flex items-center bg-slate-100 p-1.5 rounded-2xl border border-slate-200">
                            <form action="{{ route('switch.role') }}" method="POST" class="flex items-center space-x-1.5">
                                @csrf
                                <span class="text-xs font-bold text-slate-500 px-2.5 flex items-center">
                                    <i class="fa-solid fa-shuffle mr-1.5 text-amber-500"></i> Switch:
                                </span>
                                @foreach(\App\Models\User::all() as $u)
                                    <button type="submit" name="user_id" value="{{ $u->id }}" 
                                        title="{{ $u->name }} ({{ strtoupper($u->role) }})"
                                        class="px-3 py-1.5 text-xs rounded-xl font-bold transition {{ Auth::id() === $u->id ? 'bg-white shadow text-sky-700' : 'text-slate-600 hover:text-slate-900' }}">
                                        {{ explode(' ', $u->name)[0] }} ({{ strtoupper($u->role) }})
                                    </button>
                                @endforeach
                            </form>
                        </div>

                        <!-- User Info & Logout -->
                        <div class="flex items-center space-x-3 pl-3 border-l border-slate-200">
                            <div class="text-right hidden sm:block">
                                <div class="text-sm font-extrabold text-slate-800 leading-tight">{{ Auth::user()->name }}</div>
                                <div class="text-xs font-semibold text-slate-400">{{ Auth::user()->email }}</div>
                            </div>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" title="Logout" class="w-10 h-10 rounded-2xl bg-red-50 text-red-600 hover:bg-red-100 flex items-center justify-center transition shadow-sm">
                                    <i class="fa-solid fa-arrow-right-from-bracket text-sm"></i>
                                </button>
                            </form>
                        </div>
                    @else
                        <a href="{{ route('register') }}" class="px-4 py-2.5 text-sm font-bold rounded-xl text-slate-700 hover:bg-slate-100 transition">
                            Daftar Petugas
                        </a>
                        <a href="{{ route('login') }}" class="px-5 py-2.5 text-sm font-extrabold rounded-xl bg-gradient-to-r from-sky-600 to-indigo-600 hover:from-sky-700 hover:to-indigo-700 text-white shadow-md hover:shadow-lg transition">
                            <i class="fa-solid fa-right-to-bracket mr-1.5"></i> Masuk
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Sub-Navbar Statis Menu Manajer (Selalu Tampil Diam & Tidak Hilang saat Kursor Pindah) -->
    @auth
        @if(Auth::user()->role === 'admin')
        <div class="bg-white border-b border-slate-200/80 no-print py-2.5 px-4 sm:px-6 lg:px-8 shadow-xs">
            <div class="max-w-7xl mx-auto flex items-center justify-between">
                <div class="flex items-center space-x-2 overflow-x-auto py-0.5">
                    <span class="text-xs font-black uppercase tracking-wider text-purple-700 bg-purple-50 px-3 py-1.5 rounded-xl border border-purple-200 mr-2 flex items-center shrink-0">
                        <i class="fa-solid fa-gears mr-1.5"></i> Menu Manajer:
                    </span>
                    <a href="{{ route('admin.layanan.index') }}" class="px-3.5 py-1.5 rounded-xl text-xs sm:text-sm font-bold transition shrink-0 {{ request()->routeIs('admin.layanan.*') ? 'bg-sky-50 text-sky-700 ring-1 ring-sky-200 font-black' : 'text-slate-600 hover:text-sky-600 hover:bg-slate-100' }}">
                        <i class="fa-solid fa-list-check mr-1 text-slate-400"></i> Layanan & Tarif
                    </a>
                    <a href="{{ route('admin.voucher.index') }}" class="px-3.5 py-1.5 rounded-xl text-xs sm:text-sm font-bold transition shrink-0 {{ request()->routeIs('admin.voucher.*') ? 'bg-sky-50 text-sky-700 ring-1 ring-sky-200 font-black' : 'text-slate-600 hover:text-sky-600 hover:bg-slate-100' }}">
                        <i class="fa-solid fa-ticket mr-1 text-slate-400"></i> Voucher Diskon
                    </a>
                    <a href="{{ route('admin.kompensasi.index') }}" class="px-3.5 py-1.5 rounded-xl text-xs sm:text-sm font-bold transition shrink-0 {{ request()->routeIs('admin.kompensasi.*') ? 'bg-sky-50 text-sky-700 ring-1 ring-sky-200 font-black' : 'text-slate-600 hover:text-sky-600 hover:bg-slate-100' }}">
                        <i class="fa-solid fa-hand-holding-dollar mr-1 text-slate-400"></i> Laporan Kompensasi
                    </a>
                    <a href="{{ route('admin.petugas.index') }}" class="px-3.5 py-1.5 rounded-xl text-xs sm:text-sm font-bold transition shrink-0 {{ request()->routeIs('admin.petugas.*') ? 'bg-sky-50 text-sky-700 ring-1 ring-sky-200 font-black' : 'text-slate-600 hover:text-sky-600 hover:bg-slate-100' }}">
                        <i class="fa-solid fa-id-badge mr-1 text-slate-400"></i> Data Petugas
                    </a>
                    <a href="{{ route('admin.laporan.index') }}" class="px-3.5 py-1.5 rounded-xl text-xs sm:text-sm font-bold transition shrink-0 {{ request()->routeIs('admin.laporan.*') ? 'bg-sky-50 text-sky-700 ring-1 ring-sky-200 font-black' : 'text-slate-600 hover:text-sky-600 hover:bg-slate-100' }}">
                        <i class="fa-solid fa-chart-pie mr-1 text-slate-400"></i> Laporan Rekap
                    </a>
                </div>
            </div>
        </div>
        @endif
    @endauth

    <!-- Alert Messages (Spacious & Clean) -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6 w-full no-print">
        @if(session('success'))
            <div class="p-5 mb-4 text-sm sm:text-base text-emerald-900 rounded-2xl bg-emerald-50 border border-emerald-200 flex items-start shadow-sm">
                <div class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center mr-3.5 shrink-0">
                    <i class="fa-solid fa-circle-check text-lg"></i>
                </div>
                <div class="flex-1 font-semibold pt-1">{{ session('success') }}</div>
            </div>
        @endif

        @if(session('error'))
            <div class="p-5 mb-4 text-sm sm:text-base text-rose-900 rounded-2xl bg-rose-50 border border-rose-200 flex items-start shadow-sm">
                <div class="w-8 h-8 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center mr-3.5 shrink-0">
                    <i class="fa-solid fa-circle-exclamation text-lg"></i>
                </div>
                <div class="flex-1 font-semibold pt-1">{{ session('error') }}</div>
            </div>
        @endif

        @if($errors->any())
            <div class="p-5 mb-4 text-sm sm:text-base text-rose-900 rounded-2xl bg-rose-50 border border-rose-200 shadow-sm">
                <div class="font-extrabold flex items-center mb-2 text-rose-800">
                    <i class="fa-solid fa-triangle-exclamation mr-2.5 text-lg"></i> Mohon periksa kesalahan input berikut:
                </div>
                <ul class="list-disc list-inside text-sm space-y-1.5 text-rose-700 pl-2">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    <!-- Main Content Area with Generous Spacing -->
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @yield('content')
    </main>

    <!-- Footer with Comfortable Breathing Room -->
    <footer class="bg-white border-t border-slate-200/80 py-8 mt-16 no-print">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row items-center justify-between text-sm text-slate-500 gap-4">
            <div class="flex items-center space-x-3">
                <span class="font-extrabold text-slate-800 text-base">CleanWash Laundry</span>
                <span class="text-slate-300">&bull;</span>
                <span class="font-medium">UTS Sistem Informasi &mdash; <strong class="text-slate-700">Diva Cantika Putri Hadiono</strong> (243107030121)</span>
            </div>
            <div class="flex items-center space-x-4 text-xs font-semibold">
                <span class="px-2.5 py-1 bg-slate-100 text-slate-600 rounded-lg">D3 Manajemen Informatika 3C</span>
                <span class="text-slate-300">&bull;</span>
                <span>POLINEMA PSDKU Kota Kediri</span>
            </div>
        </div>
    </footer>

    <script>
        function toggleManajerDropdown(e) {
            if (e) {
                e.preventDefault();
                e.stopPropagation();
            }
            const menu = document.getElementById('dropdownManajerMenu');
            const arrow = document.getElementById('iconPanahManajer');
            if (menu) {
                menu.classList.toggle('hidden');
                if (arrow) arrow.classList.toggle('rotate-180');
            }
        }

        // Dropdown statis: hanya tutup jika pengguna mengklik area luar menu (TIDAK hilang saat kursor bergerak)
        document.addEventListener('click', function(e) {
            const wrapper = document.getElementById('menuManajerWrapper');
            const menu = document.getElementById('dropdownManajerMenu');
            const arrow = document.getElementById('iconPanahManajer');
            if (wrapper && menu && !wrapper.contains(e.target)) {
                menu.classList.add('hidden');
                if (arrow) arrow.classList.remove('rotate-180');
            }
        });
    </script>

    @stack('scripts')
</body>
</html>
