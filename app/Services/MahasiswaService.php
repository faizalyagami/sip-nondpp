<?php

namespace App\Services;

use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class MahasiswaService
{
    public function __construct(private AuditService $audit) {}

    public function create(array $data): Mahasiswa
    {
        return DB::transaction(function () use ($data) {
            $user = User::create([
                'name'     => $data['nama_lengkap'],
                'email'    => $data['email'] ?? null,
                'username' => $data['npm'],
                'password' => Hash::make($data['password'] ?? $data['npm']),
                'is_active' => true,
            ]);
            $user->assignRole('mahasiswa');

            $mahasiswa = Mahasiswa::create([
                'user_id'          => $user->id,
                'program_studi_id' => $data['program_studi_id'],
                'npm'              => $data['npm'],
                'nama_lengkap'     => $data['nama_lengkap'],
                'email'            => $data['email'] ?? null,
                'no_hp'            => $data['no_hp'] ?? null,
                'angkatan'         => $data['angkatan'],
                'status'           => $data['status'] ?? 'aktif',
            ]);

            $this->audit->log('mahasiswa.create', Mahasiswa::class, $mahasiswa->id, null, $mahasiswa->toArray());
            return $mahasiswa;
        });
    }

    public function update(Mahasiswa $mahasiswa, array $data): Mahasiswa
    {
        return DB::transaction(function () use ($mahasiswa, $data) {
            $lama = $mahasiswa->toArray();
            $mahasiswa->update($data);

            if ($mahasiswa->user) {
                $mahasiswa->user->update([
                    'name'     => $data['nama_lengkap'] ?? $mahasiswa->user->name,
                    'email'    => $data['email'] ?? $mahasiswa->user->email,
                    'username' => $data['npm'] ?? $mahasiswa->user->username,
                ]);
            }
            $this->audit->log('mahasiswa.update', Mahasiswa::class, $mahasiswa->id, $lama, $mahasiswa->toArray());
            return $mahasiswa->fresh();
        });
    }

    public function delete(Mahasiswa $mahasiswa): void
    {
        // Validasi relasi transaksi keuangan: mahasiswa dengan tagihan aktif tidak boleh dihapus
        if ($mahasiswa->tagihans()->exists()) {
            throw new \RuntimeException('Mahasiswa memiliki tagihan. Tidak dapat dihapus.');
        }
        DB::transaction(function () use ($mahasiswa) {
            $lama = $mahasiswa->toArray();
            $mahasiswa->delete();
            $mahasiswa->user?->delete();
            $this->audit->log('mahasiswa.delete', Mahasiswa::class, $mahasiswa->id, $lama, null);
        });
    }
}
