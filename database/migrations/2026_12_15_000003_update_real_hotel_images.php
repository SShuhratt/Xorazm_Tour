<?php

use App\Models\Hotel;
use App\Models\Image;
use App\Support\PublicCatalogCache;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $hotelMainImages = [
            'orient-star-khiva' => 'XT_content/hotels/orient-star-khiva.jpg',
            'asia-khiva' => 'XT_content/hotels/asia-khiva.jpg',
            'zarafshan-khiva' => 'XT_content/hotels/zarafshan-khiva.jpg',
            'registan-plaza' => 'XT_content/hotels/registan-plaza.jpg',
            'emirhan-hotel' => 'XT_content/hotels/emirhan-hotel.jpg',
            'silk-road-empire' => 'XT_content/hotels/silk-road-empire.jpg',
            'lyabi-house' => 'XT_content/hotels/lyabi-house.jpg',
            'komil-hotel' => 'XT_content/hotels/komil-hotel.jpg',
            'amulett-hotel' => 'XT_content/hotels/amulett-hotel.jpg',
            'hyatt-regency' => 'XT_content/hotels/hyatt-regency.jpg',
            'lotte-hotel' => 'XT_content/hotels/lotte-hotel.jpg',
            'city-palace' => 'XT_content/hotels/city-palace.jpg',
        ];

        $compressedAssets = [
            'XT_content/tours/navruz_khiva.jpg',
            'XT_content/tours/chor_minor.jpg',
            'XT_content/national-dishes/namangan_qozon_kabob.jpg',
            'XT_content/national-dishes/navoiy_qovurdoq.jpg',
            'XT_content/national-dishes/surxondaryo_tandir.jpg',
            'XT_content/national-dishes/sirdaryo_baliq.jpg',
            'XT_content/national-dishes/qashqadaryo_tandir.jpg',
            'XT_content/national-dishes/jizzax_somsa.jpg',
            'XT_content/national-dishes/jujeri_gurtik.jpg',
            'XT_content/national-dishes/andijon_dimlama.jpg',
        ];

        if (Image::publicDisk() === 's3') {
            foreach (array_merge(array_values($hotelMainImages), $compressedAssets) as $relPath) {
                $localAsset = public_path($relPath);
                if (file_exists($localAsset)) {
                    $contents = file_get_contents($localAsset);
                    if ($contents !== false) {
                        Storage::disk('s3')->put($relPath, $contents, 'public');
                    }
                }
            }
        }

        $now = now();

        DB::transaction(function () use ($hotelMainImages, $now) {
            foreach ($hotelMainImages as $slug => $targetPath) {
                $hotelId = DB::table('hotels')->where('slug', $slug)->value('id');
                if (! $hotelId) {
                    continue;
                }

                // Remove old Uzbekistan-map and unrelated festival placeholders from hotel galleries
                $placeholderIds = DB::table('images')
                    ->where('imageable_type', Hotel::class)
                    ->where('imageable_id', $hotelId)
                    ->whereIn('path', [
                        'XT_content/other/photo_2021-04-26_15-05-20.jpg',
                        'XT_content/other/photo_2023-03-17_13-56-03.jpg',
                    ])
                    ->pluck('id');

                if ($placeholderIds->isNotEmpty()) {
                    DB::table('image_translations')->whereIn('image_id', $placeholderIds)->delete();
                    DB::table('images')->whereIn('id', $placeholderIds)->delete();
                }

                $existing = DB::table('images')
                    ->where('imageable_type', Hotel::class)
                    ->where('imageable_id', $hotelId)
                    ->where('path', $targetPath)
                    ->first();

                DB::table('images')
                    ->where('imageable_type', Hotel::class)
                    ->where('imageable_id', $hotelId)
                    ->update([
                        'is_main' => false,
                        'order' => DB::raw('"order" + 1'),
                    ]);

                if ($existing) {
                    DB::table('images')
                        ->where('id', $existing->id)
                        ->update([
                            'is_main' => true,
                            'order' => 1,
                        ]);
                } else {
                    $imageId = DB::table('images')->insertGetId([
                        'imageable_type' => Hotel::class,
                        'imageable_id' => $hotelId,
                        'path' => $targetPath,
                        'is_main' => true,
                        'order' => 1,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);

                    foreach (['en', 'ru', 'uz'] as $loc) {
                        DB::table('image_translations')->insert([
                            'image_id' => $imageId,
                            'locale' => $loc,
                            'alt' => ucwords(str_replace('-', ' ', $slug)),
                        ]);
                    }
                }
            }
        });

        PublicCatalogCache::flush();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Keep hotel images intact on rollback
    }
};

