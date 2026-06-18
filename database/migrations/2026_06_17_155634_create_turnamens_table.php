<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('turnamens', function (Blueprint $table) {
            $table->id();
            $table->string('nama_turnamen');
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->enum('kategori', ['Tunggal', 'Ganda', 'Beregu']);
            $table->enum('status', ['Akan Datang', 'Berlangsung', 'Selesai'])->default('Akan Datang');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('turnamens');
    }
};