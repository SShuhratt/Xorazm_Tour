<?php

use App\Models\Image;
use App\Models\Tour;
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
        $tourId = DB::table('tours')->where('slug', 'navruz-eastern-fairytale')->value('id');
        if (! $tourId) {
            return;
        }

        $targetPath = 'XT_content/tours/navruz_khiva.jpg';
        $localAsset = public_path($targetPath);

        if (Image::publicDisk() === 's3' && file_exists($localAsset)) {
            $contents = file_get_contents($localAsset);
            if ($contents !== false && ! Storage::disk('s3')->exists($targetPath)) {
                Storage::disk('s3')->put($targetPath, $contents, 'public');
            }
        }

        DB::transaction(function () use ($tourId, $targetPath) {
            $existing = DB::table('images')
                ->where('imageable_type', Tour::class)
                ->where('imageable_id', $tourId)
                ->where('path', $targetPath)
                ->first();

            DB::table('images')
                ->where('imageable_type', Tour::class)
                ->where('imageable_id', $tourId)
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

                return;
            }

            $now = now();
            $imageId = DB::table('images')->insertGetId([
                'imageable_type' => Tour::class,
                'imageable_id' => $tourId,
                'path' => $targetPath,
                'is_main' => true,
                'order' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            $alts = [
                'en' => 'Navruz spring celebration in Ichan-Kala, Khiva',
                'ru' => 'Празднование Навруза в Ичан-Кале, Хива',
                'uz' => 'Xivadagi Ichan-Qal’ada Navro‘z bayrami',
            ];

            foreach ($alts as $locale => $alt) {
                DB::table('image_translations')->insert([
                    'image_id' => $imageId,
                    'locale' => $locale,
                    'alt' => $alt,
                ]);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $tourId = DB::table('tours')->where('slug', 'navruz-eastern-fairytale')->value('id');
        if (! $tourId) {
            return;
        }

        $imageId = DB::table('images')
            ->where('imageable_type', Tour::class)
            ->where('imageable_id', $tourId)
            ->where('path', 'XT_content/tours/navruz_khiva.jpg')
            ->value('id');

        if ($imageId) {
            DB::table('image_translations')->where('image_id', $imageId)->delete();
            DB::table('images')->where('id', $imageId)->delete();
        }
    }
};
