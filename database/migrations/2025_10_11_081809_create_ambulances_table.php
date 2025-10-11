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
        Schema::create('ambulances', function (Blueprint $table) {
            $table->id();
            $table->integer('id_user');
            $table->string('nik');
            $table->dateTime('tanggal_waktu_pemesanan');
            $table->string('nama');
            $table->string('tempat_lahir');
            $table->date('tgl_lahir');
            $table->string('no_tlp');
            $table->longText('deskripsi_sakit');
            $table->longText('alamat_penjemputan');
            $table->longText('alamat_rujukan');
            $table->enum('type',['pasien', 'jenazah']);
            $table->longText('alamat_rumah');
            $table->integer('status')->default(0)->comment('0: menunggu, 1: diproses, 2: selesai, 3: dibatalkan');
            $table->json('id_driver')->nullable();
            $table->integer('id_unit')->nullable()->comment('id unit mobil ambulance');
            $table->dateTime('tanggal_waktu_perjalanan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ambulances');
    }
};
