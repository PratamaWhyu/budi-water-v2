<div>
    @if($successMsg)
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm rounded-xl px-4 py-3 mb-5 flex items-center gap-2">
            <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
            {{ $successMsg }}
        </div>
    @endif

    <div class="flex items-center justify-between mb-5">
        <p class="text-sm text-slate-500">{{ $produkList->count() }} produk terdaftar</p>
        <button wire:click="tambah"
            class="flex items-center gap-2 px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-xl transition shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span class="hidden sm:inline">Tambah Produk</span>
            <span class="sm:hidden">Tambah</span>
        </button>
    </div>

    {{-- Desktop Table --}}
    <div class="hidden md:block bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200">
                    <th class="text-left px-5 py-3.5 font-semibold text-xs text-slate-500 uppercase tracking-wider">Nama Produk</th>
                    <th class="text-right px-5 py-3.5 font-semibold text-xs text-slate-500 uppercase tracking-wider">Harga Jual</th>
                    <th class="text-right px-5 py-3.5 font-semibold text-xs text-slate-500 uppercase tracking-wider">Komisi</th>
                    <th class="text-center px-5 py-3.5 font-semibold text-xs text-slate-500 uppercase tracking-wider">Status</th>
                    <th class="text-center px-5 py-3.5 font-semibold text-xs text-slate-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($produkList as $p)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-5 py-4 font-medium text-slate-800">{{ $p->nama }}</td>
                        <td class="px-5 py-4 text-right text-slate-700">Rp {{ number_format($p->harga_jual, 0, ',', '.') }}</td>
                        <td class="px-5 py-4 text-right text-emerald-600 font-medium">Rp {{ number_format($p->komisi, 0, ',', '.') }}</td>
                        <td class="px-5 py-4 text-center">
                            <button wire:click="toggleAktif({{ $p->id }})"
                                class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium transition {{ $p->aktif ? 'bg-emerald-100 text-emerald-700 hover:bg-emerald-200' : 'bg-slate-100 text-slate-500 hover:bg-slate-200' }}">
                                {{ $p->aktif ? 'Aktif' : 'Nonaktif' }}
                            </button>
                        </td>
                        <td class="px-5 py-4">
                            <div class="flex items-center justify-center gap-2">
                                <button wire:click="edit({{ $p->id }})" class="p-1.5 text-blue-600 hover:bg-blue-50 rounded-lg transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </button>
                                <button wire:click="konfirmasiHapus({{ $p->id }})" class="p-1.5 text-red-500 hover:bg-red-50 rounded-lg transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-5 py-8 text-center text-slate-400 text-sm">Belum ada produk</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Mobile Card List --}}
    <div class="md:hidden space-y-3">
        @forelse($produkList as $p)
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4">
                <div class="flex items-center justify-between mb-3">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                        </div>
                        <div>
                            <p class="font-semibold text-slate-800 text-sm">{{ $p->nama }}</p>
                            <p class="text-xs text-slate-400">Komisi: Rp {{ number_format($p->komisi, 0, ',', '.') }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <button wire:click="edit({{ $p->id }})" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        </button>
                        <button wire:click="konfirmasiHapus({{ $p->id }})" class="p-2 text-red-500 hover:bg-red-50 rounded-lg transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-2 pt-3 border-t border-slate-100">
                    <div>
                        <p class="text-xs text-slate-400 mb-1">Harga Jual</p>
                        <p class="text-sm font-bold text-slate-800">Rp {{ number_format($p->harga_jual, 0, ',', '.') }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400 mb-1">Komisi</p>
                        <p class="text-sm font-semibold text-emerald-600">Rp {{ number_format($p->komisi, 0, ',', '.') }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400 mb-1">Status</p>
                        <button wire:click="toggleAktif({{ $p->id }})"
                            class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium transition {{ $p->aktif ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                            {{ $p->aktif ? 'Aktif' : 'Nonaktif' }}
                        </button>
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-2xl border border-slate-200 p-8 text-center">
                <svg class="w-10 h-10 text-slate-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                <p class="text-slate-400 text-sm">Belum ada produk</p>
            </div>
        @endforelse
    </div>

    {{-- Modal Tambah/Edit --}}
    @if($showModal)
        <div class="fixed inset-0 bg-black/40 flex items-center justify-center z-50 p-4">
            <div class="bg-white rounded-2xl shadow-xl w-full max-w-md max-h-[90vh] overflow-y-auto">
                <div class="px-6 py-5 border-b border-slate-100 sticky top-0 bg-white rounded-t-2xl">
                    <h3 class="text-base font-semibold text-slate-800">{{ $editId ? 'Edit Produk' : 'Tambah Produk' }}</h3>
                </div>
                <div class="px-6 py-5 space-y-4">
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1.5">Nama Produk</label>
                        <input type="text" wire:model="nama" placeholder="contoh: Isi Ulang 6000"
                            class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('nama') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1.5">Harga Jual (Rp)</label>
                        <input type="number" wire:model="harga_jual" placeholder="0"
                            class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('harga_jual') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1.5">Komisi Karyawan (Rp)</label>
                        <input type="number" wire:model="komisi" placeholder="0"
                            class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('komisi') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="flex items-center gap-3">
                        <input type="checkbox" wire:model="aktif" id="aktif" class="w-4 h-4 text-blue-600 rounded">
                        <label for="aktif" class="text-sm text-slate-600">Produk aktif</label>
                    </div>
                </div>
                <div class="px-6 py-4 border-t border-slate-100 flex justify-end gap-3">
                    <button wire:click="tutupModal"
                        class="px-4 py-2 text-sm text-slate-600 hover:bg-slate-100 rounded-xl transition font-medium">
                        Batal
                    </button>
                    <button wire:click="simpan" wire:loading.attr="disabled"
                        class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-xl transition disabled:opacity-60">
                        <span wire:loading.remove wire:target="simpan">Simpan</span>
                        <span wire:loading wire:target="simpan">Menyimpan...</span>
                    </button>
                </div>
            </div>
        </div>
    @endif

    {{-- Modal Konfirmasi Hapus --}}
    @if($deleteId)
        <div class="fixed inset-0 bg-black/40 flex items-center justify-center z-50 p-4">
            <div class="bg-white rounded-2xl shadow-xl w-full max-w-sm p-6 text-center">
                <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </div>
                <h3 class="text-base font-semibold text-slate-800 mb-2">Hapus Produk?</h3>
                <p class="text-sm text-slate-500 mb-6">Data produk akan dihapus permanen dan tidak bisa dikembalikan.</p>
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