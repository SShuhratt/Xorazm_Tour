<?php

namespace App\Http\Controllers;

use App\Models\Festival;
use App\Support\PublicCatalogCache;
use Inertia\Inertia;

class FestivalController extends Controller
{
    public function index(string $locale)
    {
        app()->setLocale($locale);
        $locales = PublicCatalogCache::locales($locale);

        $festivals = PublicCatalogCache::remember("festivals:index:{$locale}", static fn () => Festival::with([
            'translations' => static fn ($q) => $q->whereIn('locale', $locales),
            'mainImage',
            'images',
        ])
            ->where('status', true)
            ->get());

        return Inertia::render('festivals/index', [
            'festivals' => $festivals,
        ]);
    }

    public function show(string $locale, Festival $festival)
    {
        abort_unless($festival->status, 404);
        app()->setLocale($locale);
        $locales = PublicCatalogCache::locales($locale);

        $festival->load([
            'mainImage',
            'translations' => static fn ($q) => $q->whereIn('locale', $locales),
            'images',
        ]);

        return Inertia::render('festivals/show', [
            'festival' => $festival,
        ]);
    }
}
