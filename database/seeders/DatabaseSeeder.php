<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Nonaktifkan pengecekan foreign key sementara
        Schema::disableForeignKeyConstraints();

        // Kosongkan data lama
        User::truncate();

        // Aktifkan kembali pengecekan foreign key
        Schema::enableForeignKeyConstraints();

        // Seed Akun Admin
        User::create([
            'nama' => 'Administrator BestKom',
            'no' => '081234567890',
            'email' => 'admin@bestkom.com',
            'username' => 'admin',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        // Seed Akun User/Pelanggan biasa
        User::create([
            'nama' => 'Pelanggan BestKom',
            'no' => '089876543210',
            'email' => 'user@bestkom.com',
            'username' => 'user',
            'password' => Hash::make('user123'),
            'role' => 'user',
        ]);
    }
}
