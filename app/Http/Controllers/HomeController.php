<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\Festival;
use App\Models\Hotel;
use App\Models\Tour;
use App\Support\PublicCatalogCache;
use Inertia\Inertia;

class HomeController extends Controller
{
    public function index($locale)
    {
        app()->setLocale($locale);
        $locales = PublicCatalogCache::locales($locale);
        $filterLocale = static fn ($q) => $q->whereIn('locale', $locales);

        $data = PublicCatalogCache::remember("home:{$locale}", static fn () => [
            'featuredTours' => Tour::with(['translations' => $filterLocale, 'mainImage'])
                ->where('status', 'active')
                ->ordered()
                ->take(4)
                ->get(),
            'cities' => City::with(['translations' => $filterLocale, 'mainImage'])
                ->where('status', true)
                ->get(),
            'festivals' => Festival::with(['translations' => $filterLocale, 'mainImage'])
                ->where('status', true)
                ->take(4)
                ->get(),
            'hotels' => Hotel::with(['translations' => $filterLocale, 'mainImage'])
                ->where('status', true)
                ->take(3)
                ->get(),
        ]);

        return Inertia::render('home', [
            ...$data,
            'locale' => app()->getLocale(),
        ]);
    }
}

