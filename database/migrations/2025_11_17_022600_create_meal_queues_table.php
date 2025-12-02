<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('meal_queues', function (Blueprint $table) {
            $table->id();

            // relasi ke users & events
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('event_id')->constrained()->onDelete('cascade');

            // sesi & status antrian
            $table->string('meal_session')->nullable(); // contoh: pagi / siang / malam
            $table->enum('status', ['dalam antrian', 'selesai'])->default('dalam antrian');

            // jam ambil
            $table->timestamp('meal_time')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('meal_queues');
    }
};
