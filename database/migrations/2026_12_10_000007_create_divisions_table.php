<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('divisions', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('tagline')->nullable();
            $table->string('icon')->default('fas fa-map-marked-alt');
            $table->string('image')->nullable();
            $table->text('description')->nullable();
            $table->json('districts')->nullable();
            $table->json('highlights')->nullable();
            $table->json('destination_slugs')->nullable();
            $table->json('tour_slugs')->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('divisions');
    }
};
