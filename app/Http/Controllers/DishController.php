<?php

namespace App\Http\Controllers;

use App\Models\Dish;
use App\Support\PublicCatalogCache;
use Inertia\Inertia;

class DishController extends Controller
{
    public function index(string $locale)
    {
        app()->setLocale($locale);
        $locales = PublicCatalogCache::locales($locale);

        $dishes = PublicCatalogCache::remember("dishes:index:{$locale}", static fn () => Dish::with([
            'translations' => static fn ($q) => $q->whereIn('locale', $locales),
            'mainImage',
            'images',
        ])
            ->where('status', true)
            ->get());

        return Inertia::render('dishes/index', [
            'dbDishes' => $dishes,
        ]);
    }

    public function show(string $locale, string $slug)
    {
        app()->setLocale($locale);
        $locales = PublicCatalogCache::locales($locale);

        $dish = Dish::with([
            'translations' => static fn ($q) => $q->whereIn('locale', $locales),
            'mainImage',
            'images',
        ])
            ->where('slug', $slug)
            ->where('status', true)
            ->first();

        abort_unless((bool) $dish, 404);

        return Inertia::render('dishes/show', [
            'slug' => $slug,
            'dbDish' => $dish,
        ]);
    }
}
