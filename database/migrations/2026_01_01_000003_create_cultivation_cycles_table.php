<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cultivation_cycles', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 30)->unique();
            $table->foreignId('pond_id')->constrained('ponds')->restrictOnDelete();
            $table->foreignId('fish_seed_id')->constrained('fish_seeds')->restrictOnDelete();
            $table->date('tanggal_tebar');
            $table->unsignedInteger('jumlah_tebar');
            $table->decimal('bobot_awal_g', 8, 2);
            $table->decimal('harga_jual_per_kg', 12, 2);
            $table->string('status', 20)->default('aktif'); // aktif | panen
            $table->date('tanggal_panen')->nullable();
            $table->decimal('hasil_panen_kg', 10, 2)->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cultivation_cycles');
    }
};
