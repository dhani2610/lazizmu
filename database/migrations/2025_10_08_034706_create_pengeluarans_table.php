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
        Schema::create('pengeluarans', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal')->nullable();
            $table->longText('keterangan')->nullable();
            $table->string('tipe')->nullable();
            $table->string('pembayaran')->nullable();
            $table->string('asnaf')->nullable();
            $table->string('jenis')->nullable();
            $table->string('program')->nullable();
            $table->string('kredit')->nullable();
            $table->string('saldo')->nullable();
            $table->string('latitude')->nullable();
            $table->string('longitude')->nullable();
            $table->string('bulan_tahun')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengeluarans');
    }
};
