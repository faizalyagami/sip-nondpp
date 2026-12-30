<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pembayarans', function (Blueprint $table) {
            $table->id();
            $table->string('no_transaksi', 40)->unique();
            $table->foreignId('tagihan_id')->constrained('tagihans')->restrictOnDelete();
            $table->foreignId('mahasiswa_id')->constrained('mahasiswas')->restrictOnDelete();
            $table->date('tanggal_pembayaran');
            $table->enum('metode', ['transfer_bank', 'tunai'])->default('transfer_bank');
            $table->decimal('nominal', 15, 2);
            $table->string('no_referensi', 100)->nullable();
            $table->text('catatan')->nullable();
            $table->string('bukti_pembayaran')->nullable(); // path private storage
            $table->enum('status', ['menunggu_verifikasi', 'berhasil', 'ditolak', 'dibatalkan'])->default('menunggu_verifikasi');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['tagihan_id', 'status']);
            $table->index('tanggal_pembayaran');
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('pembayarans');
    }
};
