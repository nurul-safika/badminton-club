<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Ubah menjadi VARCHAR agar bisa diisi apapun
        Schema::table('anggotas', function (Blueprint $table) {
            $table->string('level', 50)->change();
        });
    }

    public function down(): void
    {
        // Kembalikan ke ENUM jika diperlukan
        Schema::table('anggotas', function (Blueprint $table) {
            $table->enum('level', ['Pemula', 'Menengah', 'Lanjutan'])->change();
        });
    }
};