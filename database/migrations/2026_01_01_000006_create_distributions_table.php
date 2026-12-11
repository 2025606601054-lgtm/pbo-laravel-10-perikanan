<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('distributions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cultivation_cycle_id')->constrained('cultivation_cycles')->cascadeOnDelete();
            $table->string('tujuan'); // nama pembeli / pasar / pengepul
            $table->string('kota')->nullable();
            $table->date('tanggal_kirim');
            $table->decimal('jumlah_kg', 10, 2);
            $table->decimal('harga_per_kg', 12, 2);
            $table->string('status', 20)->default('dijadwalkan'); // dijadwalkan | dikirim | selesai
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('distributions');
    }
};
