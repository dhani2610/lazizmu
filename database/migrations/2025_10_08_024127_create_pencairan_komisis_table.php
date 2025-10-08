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
        Schema::create('pencairan_komisis', function (Blueprint $table) {
            $table->id();
            $table->integer('affiliator_user_id');
            $table->string('nominal');
            $table->string('status');
            $table->string('bukti_tf_pencairan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pencairan_komisis');
    }
};
