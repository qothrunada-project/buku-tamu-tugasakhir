<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('tamu', function (Blueprint $table) {

            $table->id();

            // Relasi
            $table->unsignedBigInteger('id_user')->nullable();
            $table->unsignedBigInteger('id_pejabat')->nullable();
            $table->unsignedBigInteger('id_tujuan')->nullable();

            // Data tamu
            $table->string('nama');
            $table->string('telepon')->nullable();
            $table->string('instansi')->nullable();
            $table->date('tanggal_kunjungan');
            $table->text('keperluan')->nullable();

            $table->timestamps();

            // Foreign Key User
            $table->foreign('id_user')
                ->references('id')
                ->on('users')
                ->nullOnDelete();

            // Foreign Key Pejabat
            $table->foreign('id_pejabat')
                ->references('id_pejabat')
                ->on('pejabat')
                ->nullOnDelete();

            // Foreign Key Tujuan
            $table->foreign('id_tujuan')
                ->references('id_tujuan')
                ->on('tujuan_kunjungan')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tamu');
    }
};
