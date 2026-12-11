<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('feeding_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cultivation_cycle_id')->constrained('cultivation_cycles')->cascadeOnDelete();
            $table->date('tanggal');
            $table->string('jam', 5); // HH:MM
            $table->string('jenis_pakan');
            $table->decimal('jumlah_kg', 8, 2);
            $table->string('status', 20)->default('menunggu'); // menunggu | selesai
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('feeding_schedules');
    }
};
