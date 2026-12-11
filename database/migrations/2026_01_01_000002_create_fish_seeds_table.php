<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fish_seeds', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('spesies')->nullable();
            $table->string('jenis_air', 20); // air_tawar | air_payau
            $table->string('supplier')->nullable();
            $table->decimal('harga_per_ekor', 10, 2);
            $table->unsignedInteger('masa_pemeliharaan_hari');
            $table->decimal('target_bobot_panen_g', 8, 2);
            $table->decimal('target_survival_rate', 5, 2); // persen
            $table->decimal('target_fcr', 4, 2)->default(1.2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fish_seeds');
    }
};
