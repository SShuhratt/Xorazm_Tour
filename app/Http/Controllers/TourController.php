<?php

namespace App\Http\Controllers;

use App\Models\Tour;
use Inertia\Inertia;

class TourController extends Controller
{
    public function index(string $locale)
    {
        app()->setLocale($locale);
        $tours = Tour::with(['translations', 'mainImage', 'images'])
            ->where('status', 'active')
            ->ordered()
            ->get();

        return Inertia::render('tours/index', [
            'tours' => $tours,
        ]);
    }

    public function show(string $locale, Tour $tour)
    {
        abort_unless($tour->status === 'active', 404);
        app()->setLocale($locale);
        $tour->load([
            'translations',
            'mainImage',
            'images',
            'cities.translations',
            'hotels.translations',
            'hotels.mainImage',
            'transports.translations',
            'schedules' => function($query) {
                $query->orderBy('day')->orderBy('time');
            },
            'schedules.translations',
            'schedules.mainImage',
            'schedules.images',
        ]);

        return Inertia::render('tours/show', [
            'tour' => $tour,
            'locale' => app()->getLocale(),
        ]);
    }
}
