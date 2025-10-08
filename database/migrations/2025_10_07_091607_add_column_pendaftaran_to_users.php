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
        Schema::table('users', function (Blueprint $table) {
            $table->string('alamat')->nullable();
            $table->longText('link_surat_lamaran')->nullable();
            $table->string('bank')->nullable();
            $table->string('nama_rekening')->nullable();
            $table->string('nomor_rekening')->nullable();
            $table->string('type')->nullable();
            $table->string('wa')->nullable();
            $table->string('status')->default('Active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('alamat');
            $table->dropColumn('link_surat_lamaran');
            $table->dropColumn('bank');
            $table->dropColumn('nama_rekening');
            $table->dropColumn('nomor_rekening');
            $table->dropColumn('type');
            $table->dropColumn('wa');
            $table->dropColumn('status');
        });
    }
};
