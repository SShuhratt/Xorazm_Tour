<?php

use App\Models\Festival;
use App\Models\FestivalTranslation;
use App\Models\Hotel;
use App\Models\HotelTranslation;
use App\Support\PublicCatalogCache;
use Database\Seeders\FestivalSeeder;
use Database\Seeders\HotelSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('hotels') && Schema::hasTable('hotel_translations')) {
            foreach (HotelSeeder::seedData() as $cityHotels) {
                foreach ($cityHotels as $hotelData) {
                    $hotel = Hotel::where('slug', $hotelData['slug'])->first();
                    if (! $hotel) {
                        continue;
                    }

                    foreach ($hotelData['translations'] as $locale => $trans) {
                        $existing = HotelTranslation::where('hotel_id', $hotel->id)
                            ->where('locale', $locale)
                            ->first();

                        if (! $existing) {
                            HotelTranslation::create([
                                'hotel_id' => $hotel->id,
                                'locale' => $locale,
                                'title' => $trans['title'],
                                'address' => $trans['address'],
                                'description' => $trans['description'],
                                'amenities' => $trans['amenities'],
                                'rooms' => $trans['rooms'],
                            ]);

                            continue;
                        }

                        $updates = [];
                        if (empty($existing->amenities)) {
                            $updates['amenities'] = $trans['amenities'];
                        }
                        if (empty($existing->rooms) || $locale === 'uz') {
                            $updates['rooms'] = $trans['rooms'];
                        }
                        if ($updates !== []) {
                            $existing->update($updates);
                        }
                    }
                }
            }
        }

        if (Schema::hasTable('festivals') && Schema::hasTable('festival_translations')) {
            foreach (FestivalSeeder::seedData() as $cityFestivals) {
                foreach ($cityFestivals as $festivalData) {
                    $festival = Festival::where('slug', $festivalData['slug'])->first();
                    if (! $festival) {
                        continue;
                    }

                    foreach ($festivalData['translations'] as $locale => $trans) {
                        $existing = FestivalTranslation::where('festival_id', $festival->id)
                            ->where('locale', $locale)
                            ->first();

                        if (! $existing) {
                            FestivalTranslation::create([
                                'festival_id' => $festival->id,
                                'locale' => $locale,
                                'title' => $trans['title'],
                                'description' => $trans['description'],
                                'event_season' => $trans['event_season'],
                                'festival_type' => $trans['festival_type'],
                                'highlight' => $trans['highlight'],
                            ]);

                            continue;
                        }

                        $updates = [];
                        if (empty($existing->event_season)) {
                            $updates['event_season'] = $trans['event_season'];
                        }
                        if (empty($existing->festival_type)) {
                            $updates['festival_type'] = $trans['festival_type'];
                        }
                        if (empty($existing->highlight)) {
                            $updates['highlight'] = $trans['highlight'];
                        }
                        if ($locale === 'uz' && $existing->title === 'Qovun sayli (Melon Festival)') {
                            $updates['title'] = $trans['title'];
                        }
                        if ($updates !== []) {
                            $existing->update($updates);
                        }
                    }
                }
            }
        }

        if (class_exists(PublicCatalogCache::class)) {
            PublicCatalogCache::flush();
        }
    }

    public function down(): void
    {
        // Data backfill migration is non-destructive and irreversible.
    }
};

