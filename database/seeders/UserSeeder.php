<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $roleOwner    = Role::firstOrCreate(['name' => 'owner',    'guard_name' => 'web']);
        $roleKurir    = Role::firstOrCreate(['name' => 'kurir',    'guard_name' => 'web']);
        $roleProduksi = Role::firstOrCreate(['name' => 'produksi', 'guard_name' => 'web']);

        $owner = User::create([
            'name'     => 'Budi Owner',
            'username' => 'owner',
            'password' => bcrypt('owner123'),
            'role'     => 'owner',
            'active'   => true,
        ]);
        $owner->assignRole($roleOwner);

        $kurir1 = User::create([
            'name'     => 'Kurir Satu',
            'username' => 'kurir1',
            'password' => bcrypt('kurir123'),
            'role'     => 'kurir',
            'active'   => true,
        ]);
        $kurir1->assignRole($roleKurir);

        $kurir2 = User::create([
            'name'     => 'Kurir Dua',
            'username' => 'kurir2',
            'password' => bcrypt('kurir123'),
            'role'     => 'kurir',
            'active'   => true,
        ]);
        $kurir2->assignRole($roleKurir);

        $produksi = User::create([
            'name'     => 'Tim Produksi',
            'username' => 'produksi1',
            'password' => bcrypt('produksi123'),
            'role'     => 'produksi',
            'active'   => true,
        ]);
        $produksi->assignRole($roleProduksi);
    }
}