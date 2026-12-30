<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pembayaran_verifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pembayaran_id')->constrained('pembayarans')->cascadeOnDelete();
            $table->foreignId('admin_id')->constrained('users')->restrictOnDelete();
            $table->enum('aksi', ['verify', 'reject']);
            $table->text('catatan')->nullable();
            $table->timestamp('verified_at');
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('pembayaran_verifications');
    }
};
