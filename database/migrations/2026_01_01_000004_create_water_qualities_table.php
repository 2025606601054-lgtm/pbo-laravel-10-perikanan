<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('water_qualities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pond_id')->constrained('ponds')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('tanggal_ukur');
            $table->decimal('ph', 4, 2);
            $table->decimal('suhu', 5, 2);
            $table->decimal('oksigen_terlarut', 5, 2);
            $table->decimal('amonia', 6, 3);
            $table->decimal('salinitas', 5, 2)->nullable();
            $table->string('status', 20)->default('baik'); // baik | waspada | buruk
            $table->text('catatan_evaluasi')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('water_qualities');
    }
};
