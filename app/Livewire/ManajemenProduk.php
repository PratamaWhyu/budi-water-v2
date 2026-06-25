<?php

namespace App\Livewire;

use App\Models\Produk;
use Livewire\Component;

class ManajemenProduk extends Component
{
    public $nama        = '';
    public $harga_jual  = '';
    public $komisi      = '';
    public $aktif       = true;
    public $editId      = null;
    public $showModal   = false;
    public $deleteId    = null;
    public $successMsg  = '';

    public function rules()
    {
        return [
            'nama'       => 'required|string|max:100',
            'harga_jual' => 'required|integer|min:0',
            'komisi'     => 'required|integer|min:0',
        ];
    }

    public function tambah()
    {
        $this->reset(['nama', 'harga_jual', 'komisi', 'aktif', 'editId']);
        $this->aktif     = true;
        $this->showModal = true;
    }

    public function edit($id)
    {
        $produk          = Produk::findOrFail($id);
        $this->editId    = $produk->id;
        $this->nama      = $produk->nama;
        $this->harga_jual = $produk->harga_jual;
        $this->komisi    = $produk->komisi;
        $this->aktif     = $produk->aktif;
        $this->showModal = true;
    }

    public function simpan()
    {
        $this->validate();

        if ($this->editId) {
            Produk::findOrFail($this->editId)->update([
                'nama'       => $this->nama,
                'harga_jual' => $this->harga_jual,
                'komisi'     => $this->komisi,
                'aktif'      => $this->aktif,
            ]);
            $this->successMsg = 'Produk berhasil diperbarui.';
        } else {
            Produk::create([
                'nama'       => $this->nama,
                'harga_jual' => $this->harga_jual,
                'komisi'     => $this->komisi,
                'aktif'      => $this->aktif,
            ]);
            $this->successMsg = 'Produk berhasil ditambahkan.';
        }

        $this->showModal = false;
        $this->reset(['nama', 'harga_jual', 'komisi', 'editId']);
    }

    public function konfirmasiHapus($id)
    {
        $this->deleteId = $id;
    }

    public function hapus()
    {
        Produk::findOrFail($this->deleteId)->delete();
        $this->deleteId   = null;
        $this->successMsg = 'Produk berhasil dihapus.';
    }

    public function toggleAktif($id)
    {
        $produk = Produk::findOrFail($id);
        $produk->update(['aktif' => !$produk->aktif]);
        $this->successMsg = 'Status produk diperbarui.';
    }

    public function tutupModal()
    {
        $this->showModal = false;
        $this->reset(['nama', 'harga_jual', 'komisi', 'editId']);
        $this->resetValidation();
    }

    public function render()
    {
        return view('livewire.manajemen-produk', [
            'produkList' => Produk::orderBy('harga_jual', 'desc')->get(),
        ]);
    }
}