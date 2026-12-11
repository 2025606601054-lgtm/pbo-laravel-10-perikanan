<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ponds', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 20)->unique();
            $table->string('nama');
            $table->string('jenis', 20); // air_tawar | air_payau
            $table->decimal('luas_m2', 10, 2);
            $table->decimal('kedalaman_m', 5, 2);
            $table->string('lokasi')->nullable();
            $table->string('status', 20)->default('aktif'); // aktif | perbaikan | nonaktif
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ponds');
    }
};
