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
        Schema::create('sosial_akun', function (Blueprint $table) {
            $table->id();
            $table->string('phone');
            $table->string('whatsapp');
            $table->string('instagram');
            $table->string('facebook');
            $table->string('youtobe');
            $table->string('telegram');
            $table->string('email');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sosial_akun');
    }
};
