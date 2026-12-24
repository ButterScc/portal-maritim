<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('tipe', 20); // berita | pengumuman
            $table->text('excerpt');
            $table->json('body');
            $table->string('image');
            $table->string('author');
            $table->timestamp('published_at')->nullable();
            $table->timestamps();

            $table->index(['tipe', 'published_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
