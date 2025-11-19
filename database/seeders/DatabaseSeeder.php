<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Product;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Akun Admin
        User::create([
            'name' => 'Admin Zesty',
            'email' => 'admin@zestymayo.com',
            'password' => Hash::make('password'), // Passwordnya: password
            'role' => 'admin',
        ]);

        // 2. Buat Akun Kasir
        User::create([
            'name' => 'Kasir Cantik',
            'email' => 'kasir@zestymayo.com',
            'password' => Hash::make('password'), // Passwordnya: password
            'role' => 'kasir',
        ]);

        // 3. Buat Produk Dummy (Sesuai Tema Anda)
        Product::create([
            'name' => 'Risoles Mayo Lumer',
            'price' => 3000,
            'stock' => 50,
            'description' => 'Risoles dengan isian smoked beef, telur, dan mayonaise spesial.',
            'image' => 'risoles.jpg', // Pastikan file ini ada di folder storage nanti
        ]);

        Product::create([
            'name' => 'Es Jeruk Peras',
            'price' => 5000,
            'stock' => 100,
            'description' => '100% Jeruk asli tanpa pemanis buatan.',
            'image' => 'es-jeruk.png',
        ]);
    }
}