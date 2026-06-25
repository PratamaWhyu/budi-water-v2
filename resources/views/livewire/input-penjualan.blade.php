<div>
    {{-- Alert --}}
    @if($successMsg)
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm rounded-xl px-4 py-3 mb-5 flex items-center gap-2">
            <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
            {{ $successMsg }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-600 text-sm rounded-xl px-4 py-3 mb-5">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        {{-- Form --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <h3 class="text-sm font-semibold text-slate-700 mb-5">Form Input Penjualan</h3>

            {{-- Info karyawan --}}
            <div class="bg-slate-50 rounded-xl px-4 py-3 mb-5 flex items-center gap-3">
                <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                    <span class="text-blue-700 font-bold text-xs">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                </div>
                <div>
                    <p class="text-xs font-semibold text-slate-700">{{ Auth::user()->name }}</p>
                    <p class="text-xs text-slate-400 capitalize">{{ Auth::user()->role }}</p>
                </div>
                <div class="ml-auto text-right">
                    <p class="text-xs font-medium text-slate-700" id="jam-input"></p>
                    <p class="text-xs text-slate-400" id="tanggal-input"></p>
                </div>
            </div>

            {{-- Pilih Produk --}}
            <div class="mb-4">
                <label class="block text-xs font-medium text-slate-600 mb-2">Produk</label>
                <select wire:model.live="produk_id"
                    class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                    <option value="">— Pilih Produk —</option>
                    @foreach($produkList as $p)
                        <option value="{{ $p->id }}">{{ $p->nama }} — Rp {{ number_format($p->harga_jual, 0, ',', '.') }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Qty --}}
            <div class="mb-5">
                <label class="block text-xs font-medium text-slate-600 mb-2">Jumlah</label>
                <input type="number" wire:model.live="qty" min="1"
                    class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
            </div>

            {{-- Summary --}}
            @if($produk_id)
                <div class="bg-blue-50 border border-blue-100 rounded-xl p-4 mb-5 space-y-2">
                    <div class="flex justify-between text-sm">
                        <span class="text-slate-500">Harga Satuan</span>
                        <span class="font-medium text-slate-700">Rp {{ number_format($harga_jual, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-slate-500">Total Harga</span>
                        <span class="font-semibold text-slate-800">Rp {{ number_format($total_harga, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-sm border-t border-blue-200 pt-2">
                        <span class="text-slate-500">Komisi Kamu</span>
                        <span class="font-semibold text-emerald-600">Rp {{ number_format($total_komisi, 0, ',', '.') }}</span>
                    </div>
                </div>
            @endif

            <button wire:click="simpan" wire:loading.attr="disabled"
                class="w-full bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-semibold py-3 rounded-xl text-sm transition-all shadow-md disabled:opacity-60">
                <span wire:loading.remove wire:target="simpan">Simpan Transaksi</span>
                <span wire:loading wire:target="simpan">Menyimpan...</span>
            </button>
        </div>

        {{-- Riwayat Hari Ini --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <h3 class="text-sm font-semibold text-slate-700 mb-4">Transaksi Hari Ini</h3>
            @if($transaksiHariIni->isEmpty())
                <div class="text-center py-8">
                    <svg class="w-10 h-10 text-slate-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    <p class="text-xs text-slate-400">Belum ada transaksi hari ini</p>
                </div>
            @else
                <div class="space-y-2 max-h-96 overflow-y-auto">
                    @foreach($transaksiHariIni as $t)
                        <div class="flex items-center justify-between py-2.5 border-b border-slate-50">
                            <div>
                                <p class="text-sm font-medium text-slate-700">{{ $t->produk->nama }}</p>
                                <p class="text-xs text-slate-400">{{ \Carbon\Carbon::parse($t->tanggal_transaksi)->format('H:i') }} · ×{{ $t->qty }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-semibold text-slate-800">Rp {{ number_format($t->total_harga, 0, ',', '.') }}</p>
                                <p class="text-xs text-emerald-600">+Rp {{ number_format($t->total_komisi, 0, ',', '.') }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="mt-4 pt-3 border-t border-slate-100 flex justify-between">
                    <span class="text-xs font-medium text-slate-500">Total Komisi Hari Ini</span>
                    <span class="text-sm font-bold text-emerald-600">Rp {{ number_format($transaksiHariIni->sum('total_komisi'), 0, ',', '.') }}</span>
                </div>
            @endif
        </div>
    </div>
    <script>
    function updateWaktuInput() {
        const now = new Date();
        const jam = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
        const tgl = now.toLocaleDateString('id-ID', { day: '2-digit', month: '2-digit', year: 'numeric' });
        const jamEl = document.getElementById('jam-input');
        const tglEl = document.getElementById('tanggal-input');
        if (jamEl) jamEl.textContent = jam;
        if (tglEl) tglEl.textContent = tgl;
    }
    updateWaktuInput();
    setInterval(updateWaktuInput, 1000);
    </script>
</div>