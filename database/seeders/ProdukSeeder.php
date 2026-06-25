<?php

namespace Database\Seeders;

use App\Models\Produk;
use Illuminate\Database\Seeder;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        $produk = [
            ['nama' => 'Isi Ulang 6000', 'harga_jual' => 6000,  'komisi' => 1000],
            ['nama' => 'Isi Ulang 5000', 'harga_jual' => 5000,  'komisi' => 800],
            ['nama' => 'Isi Ulang 4500', 'harga_jual' => 4500,  'komisi' => 500],
            ['nama' => 'Isi Ulang 4000', 'harga_jual' => 4000,  'komisi' => 500],
            ['nama' => 'Aqua',           'harga_jual' => 20000, 'komisi' => 2000],
            ['nama' => 'Vit',            'harga_jual' => 17000, 'komisi' => 1000],
            ['nama' => 'Gas',            'harga_jual' => 23000, 'komisi' => 1500],
        ];

        foreach ($produk as $item) {
            Produk::create(array_merge($item, ['aktif' => true]));
        }
    }
}