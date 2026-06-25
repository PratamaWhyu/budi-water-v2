<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Component;

class ManajemenKaryawan extends Component
{
    public $name      = '';
    public $username  = '';
    public $password  = '';
    public $role      = 'kurir';
    public $active    = true;
    public $editId    = null;
    public $showModal = false;
    public $deleteId  = null;
    public $successMsg = '';
    public $gaji_harian = 150000;

    public function rules()
    {
        return [
            'name'       => 'required|string|max:100',
            'username'   => 'required|string|max:50|unique:users,username' . ($this->editId ? ',' . $this->editId : ''),
            'password'   => $this->editId ? 'nullable|min:6' : 'required|min:6',
            'role'       => 'required|in:kurir,produksi',
            'gaji_harian'=> 'required_if:role,produksi|integer|min:0',
        ];
    }

    public function tambah()
    {
        $this->reset(['name', 'username', 'password', 'role', 'active', 'editId']);
        $this->role      = 'kurir';
        $this->active    = true;
        $this->showModal = true;
        $this->gaji_harian = 150000;
    }

    public function edit($id)
    {
        $user            = User::findOrFail($id);
        $this->editId    = $user->id;
        $this->name      = $user->name;
        $this->username  = $user->username;
        $this->role      = $user->role;
        $this->active    = $user->active;
        $this->password  = '';
        $this->showModal = true;
        $this->gaji_harian = $user->gaji_harian;
    }

    public function simpan()
    {
        $this->validate();

        $data = [
            'name'   => $this->name,
            'username' => $this->username,
            'role'   => $this->role,
            'active' => $this->active,
            'gaji_harian' => $this->role === 'produksi' ? $this->gaji_harian : 0,

        ];

        if ($this->password) {
            $data['password'] = bcrypt($this->password);
        }

        if ($this->editId) {
            User::findOrFail($this->editId)->update($data);
            $this->successMsg = 'Data karyawan berhasil diperbarui.';
        } else {
            User::create($data);
            $this->successMsg = 'Karyawan berhasil ditambahkan.';
        }

        $this->showModal = false;
        $this->reset(['name', 'username', 'password', 'role', 'editId']);
    }

    public function toggleAktif($id)
    {
        $user = User::findOrFail($id);
        $user->update(['active' => !$user->active]);
        $this->successMsg = 'Status karyawan diperbarui.';
    }

    public function konfirmasiHapus($id)
    {
        $this->deleteId = $id;
    }

    public function hapus()
    {
        User::findOrFail($this->deleteId)->delete();
        $this->deleteId   = null;
        $this->successMsg = 'Karyawan berhasil dihapus.';
    }

    public function tutupModal()
    {
        $this->showModal = false;
        $this->reset(['name', 'username', 'password', 'role', 'editId']);
        $this->resetValidation();
    }

    public function render()
    {
        return view('livewire.manajemen-karyawan', [
            'karyawanList' => User::where('role', '!=', 'owner')->orderBy('name')->get(),
        ]);
    }
}