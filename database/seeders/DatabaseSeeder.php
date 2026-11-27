<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Layanan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Laundry',
            'email' => 'admin@laundry.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Kasir Laundry',
            'email' => 'kasir@laundry.com',
            'password' => Hash::make('password'),
            'role' => 'kasir',
        ]);

        Layanan::insert([
            ['nama_layanan' => 'Reguler', 'harga_per_kg' => 7000, 'estimasi_waktu' => '3-4 hari', 'created_at' => now(), 'updated_at' => now()],
            ['nama_layanan' => 'Ekspress', 'harga_per_kg' => 12000, 'estimasi_waktu' => '1-2 hari', 'created_at' => now(), 'updated_at' => now()],
            ['nama_layanan' => 'Superkilat', 'harga_per_kg' => 25000, 'estimasi_waktu' => '5 jam', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}