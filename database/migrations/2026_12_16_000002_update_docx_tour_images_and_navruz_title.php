<?php

use App\Models\Tour;
use App\Support\PublicCatalogCache;
use Database\Seeders\TourSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('tours') && Schema::hasTable('tour_translations') && Tour::exists()) {
            foreach (TourSeeder::officialDocxTours() as $tourData) {
                TourSeeder::upsertTourRecord($tourData);
            }
        }

        if (config('filesystems.default') === 's3') {
            $disk = Storage::disk('s3');
            $files = glob(public_path('XT_content/tours/docx_*.jpg')) ?: [];
            foreach ($files as $fullPath) {
                $relative = 'XT_content/tours/' . basename($fullPath);
                $bytes = @file_get_contents($fullPath);
                if ($bytes !== false) {
                    $disk->put($relative, $bytes, 'public');
                }
            }
        }

        if (class_exists(PublicCatalogCache::class)) {
            PublicCatalogCache::flush();
        }
    }

    public function down(): void
    {
        // Image & title update migration is non-destructive.
    }
};

