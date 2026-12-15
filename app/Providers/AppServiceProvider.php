<?php

namespace App\Providers;

use App\Models\City;
use App\Models\Dish;
use App\Models\Festival;
use App\Models\Hotel;
use App\Models\Image;
use App\Models\Tour;
use App\Models\Transport;
use App\Support\PublicCatalogCache;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        foreach ([Tour::class, City::class, Festival::class, Hotel::class, Transport::class, Dish::class, Image::class] as $modelClass) {
            $modelClass::saved(static fn () => PublicCatalogCache::flush());
            $modelClass::deleted(static fn () => PublicCatalogCache::flush());
        }
    }
}
