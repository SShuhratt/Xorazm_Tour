<?php

use App\Models\Tour;
use App\Support\PublicCatalogCache;
use Database\Seeders\TourSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('tour_translations') && ! Schema::hasColumn('tour_translations', 'optional_addons')) {
            Schema::table('tour_translations', function (Blueprint $table) {
                $table->json('optional_addons')->nullable()->after('not_included');
            });
        }

        if (Schema::hasTable('tours') && Schema::hasTable('tour_translations') && Tour::exists()) {
            $officialTours = TourSeeder::officialDocxTours();
            $officialSlugs = array_column($officialTours, 'slug');

            Tour::whereNotIn('slug', $officialSlugs)->update(['status' => 'inactive']);

            foreach ($officialTours as $tourData) {
                TourSeeder::upsertTourRecord($tourData);
            }
        }

        if (class_exists(PublicCatalogCache::class)) {
            PublicCatalogCache::flush();
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('tour_translations') && Schema::hasColumn('tour_translations', 'optional_addons')) {
            Schema::table('tour_translations', function (Blueprint $table) {
                $table->dropColumn('optional_addons');
            });
        }
    }
};

