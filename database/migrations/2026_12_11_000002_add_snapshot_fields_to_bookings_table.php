<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->unsignedInteger('infants_count')->default(0)->after('children_count');
            $table->decimal('unit_price', 12, 2)->nullable()->after('infants_count');
            $table->decimal('total_price', 12, 2)->nullable()->after('unit_price');
            $table->string('currency', 10)->nullable()->after('total_price');
            $table->text('notes')->nullable()->after('special_requests');
        });

        Schema::table('destinations', function (Blueprint $table) {
            $table->integer('sort_order')->default(0)->after('is_featured');
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['infants_count', 'unit_price', 'total_price', 'currency', 'notes']);
        });

        Schema::table('destinations', function (Blueprint $table) {
            $table->dropColumn('sort_order');
        });
    }
};
