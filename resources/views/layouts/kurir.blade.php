<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') — Budi Water</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-slate-50 min-h-screen">

<div class="flex min-h-screen">

    {{-- ===== SIDEBAR DESKTOP ===== --}}
    <aside class="hidden lg:flex w-64 bg-white border-r border-slate-200 flex-col fixed h-full z-30 shadow-sm">
        <div class="p-5 border-b border-slate-100">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-gradient-to-br from-green-500 to-emerald-600 rounded-xl flex items-center justify-center shadow">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                </div>
                <div>
                    <div class="text-sm font-bold text-slate-800">Budi Water</div>
                    <div class="text-xs text-emerald-600 font-medium capitalize">{{ Auth::user()->role }}</div>
                </div>
            </div>
        </div>

        <nav class="flex-1 p-4 space-y-0.5">
            <a href="{{ route('kurir.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('kurir.dashboard') ? 'bg-emerald-600 text-white shadow-md' : 'text-slate-600 hover:bg-slate-50' }}">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                Dashboard
            </a>
            <a href="{{ route('kurir.input-penjualan') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('kurir.input-penjualan') ? 'bg-emerald-600 text-white shadow-md' : 'text-slate-600 hover:bg-slate-50' }}">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Input Penjualan
            </a>
            <a href="{{ route('kurir.talangan') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('kurir.talangan') ? 'bg-emerald-600 text-white shadow-md' : 'text-slate-600 hover:bg-slate-50' }}">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2z"/></svg>
                Talangan
            </a>
            <a href="{{ route('kurir.laporan') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('kurir.laporan') ? 'bg-emerald-600 text-white shadow-md' : 'text-slate-600 hover:bg-slate-50' }}">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Laporan Gaji
            </a>
        </nav>

        <div class="p-4 border-t border-slate-100">
            <div class="flex items-center gap-3 px-3 py-2 mb-2">
                <div class="w-8 h-8 bg-emerald-100 rounded-full flex items-center justify-center">
                    <span class="text-emerald-700 font-semibold text-xs">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                </div>
                <div>
                    <p class="text-xs font-semibold text-slate-700">{{ Auth::user()->name }}</p>
                    <p class="text-xs text-slate-400 capitalize">{{ Auth::user()->role }}</p>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center gap-2 px-3 py-2 rounded-xl text-sm text-red-500 hover:bg-red-50 transition-all font-medium">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    {{-- ===== MAIN CONTENT ===== --}}
    <div class="flex-1 lg:ml-64 flex flex-col min-h-screen pb-20 lg:pb-0">

        {{-- Topbar --}}
        <header class="bg-white border-b border-slate-200 px-4 lg:px-6 py-3 flex items-center justify-between sticky top-0 z-20 shadow-sm">
            <div class="flex items-center gap-3">
                <div class="flex lg:hidden items-center gap-2">
                    <div class="w-7 h-7 bg-emerald-600 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    </div>
                    <span class="text-sm font-bold text-slate-800">Budi Water</span>
                </div>
                <div class="hidden lg:block">
                    <h1 class="text-base font-semibold text-slate-800">@yield('title', 'Dashboard')</h1>
                    <p class="text-xs text-slate-400 mt-0.5">@yield('subtitle', 'Budi Water')</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <div class="text-right hidden sm:block">
                    <p class="text-xs font-medium text-slate-700" id="jam-sekarang"></p>
                    <p class="text-xs text-slate-400" id="tanggal-sekarang"></p>
                </div>
                <div class="w-8 h-8 bg-emerald-600 rounded-full flex items-center justify-center">
                    <span class="text-white font-semibold text-xs">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                </div>
            </div>
        </header>

        {{-- Page title mobile --}}
        <div class="lg:hidden px-4 pt-4 pb-1">
            <h1 class="text-base font-semibold text-slate-800">@yield('title', 'Dashboard')</h1>
        </div>

        <main class="flex-1 p-4 lg:p-6">
            @yield('content')
        </main>
    </div>
