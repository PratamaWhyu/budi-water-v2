<div>
    @if($successMsg)
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm rounded-xl px-4 py-3 mb-5 flex items-center gap-2">
            <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
            {{ $successMsg }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        {{-- Form Input --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <h3 class="text-sm font-semibold text-slate-700 mb-5">Catat Pengeluaran</h3>

            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1.5">Tanggal</label>
                    <input type="date" wire:model="tanggal"
                        class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1.5">Kategori</label>
                    <select wire:model="kategori"
                        class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">— Pilih Kategori —</option>
                        <option value="Tutup Galon">Tutup Galon</option>
                        <option value="Filter">Filter</option>
                        <option value="Token Listrik">Token Listrik</option>
                        <option value="Sparepart Motor">Sparepart Motor</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                    @error('kategori') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1.5">Nominal (Rp)</label>
                    <input type="number" wire:model="nominal" placeholder="0"
                        class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('nominal') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1.5">Keterangan <span class="text-slate-400">(opsional)</span></label>
                    <input type="text" wire:model="keterangan" placeholder="Keterangan tambahan"
                        class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <button wire:click="simpan" wire:loading.attr="disabled"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-xl text-sm transition shadow-sm disabled:opacity-60">
                    <span wire:loading.remove wire:target="simpan">Simpan Pengeluaran</span>
                    <span wire:loading wire:target="simpan">Menyimpan...</span>
                </button>
            </div>
        </div>

        {{-- Histori --}}
        <div class="lg:col-span-2">
            {{-- Filter & Total --}}
            <div class="flex items-center justify-between mb-4 gap-3">
                <div class="flex items-center gap-3">
                    <label class="text-xs font-medium text-slate-500">Filter Tanggal:</label>
                    <input type="date" wire:model.live="filterTanggal"
                        class="px-3 py-2 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="bg-red-50 border border-red-200 rounded-xl px-4 py-2 text-right">
                    <p class="text-xs text-red-500 font-medium">Total</p>
                    <p class="text-sm font-bold text-red-600">Rp {{ number_format($totalFilter, 0, ',', '.') }}</p>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200">
                            <th class="text-left px-5 py-3.5 font-semibold text-xs text-slate-500 uppercase tracking-wider">Tanggal</th>
                            <th class="text-left px-5 py-3.5 font-semibold text-xs text-slate-500 uppercase tracking-wider">Kategori</th>
                            <th class="text-left px-5 py-3.5 font-semibold text-xs text-slate-500 uppercase tracking-wider">Keterangan</th>
                            <th class="text-right px-5 py-3.5 font-semibold text-xs text-slate-500 uppercase tracking-wider">Nominal</th>
                            <th class="text-center px-5 py-3.5 font-semibold text-xs text-slate-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($histori as $p)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-5 py-3.5 text-slate-500 text-xs">{{ \Carbon\Carbon::parse($p->tanggal)->format('d/m/Y') }}</td>
                                <td class="px-5 py-3.5">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-red-100 text-red-700">
                                        {{ $p->kategori }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-slate-500 text-xs">{{ $p->keterangan ?: '-' }}</td>
                                <td class="px-5 py-3.5 text-right font-semibold text-red-600">Rp {{ number_format($p->nominal, 0, ',', '.') }}</td>
                                <td class="px-5 py-3.5 text-center">
                                    <button wire:click="konfirmasiHapus({{ $p->id }})"
                                        class="p-1.5 text-red-500 hover:bg-red-50 rounded-lg transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-8 text-center text-slate-400 text-sm">Belum ada data pengeluaran</td>
                            </tr>
                        @endforelse
                    </tbody>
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
                <h3 class="text-base font-semibold text-slate-800 mb-2">Hapus Pengeluaran?</h3>
                <p class="text-sm text-slate-500 mb-6">Data pengeluaran ini akan dihapus permanen.</p>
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