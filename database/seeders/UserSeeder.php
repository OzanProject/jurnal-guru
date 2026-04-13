<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Guru (Tambahkan role: guru)
        User::create([
            'name' => 'Budi Santoso, S.Pd',
            'email' => 'guru@sekolah.com',
            'password' => Hash::make('password'),
            'role' => 'guru',
            'is_active' => true,
        ]);

        // 2. Akun Kepala Sekolah (Tambahkan role: kepsek)
        User::create([
            'name' => 'Drs. Ahmad Dahlan, M.Pd',
            'email' => 'kepsek@sekolah.com',
            'password' => Hash::make('password'),
            'role' => 'kepsek',
            'is_active' => true,
        ]);

        // 3. Akun Super Admin (Operator Sekolah)
        User::create([
            'name' => 'Operator Sekolah',
            'email' => 'admin@sekolah.com',
            'password' => Hash::make('password'),
            'role' => 'superadmin',
            'is_active' => true,
        ]);
    }
}