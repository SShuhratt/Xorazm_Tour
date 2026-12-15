<?php

namespace App\Http\Controllers;

use App\Models\Transport;
use App\Support\PublicCatalogCache;
use Inertia\Inertia;

class TransportController extends Controller
{
    public function index(string $locale)
    {
        app()->setLocale($locale);
        $locales = PublicCatalogCache::locales($locale);

        $transports = PublicCatalogCache::remember("transports:index:{$locale}", static fn () => Transport::with([
            'translations' => static fn ($q) => $q->whereIn('locale', $locales),
            'mainImage',
        ])
            ->where('status', true)
            ->get());

        return Inertia::render('transports/index', [
            'transports' => $transports,
        ]);
    }

    public function show(string $locale, Transport $transport)
    {
        abort_unless($transport->status, 404);
        app()->setLocale($locale);
        $locales = PublicCatalogCache::locales($locale);

        $transport->load([
            'translations' => static fn ($q) => $q->whereIn('locale', $locales),
            'mainImage',
            'images',
        ]);

        return Inertia::render('transports/show', ['transport' => $transport]);
    }
}
