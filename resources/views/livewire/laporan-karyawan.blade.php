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
        </div>
    </div>

    {{-- Rumus Setoran --}}
    <div class="bg-blue-50 border border-blue-200 rounded-2xl p-4 mb-6">
        <p class="text-xs font-semibold text-blue-700 mb-3">Rumus Setoran</p>
        <div class="flex items-center gap-2 flex-wrap text-sm font-medium">
            <div class="bg-white px-4 py-2 rounded-xl border border-slate-200 text-center">
                <p class="text-xs text-slate-400 mb-0.5">Omzet</p>
                <p class="font-bold text-slate-800">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</p>
            </div>
            <span class="text-slate-400 font-bold">−</span>
            <div class="bg-white px-4 py-2 rounded-xl border border-slate-200 text-center">
                <p class="text-xs text-slate-400 mb-0.5">Komisi</p>
                <p class="font-bold text-emerald-600">Rp {{ number_format($totalKomisi, 0, ',', '.') }}</p>
            </div>
            <span class="text-slate-400 font-bold">−</span>
            <div class="bg-white px-4 py-2 rounded-xl border border-slate-200 text-center">
                <p class="text-xs text-slate-400 mb-0.5">Talangan</p>
                <p class="font-bold text-amber-600">Rp {{ number_format($totalTalangan, 0, ',', '.') }}</p>
            </div>
            <span class="text-slate-400 font-bold">=</span>
            <div class="bg-blue-600 px-4 py-2 rounded-xl text-center">
                <p class="text-xs text-blue-200 mb-0.5">Setoran</p>
                <p class="font-bold text-white">Rp {{ number_format($setoran, 0, ',', '.') }}</p>
            </div>
        </div>
    </div>

    {{-- Kartu Statistik --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
            <p class="text-xs font-medium text-slate-400 mb-2">Total Omzet</p>
            <p class="text-xl font-bold text-slate-800">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
            <p class="text-xs font-medium text-slate-400 mb-2">Total Komisi</p>
            <p class="text-xl font-bold text-emerald-600">Rp {{ number_format($totalKomisi, 0, ',', '.') }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
            <p class="text-xs font-medium text-slate-400 mb-2">Total Talangan</p>
            <p class="text-xl font-bold text-amber-600">Rp {{ number_format($totalTalangan, 0, ',', '.') }}</p>
        </div>
        <div class="bg-gradient-to-br from-blue-600 to-blue-700 rounded-2xl shadow-md p-5">
            <p class="text-xs font-medium text-blue-200 mb-2">Jumlah Setoran</p>
            <p class="text-xl font-bold text-white">Rp {{ number_format($setoran, 0, ',', '.') }}</p>
        </div>
    </div>

    {{-- Card Gaji Produksi (hanya muncul jika role produksi) --}}
    @if($isProduksi)
        <div class="bg-emerald-50 border border-emerald-200 rounded-2xl p-5 mb-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold text-emerald-700 mb-1">Total Gaji Kamu</p>
                    <p class="text-xs text-emerald-600">
                        @if($hariAktif > 0)
                            Komisi + Gaji Pokok ({{ $hariAktif }} hari kerja)
                        @else
                            Belum ada hari kerja pada periode ini
                        @endif
                    </p>
                </div>
                <div class="text-right">
                    <p class="text-2xl font-bold text-emerald-700">Rp {{ number_format($totalGaji, 0, ',', '.') }}</p>
                    <div class="text-xs text-emerald-600 mt-1 space-y-0.5">
                        <p>Komisi: Rp {{ number_format($totalKomisi, 0, ',', '.') }}</p>
                        <p>Gaji Pokok: Rp {{ number_format($gajiPokok, 0, ',', '.') }} ({{ $hariAktif }} hari × Rp {{ number_format(Auth::user()->gaji_harian, 0, ',', '.') }})</p>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Rincian per Produk --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-sm font-semibold text-slate-700">Rincian per Produk</h3>
            <span class="text-xs text-slate-400">{{ $totalProdukTerjual }} unit terjual</span>
        </div>
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-100">
                    <th class="text-left px-5 py-3 font-semibold text-xs text-slate-500 uppercase">Produk</th>
                    <th class="text-center px-4 py-3 font-semibold text-xs text-slate-500 uppercase">Qty</th>
                    <th class="text-right px-4 py-3 font-semibold text-xs text-slate-500 uppercase">Omzet</th>
                    <th class="text-right px-5 py-3 font-semibold text-xs text-slate-500 uppercase">Komisi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($perProduk as $nama => $d)
                    <tr class="hover:bg-slate-50">
                        <td class="px-5 py-3 font-medium text-slate-700">{{ $nama }}</td>
                        <td class="px-4 py-3 text-center text-slate-600">{{ $d['qty'] }}</td>
                        <td class="px-4 py-3 text-right text-slate-700">Rp {{ number_format($d['omzet'], 0, ',', '.') }}</td>
                        <td class="px-5 py-3 text-right text-emerald-600 font-medium">Rp {{ number_format($d['komisi'], 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-5 py-8 text-center text-slate-400 text-sm">Belum ada transaksi pada periode ini</td></tr>
                @endforelse
            </tbody>
            @if($perProduk->isNotEmpty())
                <tfoot>
                    <tr class="bg-slate-50 border-t-2 border-slate-200">
                        <td class="px-5 py-3 font-bold text-slate-700">Total</td>
                        <td class="px-4 py-3 text-center font-bold text-slate-700">{{ $totalProdukTerjual }}</td>
                        <td class="px-4 py-3 text-right font-bold text-slate-700">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</td>
                        <td class="px-5 py-3 text-right font-bold text-emerald-600">Rp {{ number_format($totalKomisi, 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            @endif
        </table>
    </div>
</div>