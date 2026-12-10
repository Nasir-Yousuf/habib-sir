<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('partners', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('role');
            $table->string('experience')->nullable();
            $table->string('photo')->nullable();
            $table->json('tags')->nullable();
            $table->json('bios')->nullable();
            $table->json('roles')->nullable();
            $table->string('edu_title')->nullable();
            $table->string('edu_desc')->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('partners');
    }
};
