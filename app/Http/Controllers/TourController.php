<?php

namespace App\Http\Controllers;

use App\Models\Tour;
use App\Support\PublicCatalogCache;
use Inertia\Inertia;

class TourController extends Controller
{
    public function index(string $locale)
    {
        app()->setLocale($locale);
        $locales = PublicCatalogCache::locales($locale);

        $tours = PublicCatalogCache::remember("tours:index:{$locale}", static fn () => Tour::with([
            'translations' => static fn ($q) => $q->whereIn('locale', $locales),
            'mainImage',
            'images',
        ])
            ->where('status', 'active')
            ->ordered()
            ->get());

        return Inertia::render('tours/index', [
            'tours' => $tours,
        ]);
    }

    public function show(string $locale, Tour $tour)
    {
        abort_unless($tour->status === 'active', 404);
        app()->setLocale($locale);
        $locales = PublicCatalogCache::locales($locale);
        $filterLocale = static fn ($q) => $q->whereIn('locale', $locales);

        $tour->load([
            'translations' => $filterLocale,
            'mainImage',
            'images',
            'cities.translations' => $filterLocale,
            'hotels.translations' => $filterLocale,
            'hotels.mainImage',
            'transports.translations' => $filterLocale,
            'transports.mainImage',
            'schedules' => function ($query) {
                $query->orderBy('day')->orderBy('time')->orderBy('id');
            },
            'schedules.translations' => $filterLocale,
            'schedules.mainImage',
            'schedules.images',
        ]);

        return Inertia::render('tours/show', [
            'tour' => $tour,
            'locale' => app()->getLocale(),
        ]);
    }
}
