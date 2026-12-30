<?php

namespace Database\Seeders;

use App\Models\{User, Mahasiswa, ProgramStudi};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $super = User::firstOrCreate(
            ['email' => 'superadmin@example.com'],
            ['name' => 'Super Admin', 'username' => 'superadmin', 'password' => Hash::make('password'), 'is_active' => true]
        );
        $super->assignRole('super_admin');

        $admin = User::firstOrCreate(
            ['email' => 'keuangan@example.com'],
            ['name' => 'Admin Keuangan', 'username' => 'keuangan', 'password' => Hash::make('password'), 'is_active' => true]
        );
        $admin->assignRole('admin_keuangan');

        $ps = ProgramStudi::where('kode', 'TI')->first();
        $users = [
            ['npm' => '2024001', 'nama' => 'Budi Santoso', 'email' => 'budi@student.example.com'],
            ['npm' => '2024002', 'nama' => 'Siti Aminah', 'email' => 'siti@student.example.com'],
        ];
        foreach ($users as $u) {
            $user = User::firstOrCreate(
                ['email' => $u['email']],
                ['name' => $u['nama'], 'username' => $u['npm'], 'password' => Hash::make('password'), 'is_active' => true]
            );
            $user->assignRole('mahasiswa');
            Mahasiswa::firstOrCreate(['npm' => $u['npm']], [
                'user_id' => $user->id,
                'program_studi_id' => $ps->id,
                'nama_lengkap' => $u['nama'],
                'email' => $u['email'],
                'no_hp' => '08123456789',
                'angkatan' => 2024,
                'status' => 'aktif',
            ]);
        }
    }
}
