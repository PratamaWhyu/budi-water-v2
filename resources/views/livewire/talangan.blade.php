<div>
    @if($successMsg)
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm rounded-xl px-4 py-3 mb-5 flex items-center gap-2">
            <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
            {{ $successMsg }}
        </div>
    @endif

    <div class="grid grid-cols-2 gap-4 mb-5">
        <div class="bg-amber-50 border border-amber-200 rounded-2xl p-5">
            <p class="text-xs font-medium text-amber-600 mb-1">Talangan Hari Ini</p>
            <p class="text-2xl font-bold text-amber-700">Rp {{ number_format($totalHariIni, 0, ',', '.') }}</p>
            <p class="text-xs text-amber-500 mt-1">Otomatis mengurangi setoran hari ini</p>
        </div>
        <div class="bg-blue-50 border border-blue-200 rounded-2xl p-5">
            <p class="text-xs font-medium text-blue-600 mb-1">Total Periode Dipilih</p>
            <p class="text-2xl font-bold text-blue-700">Rp {{ number_format($totalPeriode, 0, ',', '.') }}</p>
            <p class="text-xs text-blue-500 mt-1">
                {{ \Carbon\Carbon::parse($dari)->format('d/m/Y') }}
                @if($dari !== $sampai) — {{ \Carbon\Carbon::parse($sampai)->format('d/m/Y') }} @endif
            </p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        {{-- Form Input --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <h3 class="text-sm font-semibold text-slate-700 mb-1">Input Talangan</h3>
            <p class="text-xs text-slate-400 mb-5">Uang yang kamu keluarkan untuk keperluan owner hari ini</p>

            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1.5">Tanggal</label>
                    <input type="date" wire:model="tanggal"
                        class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('tanggal') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1.5">Nominal (Rp)</label>
                    <input type="number" wire:model="nominal" placeholder="0"
                        class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('nominal') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1.5">Keterangan</label>
                    <input type="text" wire:model="keterangan"
                        placeholder="contoh: Bayar makan siang owner"
                        class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('keterangan') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <button wire:click="simpan" wire:loading.attr="disabled"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-xl text-sm transition shadow-sm disabled:opacity-60">
                    <span wire:loading.remove wire:target="simpan">Catat Talangan</span>
                    <span wire:loading wire:target="simpan">Menyimpan...</span>
                </button>
            </div>

            <div class="mt-5 bg-slate-50 rounded-xl p-4">
                <p class="text-xs font-semibold text-slate-600 mb-2">Cara kerja talangan</p>
                <div class="space-y-1.5 text-xs text-slate-500">
                    <div class="flex items-start gap-2">
                        <span class="w-4 h-4 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center flex-shrink-0 font-bold text-xs mt-0.5">1</span>
                        <span>Kamu keluar uang untuk keperluan owner</span>
                    </div>
                    <div class="flex items-start gap-2">
                        <span class="w-4 h-4 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center flex-shrink-0 font-bold text-xs mt-0.5">2</span>
                        <span>Catat nominal dan keterangan di sini</span>
                    </div>
                    <div class="flex items-start gap-2">
                        <span class="w-4 h-4 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center flex-shrink-0 font-bold text-xs mt-0.5">3</span>
                        <span>Otomatis dipotong dari setoran hari ini</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Riwayat --}}
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 mb-4">
                <div class="flex items-center gap-3 flex-wrap">
                    <div class="flex bg-slate-100 rounded-xl p-1 gap-1">
                        <button wire:click="$set('periodeTab', 'harian')"
                            class="px-3 py-1.5 rounded-lg text-xs font-semibold transition-all {{ $periodeTab === 'harian' ? 'bg-white text-blue-600 shadow-sm' : 'text-slate-500 hover:text-slate-700' }}">
                            Harian
                        </button>
                        <button wire:click="$set('periodeTab', 'mingguan')"
                            class="px-3 py-1.5 rounded-lg text-xs font-semibold transition-all {{ $periodeTab === 'mingguan' ? 'bg-white text-blue-600 shadow-sm' : 'text-slate-500 hover:text-slate-700' }}">
                            Mingguan
                        </button>
                        <button wire:click="$set('periodeTab', 'bulanan')"
                            class="px-3 py-1.5 rounded-lg text-xs font-semibold transition-all {{ $periodeTab === 'bulanan' ? 'bg-white text-blue-600 shadow-sm' : 'text-slate-500 hover:text-slate-700' }}">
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
                            @foreach(range(1,12) as $m)
                                <option value="{{ $m }}">{{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}</option>
                            @endforeach
                        </select>
                        <select wire:model.live="filterTahun"
                            class="px-3 py-2 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                            @foreach(range(now()->year, now()->year - 2) as $y)
                                <option value="{{ $y }}">{{ $y }}</option>
                            @endforeach
                        </select>
                    @endif
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                    <h3 class="text-sm font-semibold text-slate-700">Riwayat Talangan</h3>
                    <span class="text-xs text-slate-400">{{ $riwayat->count() }} data</span>
                </div>
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-100">
                            <th class="text-left px-5 py-3 font-semibold text-xs text-slate-500 uppercase">Tanggal</th>
                            <th class="text-left px-5 py-3 font-semibold text-xs text-slate-500 uppercase">Keterangan</th>
                            <th class="text-right px-5 py-3 font-semibold text-xs text-slate-500 uppercase">Nominal</th>
                            <th class="text-center px-5 py-3 font-semibold text-xs text-slate-500 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($riwayat as $t)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-5 py-3.5 text-slate-500 text-xs whitespace-nowrap">
                                    {{ \Carbon\Carbon::parse($t->tanggal)->format('d/m/Y') }}
                                </td>
                                <td class="px-5 py-3.5 text-slate-700">{{ $t->keterangan }}</td>
                                <td class="px-5 py-3.5 text-right font-semibold text-amber-600">
                                    Rp {{ number_format($t->nominal, 0, ',', '.') }}
                                </td>
                                <td class="px-5 py-3.5 text-center">
                                    @if(\Carbon\Carbon::parse($t->tanggal)->isToday())
                                        <button wire:click="konfirmasiHapus({{ $t->id }})"
                                            class="p-1.5 text-red-500 hover:bg-red-50 rounded-lg transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    @else
                                        <span class="text-slate-300 text-xs">—</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-8 text-center text-slate-400 text-sm">
                                    Tidak ada talangan pada periode ini
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    @if($riwayat->isNotEmpty())
                        <tfoot>
                            <tr class="bg-slate-50 border-t-2 border-slate-200">
                                <td colspan="2" class="px-5 py-3 font-bold text-slate-700 text-sm">Total</td>
                                <td class="px-5 py-3 text-right font-bold text-amber-600">
                                    Rp {{ number_format($totalPeriode, 0, ',', '.') }}
                                </td>
                                <td></td>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>
        </div>
    </div>

    {{-- Modal Konfirmasi Hapus --}}
    @if($deleteId)
        <div class="fixed inset-0 bg-black/40 flex items-center justify-center z-50 p-4">
            <div class="bg-white rounded-2xl shadow-xl w-full max-w-sm p-6 text-center">
                <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </div>
                <h3 class="text-base font-semibold text-slate-800 mb-2">Hapus Talangan?</h3>
                <p class="text-sm text-slate-500 mb-6">Data talangan ini akan dihapus permanen.</p>
                <div class="flex gap-3">
                    <button wire:click="$set('deleteId', null)"
                        class="flex-1 px-4 py-2.5 text-sm text-slate-600 border border-slate-200 hover:bg-slate-50 rounded-xl transition font-medium">
                        Batal
                    </button>
                    <button wire:click="hapus"
                        class="flex-1 px-4 py-2.5 bg-red-500 hover:bg-red-600 text-white text-sm font-medium rounded-xl transition">
                        Hapus
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>