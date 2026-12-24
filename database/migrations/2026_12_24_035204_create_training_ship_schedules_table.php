<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('training_ship_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('training_ship_id')->constrained()->restrictOnDelete();
            $table->foreignId('maritime_course_id')->constrained()->restrictOnDelete();
            $table->string('departure_port');
            $table->string('destination');
            $table->date('departure_date');
            $table->date('return_date');
            $table->unsignedInteger('quota');
            $table->string('status', 20); // terjadwal|berlayar|selesai|batal
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['status', 'departure_date']);
            $table->index('departure_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('training_ship_schedules');
    }
};
