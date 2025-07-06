<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tracks', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug');
            $table->string('cover_path')->nullable();
            $table->string('audio_path');
            $table->string('file_name');
            $table->string('file_type');
            $table->string('codec_name');
            $table->integer('bit_rate');
            $table->integer('sample_rate');
            $table->integer('duration');

            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->foreignId('artist_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('genre_id')->nullable()->constrained('categories')->nullOnDelete();

            $table->unique(['slug']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tracks');
    }
};
