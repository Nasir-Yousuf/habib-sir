<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $replacements = [
            'assets/images/package-7.jpg' => 'assets/images/package-7.webp',
            'assets/images/package-8.jpg' => 'assets/images/package-8.webp',
        ];

        foreach ($replacements as $old => $new) {
            if (! file_exists(public_path($new))) {
                continue;
            }

            if (Schema::hasTable('tours')) {
                DB::table('tours')
                    ->where('featured_image', $old)
                    ->update(['featured_image' => $new]);
            }

            if (Schema::hasTable('galleries')) {
                DB::table('galleries')
                    ->where('image_path', $old)
                    ->update(['image_path' => $new]);
            }
        }
    }

    public function down(): void
    {
        $reverts = [
            'assets/images/package-7.webp' => 'assets/images/package-7.jpg',
            'assets/images/package-8.webp' => 'assets/images/package-8.jpg',
        ];

        foreach ($reverts as $new => $old) {
            if (! file_exists(public_path($old))) {
                continue;
            }

            if (Schema::hasTable('tours')) {
                DB::table('tours')
                    ->where('featured_image', $new)
                    ->update(['featured_image' => $old]);
            }

            if (Schema::hasTable('galleries')) {
                DB::table('galleries')
                    ->where('image_path', $new)
                    ->update(['image_path' => $old]);
            }
        }
    }
};
