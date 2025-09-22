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
        Schema::create('transaksi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('donatur_id')->constrained('donatur')->onDelete('cascade');
            $table->foreignId('donasi_id')->constrained('donasi')->onDelete('cascade');
            $table->foreignId('bank_id')->constrained('bank')->onDelete('cascade');
            $table->decimal('jumlah', 15, 2);
            $table->integer('kode_unik');
            $table->decimal('total', 15, 2);
            $table->decimal('jumlah_transfer', 15, 2)->nullable();
            $table->enum('status', ['pending', 'success', 'failed'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksi');
    }
};