</div>

{{-- ===== BOTTOM NAV MOBILE ===== --}}
<nav class="lg:hidden fixed bottom-0 left-0 right-0 bg-white border-t border-slate-200 z-40 shadow-lg">
    <div class="flex items-center justify-around px-2 py-1">
        <a href="{{ route('kurir.dashboard') }}"
            class="flex flex-col items-center gap-0.5 px-3 py-2 rounded-xl transition-all {{ request()->routeIs('kurir.dashboard') ? 'text-emerald-600' : 'text-slate-400' }}">
            <svg class="w-5 h-5" fill="{{ request()->routeIs('kurir.dashboard') ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
            <span class="text-xs font-medium">Home</span>
        </a>

        <a href="{{ route('kurir.input-penjualan') }}"
            class="flex flex-col items-center gap-0.5 px-3 py-2 transition-all {{ request()->routeIs('kurir.input-penjualan') ? 'text-emerald-600' : 'text-slate-400' }}">
            <div class="w-10 h-10 bg-emerald-600 rounded-full flex items-center justify-center shadow-md -mt-5 border-2 border-white">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
            </div>
            <span class="text-xs font-medium mt-0.5">Jual</span>
        </a>

        <a href="{{ route('kurir.talangan') }}"
            class="flex flex-col items-center gap-0.5 px-3 py-2 rounded-xl transition-all {{ request()->routeIs('kurir.talangan') ? 'text-emerald-600' : 'text-slate-400' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2z"/></svg>
            <span class="text-xs font-medium">Talangan</span>
        </a>

        <a href="{{ route('kurir.laporan') }}"
            class="flex flex-col items-center gap-0.5 px-3 py-2 rounded-xl transition-all {{ request()->routeIs('kurir.laporan') ? 'text-emerald-600' : 'text-slate-400' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            <span class="text-xs font-medium">Laporan</span>
        </a>

        <button onclick="toggleMoreMenuKurir()"
            class="flex flex-col items-center gap-0.5 px-3 py-2 rounded-xl transition-all text-slate-400">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            <span class="text-xs font-medium">Akun</span>
        </button>
    </div>
</nav>

{{-- Akun Drawer --}}
<div id="more-menu-overlay-kurir" onclick="toggleMoreMenuKurir()"
    class="lg:hidden hidden fixed inset-0 bg-black/40 z-40"></div>
<div id="more-menu-kurir"
    class="lg:hidden fixed bottom-0 left-0 right-0 bg-white rounded-t-2xl z-50 shadow-xl transform translate-y-full transition-transform duration-300 ease-in-out">
    <div class="w-10 h-1 bg-slate-200 rounded-full mx-auto mt-3 mb-4"></div>
    <div class="px-4 pb-8">
        <div class="flex items-center gap-3 p-4 bg-emerald-50 rounded-2xl mb-4">
            <div class="w-10 h-10 bg-emerald-600 rounded-full flex items-center justify-center">
                <span class="text-white font-bold">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
            </div>
            <div>
                <p class="font-semibold text-slate-800">{{ Auth::user()->name }}</p>
                <p class="text-xs text-slate-500 capitalize">{{ Auth::user()->role }}</p>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-red-500 hover:bg-red-50 font-medium">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                Keluar
            </button>
        </form>
    </div>
</div>

<script>


function toggleMoreMenuKurir() {
    const menu    = document.getElementById('more-menu-kurir');
    const overlay = document.getElementById('more-menu-overlay-kurir');
    const isOpen  = !menu.classList.contains('translate-y-full');
    if (isOpen) {
        menu.classList.add('translate-y-full');
        overlay.classList.add('hidden');
    } else {
        menu.classList.remove('translate-y-full');
        overlay.classList.remove('hidden');
    }
}
</script>

@livewireScripts
</body>
</html>