<div>
    {{-- Filter Periode --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 mb-6">
        <div class="flex items-center gap-3 flex-wrap">
            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Periode:</span>

            <div class="flex bg-slate-100 rounded-xl p-1 gap-1">
                <button wire:click="$set('periodeTab', 'harian')"
                    class="px-4 py-1.5 rounded-lg text-xs font-semibold transition-all {{ $periodeTab === 'harian' ? 'bg-white text-blue-600 shadow-sm' : 'text-slate-500 hover:text-slate-700' }}">
                    Harian
                </button>
                <button wire:click="$set('periodeTab', 'mingguan')"
                    class="px-4 py-1.5 rounded-lg text-xs font-semibold transition-all {{ $periodeTab === 'mingguan' ? 'bg-white text-blue-600 shadow-sm' : 'text-slate-500 hover:text-slate-700' }}">
                    Mingguan
                </button>
                <button wire:click="$set('periodeTab', 'bulanan')"
                    class="px-4 py-1.5 rounded-lg text-xs font-semibold transition-all {{ $periodeTab === 'bulanan' ? 'bg-white text-blue-600 shadow-sm' : 'text-slate-500 hover:text-slate-700' }}">
                    Bulanan
                </button>
            </div>

            @if($periodeTab === 'harian')
                <input type="date" wire:model.live="filterTanggal"
                    class="px-3 py-2 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            @elseif($periodeTab === 'mingguan')
                <input type="week" wire:model.live="filterMinggu"
                    class="px-3 py-2 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            @else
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

            <span class="ml-auto text-xs text-slate-400">
                {{ \Carbon\Carbon::parse($dari)->format('d/m/Y') }}
                @if($dari !== $sampai) — {{ \Carbon\Carbon::parse($sampai)->format('d/m/Y') }} @endif
            </span>
        </div>
    </div>

    {{-- Kartu Statistik --}}
<div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-6">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
        <p class="text-xs font-medium text-slate-400 mb-2">Total Pemasukan</p>
        <p class="text-lg font-bold text-slate-800">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</p>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
        <p class="text-xs font-medium text-slate-400 mb-2">Total Pengeluaran</p>
        <p class="text-lg font-bold text-red-600">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</p>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
        <p class="text-xs font-medium text-slate-400 mb-2">Gaji Karyawan</p>
        <p class="text-lg font-bold text-emerald-600">Rp {{ number_format($totalGajiKaryawan, 0, ',', '.') }}</p>
        <div class="mt-1.5 space-y-0.5">
            <p class="text-xs text-slate-400">Komisi: Rp {{ number_format($totalKomisi, 0, ',', '.') }}</p>
            <p class="text-xs text-slate-400">Gaji Produksi: Rp {{ number_format($gajiProduksi, 0, ',', '.') }}</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
        <p class="text-xs font-medium text-slate-400 mb-2">Total Produk Terjual</p>
        <p class="text-lg font-bold text-blue-600">{{ number_format($totalProdukTerjual, 0, ',', '.') }} unit</p>
    </div>

    <div class="bg-gradient-to-br from-blue-600 to-blue-700 rounded-2xl shadow-md p-5 lg:col-span-1 col-span-2">
        <p class="text-xs font-medium text-blue-200 mb-2">Laba Bersih</p>
        <p class="text-lg font-bold text-white">Rp {{ number_format($labaBersih, 0, ',', '.') }}</p>
        <p class="text-xs text-blue-200 mt-1">Pemasukan − Pengeluaran − Gaji</p>
    </div>
</div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 mb-5">
        {{-- Rincian per Produk --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100">
                <h3 class="text-sm font-semibold text-slate-700">Penjualan per Produk</h3>
            </div>
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100">
                        <th class="text-left px-5 py-3 font-semibold text-xs text-slate-500 uppercase">Produk</th>
                        <th class="text-center px-4 py-3 font-semibold text-xs text-slate-500 uppercase">Qty</th>
                        <th class="text-right px-5 py-3 font-semibold text-xs text-slate-500 uppercase">Omzet</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($perProduk as $nama => $d)
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-3 font-medium text-slate-700">{{ $nama }}</td>
                            <td class="px-4 py-3 text-center text-slate-600">{{ $d['qty'] }}</td>
                            <td class="px-5 py-3 text-right font-semibold text-slate-800">Rp {{ number_format($d['omzet'], 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="px-5 py-6 text-center text-slate-400 text-xs">Tidak ada data</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Rincian per Karyawan --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100">
                <h3 class="text-sm font-semibold text-slate-700">Penjualan per Karyawan</h3>
            </div>
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100">
                        <th class="text-left px-5 py-3 font-semibold text-xs text-slate-500 uppercase">Karyawan</th>
                        <th class="text-center px-4 py-3 font-semibold text-xs text-slate-500 uppercase">Qty</th>
                        <th class="text-right px-4 py-3 font-semibold text-xs text-slate-500 uppercase">Omzet</th>
                        <th class="text-right px-5 py-3 font-semibold text-xs text-slate-500 uppercase">Komisi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($perKaryawan as $nama => $d)
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-3 font-medium text-slate-700">{{ $nama }}</td>
                            <td class="px-4 py-3 text-center text-slate-600">{{ $d['qty'] }}</td>
                            <td class="px-4 py-3 text-right text-slate-700">Rp {{ number_format($d['omzet'], 0, ',', '.') }}</td>
                            <td class="px-5 py-3 text-right text-emerald-600 font-medium">Rp {{ number_format($d['komisi'], 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-5 py-6 text-center text-slate-400 text-xs">Tidak ada data</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>