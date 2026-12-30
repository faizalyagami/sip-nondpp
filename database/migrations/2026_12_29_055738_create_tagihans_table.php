<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tagihans', function (Blueprint $table) {
            $table->id();
            $table->string('no_tagihan', 30)->unique();
            $table->foreignId('mahasiswa_id')->constrained('mahasiswas')->restrictOnDelete();
            $table->foreignId('mata_kuliah_id')->constrained('mata_kuliahs')->restrictOnDelete();
            $table->foreignId('tahun_akademik_id')->constrained('tahun_akademiks')->restrictOnDelete();
            $table->enum('semester', ['ganjil', 'genap', 'pendek']);
            $table->decimal('total_tagihan', 15, 2)->default(0);
            $table->decimal('total_dibayar', 15, 2)->default(0); // cache dari transaksi berhasil
            $table->decimal('sisa_tagihan', 15, 2)->default(0);
            $table->date('tanggal_tagihan');
            $table->date('tanggal_jatuh_tempo');
            $table->enum('status', [
                'draft',
                'belum_dibayar',
                'menunggu_verifikasi',
                'dibayar_sebagian',
                'lunas',
                'terlambat',
                'dibatalkan'
            ])->default('belum_dibayar');
            $table->string('no_va_bsi', 30)->nullable(); // stub virtual account
            $table->boolean('is_penagihan_ulang')->default(false);
            $table->text('catatan')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['mahasiswa_id', 'status']);
            $table->index('tanggal_jatuh_tempo');
            // unique aktif dicegah di service + partial unique (MySQL: unique index penuh, penagihan ulang pakai flag)
            $table->unique(['mahasiswa_id', 'mata_kuliah_id', 'tahun_akademik_id', 'semester', 'is_penagihan_ulang'], 'tagihan_unique');
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('tagihans');
    }
};
