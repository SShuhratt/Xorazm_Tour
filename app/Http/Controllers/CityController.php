<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Support\PublicCatalogCache;
use Inertia\Inertia;

class CityController extends Controller
{
    public function index(string $locale)
    {
        app()->setLocale($locale);
        $locales = PublicCatalogCache::locales($locale);

        $cities = PublicCatalogCache::remember("cities:index:{$locale}", static fn () => City::with([
            'translations' => static fn ($q) => $q->whereIn('locale', $locales),
            'mainImage',
            'images',
        ])
            ->where('status', true)
            ->get());

        return Inertia::render('cities/index', [
            'cities' => $cities,
        ]);
    }

    public function show(string $locale, City $city)
    {
        abort_unless($city->status, 404);
        app()->setLocale($locale);
        $locales = PublicCatalogCache::locales($locale);
        $filterLocale = static fn ($q) => $q->whereIn('locale', $locales);

        $city->load([
            'translations' => $filterLocale,
            'mainImage',
            'images',
            'tours' => fn ($q) => $q->where('status', 'active')->with(['translations' => $filterLocale, 'mainImage']),
        ]);

        return Inertia::render('cities/show', ['city' => $city, 'locale' => app()->getLocale()]);
    }
}
