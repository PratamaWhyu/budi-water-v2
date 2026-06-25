<?php

namespace App\Livewire;

use App\Models\Produk;
use App\Models\Transaksi;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class InputPenjualan extends Component
{
    public $produk_id   = '';
    public $qty         = 1;
    public $total_harga = 0;
    public $total_komisi = 0;
    public $harga_jual  = 0;
    public $successMsg  = '';
    public $errorMsg    = '';

    public function updatedProdukId($value)
    {
        if ($value) {
            $produk = Produk::find($value);
            if ($produk) {
                $qty = (int) ($this->qty ?: 1);
                $this->harga_jual   = $produk->harga_jual;
                $this->total_harga  = $produk->harga_jual * $qty;
                $this->total_komisi = $produk->komisi * $qty;
            }
        } else {
            $this->harga_jual   = 0;
            $this->total_harga  = 0;
            $this->total_komisi = 0;
        }
    }

    public function updatedQty($value)
    {
        if ($this->produk_id) {
            $produk = Produk::find($this->produk_id);
            if ($produk) {
                $qty = (int) ($value ?: 0);
                $this->total_harga  = $produk->harga_jual * $qty;
                $this->total_komisi = $produk->komisi * $qty;
            }
        }
    }

public function simpan()
{
    $this->validate([
        'produk_id' => 'required|exists:produk,id',
        'qty'       => 'required|integer|min:1',
    ], [
        'produk_id.required' => 'Pilih produk terlebih dahulu.',
        'qty.required'       => 'Jumlah wajib diisi.',
        'qty.integer'        => 'Jumlah harus berupa angka.',
        'qty.min'            => 'Jumlah minimal 1.',
    ]);

    $produk = Produk::find($this->produk_id);
    $qty    = (int) $this->qty;

    Transaksi::create([
        'user_id'           => Auth::id(),
        'produk_id'         => $this->produk_id,
        'qty'               => $qty,
        'harga_jual'        => $produk->harga_jual,
        'total_harga'       => $produk->harga_jual * $qty,
        'total_komisi'      => $produk->komisi * $qty,
        'tanggal_transaksi' => now(),
    ]);

    $this->successMsg  = 'Transaksi berhasil disimpan!';
    $this->errorMsg    = '';
    $this->reset(['produk_id', 'qty', 'total_harga', 'total_komisi', 'harga_jual']);
}

    public function render()
    {
        $transaksiHariIni = Transaksi::with('produk')
            ->where('user_id', Auth::id())
            ->whereDate('tanggal_transaksi', today())
            ->latest()
            ->get();

        return view('livewire.input-penjualan', [
            'produkList'       => Produk::where('aktif', true)->get(),
            'transaksiHariIni' => $transaksiHariIni,
        ]);
    }
}