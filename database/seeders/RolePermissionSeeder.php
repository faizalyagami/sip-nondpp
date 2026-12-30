<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\{Role, Permission};

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            'manage-users',
            'manage-roles',
            'manage-mahasiswa',
            'manage-matakuliah',
            'manage-tahun-akademik',
            'manage-tarif',
            'manage-perwalian',
            'manage-tagihan',
            'manage-pembayaran',
            'verify-pembayaran',
            'view-laporan',
            'view-audit-log',
            'view-tagihan-sendiri',
            'create-pembayaran-sendiri',
        ];
        foreach ($permissions as $p) Permission::firstOrCreate(['name' => $p], ['label' => ucwords(str_replace('-', ' ', $p))]);

        $super = Role::firstOrCreate(['name' => 'super_admin'], ['label' => 'Super Admin']);
        $super->syncPermissions(Permission::all());

        $admin = Role::firstOrCreate(['name' => 'admin_keuangan'], ['label' => 'Admin Keuangan']);
        $admin->syncPermissions(['manage-tagihan', 'manage-pembayaran', 'verify-pembayaran', 'view-laporan']);

        $mhs = Role::firstOrCreate(['name' => 'mahasiswa'], ['label' => 'Mahasiswa']);
        $mhs->syncPermissions(['view-tagihan-sendiri', 'create-pembayaran-sendiri']);
    }
}
