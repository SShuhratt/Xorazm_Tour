<?php

namespace App\Http\Controllers;

use App\Models\Hotel;
use App\Support\PublicCatalogCache;
use Inertia\Inertia;

class HotelController extends Controller
{
    public function index(string $locale)
    {
        app()->setLocale($locale);
        $locales = PublicCatalogCache::locales($locale);
        $filterLocale = static fn ($q) => $q->whereIn('locale', $locales);

        $hotels = PublicCatalogCache::remember("hotels:index:{$locale}", static fn () => Hotel::with([
            'translations' => $filterLocale,
            'mainImage',
            'images',
            'city.translations' => $filterLocale,
        ])
            ->where('status', true)
            ->get());

        return Inertia::render('hotels/index', [
            'hotels' => $hotels,
        ]);
    }

    public function show(string $locale, Hotel $hotel)
    {
        abort_unless($hotel->status, 404);
        app()->setLocale($locale);
        $locales = PublicCatalogCache::locales($locale);
        $filterLocale = static fn ($q) => $q->whereIn('locale', $locales);

        $hotel->load([
            'translations' => $filterLocale,
            'mainImage',
            'images',
            'city.translations' => $filterLocale,
        ]);

        return Inertia::render('hotels/show', ['hotel' => $hotel, 'locale' => app()->getLocale()]);
    }
}
