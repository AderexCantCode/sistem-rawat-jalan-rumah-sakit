<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pembayarans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('resep_id')->constrained('reseps')->onDelete('cascade');
            $table->string('no_transaksi')->unique();
            $table->enum('jenis_pembayaran', ['bpjs', 'mandiri']);
            $table->decimal('total_biaya', 10, 2);
            $table->enum('status', ['pending', 'lunas', 'gagal'])->default('pending');
            $table->string('metode_pembayaran')->nullable(); // tunai, transfer, kartu
            $table->text('catatan')->nullable();
            $table->timestamp('waktu_bayar')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembayarans');
    }
};
