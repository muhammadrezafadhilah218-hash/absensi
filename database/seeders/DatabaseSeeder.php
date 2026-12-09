<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
   public function run(): void
{
    // Akun Admin
    \App\Models\User::create([
        'name' => 'Admin HRD',
        'email' => 'admin@kantor.com',
        'password' => bcrypt('12345678'),
        'role' => 'admin',
        'jabatan' => 'HR Manager',
    ]);

    // Akun Karyawan
    \App\Models\User::create([
        'name' => 'Budi Santoso',
        'email' => 'budi@kantor.com',
        'password' => bcrypt('password123'),
        'role' => 'user',
        'jabatan' => 'Staff IT',
    ]);

     \App\Models\User::create([
        'name' => 'Muhammad Dzaki Alqori',
        'email' => 'komeng@gmail.com',
        'password' => bcrypt('zaki1234'),
        'role' => 'user',
        'jabatan' => 'Cleaning Servis',
    ]);

     \App\Models\User::create([
        'name' => 'Muhammad Reza Fadhilah',
        'email' => 'dhil@gmail.com',
        'password' => bcrypt('12345678'),
        'role' => 'user',
        'jabatan' => 'IT Management',
    ]);
}
}