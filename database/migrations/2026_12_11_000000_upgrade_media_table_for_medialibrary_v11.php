<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Adds the columns that spatie/laravel-medialibrary v8+ expects on the media table.
 * The app moved from v7 to v11 as part of the Laravel 13 upgrade.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('media')) {
            return;
        }

        Schema::table('media', function (Blueprint $table) {
            if (! Schema::hasColumn('media', 'uuid')) {
                $table->uuid('uuid')->nullable()->unique()->after('model_id');
            }
            if (! Schema::hasColumn('media', 'conversions_disk')) {
                $table->string('conversions_disk')->nullable()->after('disk');
            }
            if (! Schema::hasColumn('media', 'generated_conversions')) {
                $table->json('generated_conversions')->nullable()->after('custom_properties');
            }
        });

        // Existing rows used the same disk for conversions, and their conversions
        // were tracked in custom_properties, so start them with an empty list.
        if (Schema::hasColumn('media', 'disk')) {
            DB::table('media')->whereNull('conversions_disk')->update(['conversions_disk' => DB::raw('disk')]);
        }
        DB::table('media')->whereNull('generated_conversions')->update(['generated_conversions' => '[]']);
    }

    public function down(): void
    {
        if (! Schema::hasTable('media')) {
            return;
        }

        Schema::table('media', function (Blueprint $table) {
            foreach (['uuid', 'conversions_disk', 'generated_conversions'] as $column) {
                if (Schema::hasColumn('media', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
