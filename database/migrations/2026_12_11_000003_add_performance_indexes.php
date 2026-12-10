<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->index(['status', 'created_at']);
            $table->index('customer_email');
        });

        Schema::table('tours', function (Blueprint $table) {
            $table->index(['is_active', 'is_featured']);
            $table->index('duration_days');
            $table->index('starting_price');
        });

        Schema::table('blogs', function (Blueprint $table) {
            $table->index(['is_published', 'published_at']);
        });

        Schema::table('contact_messages', function (Blueprint $table) {
            $table->index('is_read');
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropIndex(['status', 'created_at']);
            $table->dropIndex(['customer_email']);
        });

        Schema::table('tours', function (Blueprint $table) {
            $table->dropIndex(['is_active', 'is_featured']);
            $table->dropIndex(['duration_days']);
            $table->dropIndex(['starting_price']);
        });

        Schema::table('blogs', function (Blueprint $table) {
            $table->dropIndex(['is_published', 'published_at']);
        });

        Schema::table('contact_messages', function (Blueprint $table) {
            $table->dropIndex(['is_read']);
        });
    }
};
