<div class="min-h-screen bg-slate-50">
    @if($successMsg)
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm rounded-xl px-4 py-3 mb-5 flex items-center gap-2">
            <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
            {{ $successMsg }}
        </div>
    @endif
    

    {{-- Filter Periode --}}
    <div class="bg-white/90 backdrop-blur-xl rounded-3xl border border-slate-100 shadow-lg shadow-slate-200/40 p-4 mb-6">
        <div class="flex items-center gap-3 flex-wrap">
            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Periode:</span>

            {{-- Tab Filter --}}
            <div class="flex bg-slate-100 rounded-xl p-1 gap-1">
                <button wire:click="$set('periodeTab', 'harian')"
                    class="px-4 py-1.5 rounded-lg text-xs font-semibold transition-all {{ ($periodeTab ?? 'bulanan') === 'harian' ? 'bg-white text-blue-600 shadow-sm' : 'text-slate-500 hover:text-slate-700' }}">
                    Hari Ini
                </button>
                <button wire:click="$set('periodeTab', 'mingguan')"
                    class="px-4 py-1.5 rounded-lg text-xs font-semibold transition-all {{ ($periodeTab ?? 'bulanan') === 'mingguan' ? 'bg-white text-blue-600 shadow-sm' : 'text-slate-500 hover:text-slate-700' }}">
                    Minggu Ini
                </button>
                <button wire:click="$set('periodeTab', 'bulanan')"
                    class="px-4 py-1.5 rounded-lg text-xs font-semibold transition-all {{ ($periodeTab ?? 'bulanan') === 'bulanan' ? 'bg-white text-blue-600 shadow-sm' : 'text-slate-500 hover:text-slate-700' }}">
                    Bulanan
                </button>
            </div>

            {{-- Filter Bulan & Tahun hanya muncul saat tab bulanan --}}
            @if(($periodeTab ?? 'bulanan') === 'bulanan')
                <select wire:model.live="filterBulan"
                    class="px-3 py-2 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @foreach($bulanList as $num => $nama)
                        <option value="{{ $num }}">{{ $nama }}</option>
                    @endforeach
                </select>
                <select wire:model.live="filterTahun"
                    class="px-3 py-2 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @foreach($tahunList as $tahun)
                        <option value="{{ $tahun }}">{{ $tahun }}</option>
                    @endforeach
                </select>
            @endif

            {{-- Label periode aktif --}}
            <div class="ml-auto">
                @if(($periodeTab ?? 'bulanan') === 'harian')
                    <span class="text-xs text-slate-400">{{ now()->translatedFormat('l, d F Y') }}</span>
                @elseif(($periodeTab ?? 'bulanan') === 'mingguan')
                    <span class="text-xs text-slate-400">{{ now()->startOfWeek()->format('d/m') }} — {{ now()->endOfWeek()->format('d/m/Y') }}</span>
                @else
                    <span class="text-xs text-slate-400">{{ \Carbon\Carbon::create()->month($filterBulan)->translatedFormat('F') }} {{ $filterTahun }}</span>
                @endif
            </div>
        </div>
    </div>

    {{-- Ringkasan Total --}}
    <div class="grid grid-cols-3 gap-4 mb-6">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
            <p class="text-xs font-medium text-slate-400 mb-1">Total Omzet</p>
            <p class="text-xl font-bold text-slate-800">Rp {{ number_format($dataKaryawan->sum('omzet'), 0, ',', '.') }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
            <p class="text-xs font-medium text-slate-400 mb-1">Total Komisi Keluar</p>
            <p class="text-xl font-bold text-emerald-600">Rp {{ number_format($dataKaryawan->sum('komisi'), 0, ',', '.') }}</p>
        </div>
        <div class="bg-gradient-to-br from-blue-600 to-blue-700 rounded-2xl shadow-md p-5">
            <p class="text-xs font-medium text-blue-200 mb-1">Total Setoran Masuk</p>
            <p class="text-xl font-bold text-white">Rp {{ number_format($dataKaryawan->sum('setoran'), 0, ',', '.') }}</p>
        </div>
    </div>

    {{-- Card per Karyawan --}}
    <div class="space-y-4">
        @forelse($dataKaryawan as $d)
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                {{-- Header Karyawan --}}
                <div class="px-6 py-4 flex items-center justify-between border-b border-slate-100">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center text-sm font-bold
                            {{ $d['user']->role === 'kurir' ? 'bg-blue-100 text-blue-700' : 'bg-emerald-100 text-emerald-700' }}">
                            {{ strtoupper(substr($d['user']->name, 0, 2)) }}
                        </div>
                        <div>
                            <p class="font-semibold text-slate-800">{{ $d['user']->name }}</p>
                            <div class="flex items-center gap-2 mt-0.5">
                                <span class="text-xs px-2 py-0.5 rounded-full font-medium
                                    {{ $d['user']->role === 'kurir' ? 'bg-blue-100 text-blue-600' : 'bg-emerald-100 text-emerald-600' }}">
                                    {{ ucfirst($d['user']->role) }}
                                </span>
                                <span class="text-xs text-slate-400">{{ $d['total_trans'] }} transaksi</span>
                            </div>
                        </div>
                    </div>

                    {{-- Jumlah Setoran --}}
                    <div class="text-right">
                        <p class="text-xs text-slate-400 mb-0.5">Harus Setor</p>
                        <p class="text-2xl font-bold text-blue-600">Rp {{ number_format($d['setoran'], 0, ',', '.') }}</p>
                        <p class="text-xs text-slate-400 mt-0.5">Omzet − Komisi − Talangan</p>
                    </div>
                </div>

                {{-- Statistik --}}
                <div class="grid grid-cols-2 md:grid-cols-4 gap-0 divide-x divide-slate-100">
                    <div class="px-5 py-4">
                        <p class="text-xs text-slate-400 mb-1">Omzet</p>
                        <p class="text-base font-bold text-slate-800">Rp {{ number_format($d['omzet'], 0, ',', '.') }}</p>
                    </div>
                    <div class="px-5 py-4">
                        <p class="text-xs text-slate-400 mb-1">Komisi</p>
                        <p class="text-base font-bold text-emerald-600">Rp {{ number_format($d['komisi'], 0, ',', '.') }}</p>
                    </div>
                    <div class="px-5 py-4">
                        <p class="text-xs text-slate-400 mb-1">Talangan</p>
                        <p class="text-base font-bold text-amber-600">Rp {{ number_format($d['talangan'], 0, ',', '.') }}</p>
                    </div>
                    <div class="px-5 py-4">
                        <p class="text-xs text-slate-400 mb-1">
                            @if($d['user']->role === 'produksi')
                                Total Gaji (+ Rp 150.000 pokok)
                            @else
                                Total Gaji
                            @endif
                        </p>
                        <p class="text-base font-bold text-purple-600">Rp {{ number_format($d['total_gaji'], 0, ',', '.') }}</p>
                    </div>
                </div>

                {{-- Input --}}
                <div class="px-5 py-3 bg-slate-50 border-t border-slate-100 flex items-center justify-between gap-4">
                    
                    <button wire:click="lihatDetail({{ $d['user']->id }})"
                        class="flex items-center gap-1.5 px-4 py-1.5 bg-blue-50 hover:bg-blue-100 text-blue-600 text-xs font-semibold rounded-lg transition">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                        Lihat Detail
                    </button>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center">
                <svg class="w-12 h-12 text-slate-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                <p class="text-slate-400 text-sm">Tidak ada data karyawan</p>
            </div>
        @endforelse
    </div>

    {{-- Keterangan Rumus --}}
    <div class="bg-blue-50 border border-blue-200 rounded-2xl p-4 mt-5">
        <p class="text-xs font-semibold text-blue-700 mb-2">Keterangan Rumus</p>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-xs text-slate-600">
            <div class="bg-white rounded-xl p-3 border border-blue-100">
                <p class="font-semibold text-blue-700 mb-1">Kurir</p>
                <p>Setoran = Omzet − Komisi − Talangan</p>
                <p class="mt-1">Total Gaji = Komisi </p>
            </div>
            <div class="bg-white rounded-xl p-3 border border-blue-100">
                <p class="font-semibold text-emerald-700 mb-1">Produksi</p>
                <p>Setoran = Omzet − Komisi − Talangan</p>
                <p class="mt-1">Total Gaji = Rp 150.000 + Komisi </p>
            </div>
        </div>
    </div>

    {{-- Modal Detail --}}
    @if($detailUserId && $detailUser)
        <div class="fixed inset-0 bg-black/40 flex items-center justify-center z-50 p-4">
            <div class="bg-white rounded-2xl shadow-xl w-full max-w-2xl max-h-[85vh] flex flex-col">
                {{-- Header --}}
                <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h3 class="text-base font-semibold text-slate-800">{{ $detailUser->name }}</h3>
                        <p class="text-xs text-slate-400 mt-0.5 capitalize">
                            {{ $detailUser->role }} ·
                            @if(($periodeTab ?? 'bulanan') === 'harian')
                                {{ now()->translatedFormat('d F Y') }}
                            @elseif(($periodeTab ?? 'bulanan') === 'mingguan')
                                Minggu ini
                            @else
                                {{ \Carbon\Carbon::create()->month($filterBulan)->translatedFormat('F') }} {{ $filterTahun }}
                            @endif
                        </p>
                    </div>
                    <button wire:click="tutupDetail" class="p-2 hover:bg-slate-100 rounded-xl transition">
                        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                {{-- Tab --}}
                <div class="px-6 pt-4 border-b border-slate-100">
                    <div class="flex gap-1">
                        <button wire:click="$set('detailTab', 'penjualan')"
                            class="px-4 py-2 text-xs font-semibold rounded-t-lg border-b-2 transition-all
                            {{ $detailTab === 'penjualan' ? 'border-blue-600 text-blue-600 bg-blue-50' : 'border-transparent text-slate-500 hover:text-slate-700' }}">
                            Penjualan
                            <span class="ml-1 bg-blue-100 text-blue-600 px-1.5 py-0.5 rounded-full text-xs">
                                {{ $detailData->count() }}
                            </span>
                        </button>
                        <button wire:click="$set('detailTab', 'talangan')"
                            class="px-4 py-2 text-xs font-semibold rounded-t-lg border-b-2 transition-all
                            {{ $detailTab === 'talangan' ? 'border-amber-500 text-amber-600 bg-amber-50' : 'border-transparent text-slate-500 hover:text-slate-700' }}">
                            Talangan
                            <span class="ml-1 bg-amber-100 text-amber-600 px-1.5 py-0.5 rounded-full text-xs">
                                {{ $detailTalangan->count() }}
                            </span>
                        </button>
                    </div>
                </div>

                {{-- Konten --}}
                <div class="overflow-y-auto flex-1 p-6">

                    {{-- Tab Penjualan --}}
                    @if($detailTab === 'penjualan')
                        @if($detailData->isEmpty())
                            <div class="text-center py-8">
                                <svg class="w-10 h-10 text-slate-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                <p class="text-sm text-slate-400">Tidak ada transaksi pada periode ini</p>
                            </div>
                        @else
                            <table class="w-full text-sm">
                                <thead>
                                    <tr class="bg-slate-50 border-b border-slate-200">
                                        <th class="text-left px-4 py-3 font-semibold text-xs text-slate-500 uppercase">Produk</th>
                                        <th class="text-center px-4 py-3 font-semibold text-xs text-slate-500 uppercase">Qty</th>
                                        <th class="text-right px-4 py-3 font-semibold text-xs text-slate-500 uppercase">Omzet</th>
                                        <th class="text-right px-4 py-3 font-semibold text-xs text-slate-500 uppercase">Komisi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @foreach($detailData as $produkNama => $d)
                                        <tr class="hover:bg-slate-50">
                                            <td class="px-4 py-3 font-medium text-slate-700">{{ $produkNama }}</td>
                                            <td class="px-4 py-3 text-center text-slate-600">{{ $d['qty'] }}</td>
                                            <td class="px-4 py-3 text-right text-slate-700">Rp {{ number_format($d['omzet'], 0, ',', '.') }}</td>
                                            <td class="px-4 py-3 text-right text-emerald-600 font-medium">Rp {{ number_format($d['komisi'], 0, ',', '.') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr class="bg-slate-50 border-t-2 border-slate-200">
                                        <td class="px-4 py-3 font-bold text-slate-700">Total</td>
                                        <td class="px-4 py-3 text-center font-bold text-slate-700">{{ $detailData->sum('qty') }}</td>
                                        <td class="px-4 py-3 text-right font-bold text-slate-700">Rp {{ number_format($detailData->sum('omzet'), 0, ',', '.') }}</td>
                                        <td class="px-4 py-3 text-right font-bold text-emerald-600">Rp {{ number_format($detailData->sum('komisi'), 0, ',', '.') }}</td>
                                    </tr>
                                </tfoot>
                            </table>
                        @endif
                    @endif

                    {{-- Tab Talangan --}}
                    @if($detailTab === 'talangan')
                        @if($detailTalangan->isEmpty())
                            <div class="text-center py-8">
                                <svg class="w-10 h-10 text-slate-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2z"/></svg>
                                <p class="text-sm text-slate-400">Tidak ada talangan pada periode ini</p>
                            </div>
                        @else
                            <table class="w-full text-sm">
                                <thead>
                                    <tr class="bg-slate-50 border-b border-slate-200">
                                        <th class="text-left px-4 py-3 font-semibold text-xs text-slate-500 uppercase">Tanggal</th>
                                        <th class="text-left px-4 py-3 font-semibold text-xs text-slate-500 uppercase">Keterangan</th>
                                        <th class="text-right px-4 py-3 font-semibold text-xs text-slate-500 uppercase">Nominal</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @foreach($detailTalangan as $t)
                                        <tr class="hover:bg-slate-50">
                                            <td class="px-4 py-3 text-slate-500 text-xs whitespace-nowrap">
                                                {{ \Carbon\Carbon::parse($t->tanggal)->format('d/m/Y') }}
                                            </td>
                                            <td class="px-4 py-3 text-slate-700">{{ $t->keterangan }}</td>
                                            <td class="px-4 py-3 text-right font-semibold text-amber-600">
                                                Rp {{ number_format($t->nominal, 0, ',', '.') }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr class="bg-amber-50 border-t-2 border-amber-200">
                                        <td colspan="2" class="px-4 py-3 font-bold text-slate-700">Total Talangan</td>
                                        <td class="px-4 py-3 text-right font-bold text-amber-600">
                                            Rp {{ number_format($detailTalangan->sum('nominal'), 0, ',', '.') }}
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        @endif
                    @endif
                </div>

                <div class="px-6 py-4 border-t border-slate-100 flex justify-end">
                    <button wire:click="tutupDetail"
                        class="px-5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium rounded-xl transition">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>