<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ship_positions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('training_ship_id')->constrained()->cascadeOnDelete();
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->decimal('speed_knots', 5, 2)->default(0);
            $table->unsignedSmallInteger('heading')->default(0);
            $table->timestamp('recorded_at');
            $table->timestamps();

            $table->index(['training_ship_id', 'recorded_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ship_positions');
    }
};
