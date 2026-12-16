<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\Hotel;
use App\Models\Image;
use App\Models\Tour;
use App\Models\TourSchedule;
use App\Models\TourScheduleTranslation;
use App\Models\TourTranslation;
use App\Models\Transport;
use Illuminate\Database\Seeder;

class TourSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $defaultIncluded = [
            'en' => [
                'Double hotel accommodation (4 nights + early check-in) with breakfast',
                'All meet-and-greet services and transfers during excursions in a comfortable, air-conditioned minibus',
                'Guide services (4 days)',
                'Entrance fees to museums and attractions',
                'Melon tasting',
                'Meals: 2 lunches (including a masterclass) and 2 dinners, as specified in the tour program',
                'Folklore concert',
            ],
            'ru' => [
                'Двухместное проживание в отеле (4 ночи + ранний заезд) с завтраком',
                'Все встречи/проводы и трансферы на экскурсиях в комфортабельном микроавтобусе с кондиционером',
                'Услуги гида (4 дня)',
                'Входные билеты в музеи и достопримечательности',
                'Дегустация дыни',
                'Питание: 2 обеда (включая мастер-класс) и 2 ужина по программе',
                'Фольклорный концерт',
            ],
            'uz' => [
                'Mehmonxonada 2 kishilik joylashish (4 kecha + erta kirish) va nonushta',
                'Qulay, konditsionerli mikroavtobusda kutib olish/kuzatish va barcha ekskursiya transferlari',
                'Gid xizmatlari (4 kun)',
                'Muzeylar va tarixiy obidalarga kirish chiptalari',
                'Qovun tatib ko\'rish (degustatsiya)',
                'Ovqatlanish: dastur bo\'yicha 2 tushlik (master-klass bilan) va 2 kechki ovqat',
                'Folklor konsert dasturi',
            ],
        ];

        $defaultNotIncluded = [
            'en' => [
                'Airfare',
                'Meals (2 lunches and 2 dinners): guides recommend restaurants and book tables for the group, but payment is made on-site based on actual consumption',
                'Camel riding and boat trips on Lake Akchakul: paid separately on-site (approx. $10 per person)',
                'Additional services at the Arda Khiva complex',
            ],
            'ru' => [
                'Авиабилеты',
                'Питание (2 обеда и 2 ужина): гиды рекомендуют рестораны и бронируют столы, оплата на месте по чеку',
                'Катание на верблюдах и прогулка на лодке по озеру Акчакуль (оплачивается на месте, ~$10 с чел)',
                'Дополнительные платные услуги в комплексе Арда Хива',
            ],
            'uz' => [
                'Aviachiptalar',
                'Dasturda ko\'rsatilmagan ovqatlanish (2 tushlik va 2 kechki ovqat joyida to\'lanadi)',
                'Aqchako\'l ko\'lida tuya minish va qayiqda sayr qilish (joyida to\'lanadi, ~kishiga $10)',
                'Arda Xiva majmuasidagi qo\'shimcha pullik xizmatlar',
            ],
        ];

        $defaultPricingTiers = [
            'en' => [
                ['group_size' => '4 – 6 people', 'price_per_person' => 600],
                ['group_size' => '8 – 10 people', 'price_per_person' => 550],
                ['group_size' => '12 – 14 people', 'price_per_person' => 500],
            ],
            'ru' => [
                ['group_size' => '4 – 6 человек', 'price_per_person' => 600],
                ['group_size' => '8 – 10 человек', 'price_per_person' => 550],
                ['group_size' => '12 – 14 человек', 'price_per_person' => 500],
            ],
            'uz' => [
                ['group_size' => '4 – 6 kishi', 'price_per_person' => 600],
                ['group_size' => '8 – 10 kishi', 'price_per_person' => 550],
                ['group_size' => '12 – 14 kishi', 'price_per_person' => 500],
            ],
        ];

        $tours = [
            [
                'slug' => 'classic-uzbekistan',
                'status' => 'inactive',
                'category' => 'cultural',
                'cost' => 600,
                'max_group_size' => 14,
                'single_supplement' => 100,
                'pricing_tiers' => $defaultPricingTiers['en'],
                'cities' => ['khiva', 'bukhara', 'samarkand'],
                'transports' => ['tourist-bus', 'afrosiyob-train'],
                'images' => [
                    'XT_content/tours/ark_bukhara.jpg',
                    'XT_content/tours/registan.jpg',
                    'XT_content/khiva/Photos/khiva1.jpg',
                ],
                'translations' => [
                    'en' => [
                        'title' => 'Classic Uzbekistan Tour',
                        'route' => 'Khiva – Bukhara – Samarkand',
                        'custom_transport' => 'Plane, air-conditioned minibus',
                        'duration' => 7,
                        'description' => 'Discover the ancient Silk Road cities of Uzbekistan with full service and comfort.',
                        'included' => $defaultIncluded['en'],
                        'not_included' => $defaultNotIncluded['en'],
                    ],
                    'ru' => [
                        'title' => 'Классический тур по Узбекистану',
                        'route' => 'Хива – Бухара – Самарканд',
                        'custom_transport' => 'Самолет, комфортабельный микроавтобус с кондиционером',
                        'duration' => 7,
                        'description' => 'Путешествие по древним городам Великого Шелкового пути с полным сопровождением.',
                        'included' => $defaultIncluded['ru'],
                        'not_included' => $defaultNotIncluded['ru'],
                    ],
                    'uz' => [
                        'title' => 'Klassik O‘zbekiston sayohati',
                        'route' => 'Xiva – Buxoro – Samarqand',
                        'custom_transport' => 'Samolyot, konditsionerli mikroavtobus',
                        'duration' => 7,
                        'description' => 'Buyuk Ipak yo‘lining qadimiy shaharlarini to‘liq xizmat va qulaylik bilan kashf eting.',
                        'included' => $defaultIncluded['uz'],
                        'not_included' => $defaultNotIncluded['uz'],
                    ],
                ],
            ],
            [
                'slug' => 'khiva-bukhara-tashkent',
                'status' => 'inactive',
                'category' => 'adventure',
                'cost' => 650,
                'max_group_size' => 14,
                'single_supplement' => 120,
                'pricing_tiers' => [
                    ['group_size' => '4 – 6 people', 'price_per_person' => 650],
                    ['group_size' => '8 – 10 people', 'price_per_person' => 590],
                    ['group_size' => '12 – 14 people', 'price_per_person' => 530],
                ],
                'cities' => ['khiva', 'bukhara', 'tashkent'],
                'transports' => ['tourist-bus', 'afrosiyob-train'],
                'images' => [
                    'XT_content/khiva/Photos/khiva2.jpg',
                    'XT_content/tours/chor_minor.jpg',
                    'XT_content/tours/chorsu.jpg',
                ],
                'translations' => [
                    'en' => [
                        'title' => 'Khiva-Bukhara-Tashkent Adventure',
                        'route' => 'Khiva – Bukhara – Tashkent',
                        'custom_transport' => 'High-speed Afrosiyob train, air-conditioned bus',
                        'duration' => 8,
                        'description' => 'Experience Uzbekistan’s highlights including the modern capital and historic desert fortresses.',
                        'included' => $defaultIncluded['en'],
                        'not_included' => $defaultNotIncluded['en'],
                    ],
                    'ru' => [
                        'title' => 'Приключение Хива-Бухара-Ташкент',
                        'route' => 'Хива – Бухара – Ташкент',
                        'custom_transport' => 'Скоростной поезд Афросиаб, автобус с кондиционером',
                        'duration' => 8,
                        'description' => 'Путешествие по основным достопримечательностям Узбекистана, включая столицу.',
                        'included' => $defaultIncluded['ru'],
                        'not_included' => $defaultNotIncluded['ru'],
                    ],
                    'uz' => [
                        'title' => 'Xiva-Buxoro-Toshkent sarguzashti',
                        'route' => 'Xiva – Buxoro – Toshkent',
                        'custom_transport' => 'Tezkor Afrosiyob poyezdi, qulay avtobus',
                        'duration' => 8,
                        'description' => 'O‘zbekistonning eng diqqatga sazovor joylarini, poytaxtni ham kashf eting.',
                        'included' => $defaultIncluded['uz'],
                        'not_included' => $defaultNotIncluded['uz'],
                    ],
                ],
            ],
            [
                'slug' => 'samarkand-tashkent-bukhara',
                'status' => 'inactive',
                'category' => 'premium',
                'cost' => 580,
                'max_group_size' => 12,
                'single_supplement' => 90,
                'pricing_tiers' => $defaultPricingTiers['en'],
                'cities' => ['samarkand', 'tashkent', 'bukhara'],
                'transports' => ['afrosiyob-train', 'tourist-bus'],
                'images' => [
                    'XT_content/tours/shah_zinda.jpg',
                    'XT_content/toshkent/photos/photo_2025-12-31_23-17-37.jpg',
                    'XT_content/bukhara/photos/bukhara1.jpg',
                ],
                'translations' => [
                    'en' => [
                        'title' => 'Samarkand-Tashkent-Bukhara Highlights',
                        'route' => 'Samarkand – Tashkent – Bukhara',
                        'custom_transport' => 'Plane, air-conditioned minibus',
                        'duration' => 7,
                        'description' => 'Visit iconic sites across Uzbekistan’s cultural heart.',
                        'included' => $defaultIncluded['en'],
                        'not_included' => $defaultNotIncluded['en'],
                    ],
                    'ru' => [
                        'title' => 'Основные достопримечательности Самарканд-Ташкент-Бухара',
                        'route' => 'Самарканд – Ташкент – Бухара',
                        'custom_transport' => 'Самолет, микроавтобус с кондиционером',
                        'duration' => 7,
                        'description' => 'Посетите культовые места в культурном сердце Узбекистана.',
                        'included' => $defaultIncluded['ru'],
                        'not_included' => $defaultNotIncluded['ru'],
                    ],
                    'uz' => [
                        'title' => 'Samarqand-Toshkent-Buxoro asosiy diqqatga sazovor joylar',
                        'route' => 'Samarqand – Toshkent – Buxoro',
                        'custom_transport' => 'Samolyot, qulay mikroavtobus',
                        'duration' => 7,
                        'description' => 'O‘zbekistonning madaniy yuragidagi mashhur joylarni ziyorat qiling.',
                        'included' => $defaultIncluded['uz'],
                        'not_included' => $defaultNotIncluded['uz'],
                    ],
                ],
            ],
            [
                'slug' => 'khiva-tashkent-tour',
                'status' => 'inactive',
                'category' => 'adventure',
                'cost' => 500,
                'max_group_size' => 14,
                'single_supplement' => 80,
                'pricing_tiers' => $defaultPricingTiers['en'],
                'cities' => ['khiva', 'tashkent'],
                'transports' => ['tourist-bus'],
                'images' => [
                    'XT_content/toshkent/photos/photo_2025-12-31_23-17-37.jpg',
                    'XT_content/khiva/Photos/khiva4.jpg',
                    'XT_content/tours/chorsu.jpg',
                ],
                'translations' => [
                    'en' => [
                        'title' => 'Khiva to Tashkent Express',
                        'route' => 'Khiva – Tashkent',
                        'custom_transport' => 'Domestic flight & Mercedes Sprinter',
                        'duration' => 5,
                        'description' => 'Quick tour from the ancient west to the capital.',
                        'included' => $defaultIncluded['en'],
                        'not_included' => $defaultNotIncluded['en'],
                    ],
                    'ru' => [
                        'title' => 'Экспресс Хива-Ташкент',
                        'route' => 'Хива – Ташкент',
                        'custom_transport' => 'Внутренний авиаперелет и Mercedes Sprinter',
                        'duration' => 5,
                        'description' => 'Быстрое путешествие с древнего запада до столицы.',
                        'included' => $defaultIncluded['ru'],
                        'not_included' => $defaultNotIncluded['ru'],
                    ],
                    'uz' => [
                        'title' => 'Xiva-Toshkent ekspress sayohati',
                        'route' => 'Xiva – Toshkent',
                        'custom_transport' => 'Ichki aviaparvoz va Mercedes Sprinter',
                        'duration' => 5,
                        'description' => 'Qadimiy g‘arbdan poytaxtga tezkor sayohat.',
                        'included' => $defaultIncluded['uz'],
                        'not_included' => $defaultNotIncluded['uz'],
                    ],
                ],
            ],
            [
                'slug' => 'bukhara-samarkand-tour',
                'status' => 'inactive',
                'category' => 'cultural',
                'cost' => 450,
                'max_group_size' => 14,
                'single_supplement' => 70,
                'pricing_tiers' => $defaultPricingTiers['en'],
                'cities' => ['bukhara', 'samarkand'],
                'transports' => ['afrosiyob-train'],
                'images' => [
                    'XT_content/tours/chor_minor.jpg',
                    'XT_content/tours/shah_zinda.jpg',
                    'XT_content/tours/ark_bukhara.jpg',
                ],
                'translations' => [
                    'en' => [
                        'title' => 'Bukhara-Samarkand Cultural Tour',
                        'route' => 'Bukhara – Samarkand',
                        'custom_transport' => 'Afrosiyob high-speed train',
                        'duration' => 4,
                        'description' => 'Explore two of Uzbekistan’s most historic cities.',
                        'included' => $defaultIncluded['en'],
                        'not_included' => $defaultNotIncluded['en'],
                    ],
                    'ru' => [
                        'title' => 'Культурный тур Бухара-Самарканд',
                        'route' => 'Бухара – Самарканд',
                        'custom_transport' => 'Высокоскоростной поезд Афросиаб',
                        'duration' => 4,
                        'description' => 'Исследуйте два исторических города Узбекистана.',
                        'included' => $defaultIncluded['ru'],
                        'not_included' => $defaultNotIncluded['ru'],
                    ],
                    'uz' => [
                        'title' => 'Buxoro-Samarqand madaniy sayohat',
                        'route' => 'Buxoro – Samarqand',
                        'custom_transport' => 'Afrosiyob tezyurar poyezdi',
                        'duration' => 4,
                        'description' => 'O‘zbekistonning eng qadimiy ikki shahrini o‘rganing.',
                        'included' => $defaultIncluded['uz'],
                        'not_included' => $defaultNotIncluded['uz'],
                    ],
                ],
            ],
            [
                'slug' => 'samarkand-tashkent-tour',
                'status' => 'inactive',
                'category' => 'cultural',
                'cost' => 420,
                'max_group_size' => 14,
                'single_supplement' => 60,
                'pricing_tiers' => $defaultPricingTiers['en'],
                'cities' => ['samarkand', 'tashkent'],
                'transports' => ['tourist-bus'],
                'images' => [
                    'XT_content/tours/registan.jpg',
                    'XT_content/tours/chorsu.jpg',
                    'XT_content/samarkand/photos/samarkand6.jpg',
                ],
                'translations' => [
                    'en' => [
                        'title' => 'Samarkand-Tashkent Leisure',
                        'route' => 'Samarkand – Tashkent',
                        'custom_transport' => 'Air-conditioned tourist minibus',
                        'duration' => 4,
                        'description' => 'Short and comfortable tour covering historical and modern highlights.',
                        'included' => $defaultIncluded['en'],
                        'not_included' => $defaultNotIncluded['en'],
                    ],
                    'ru' => [
                        'title' => 'Краткий тур Самарканд-Ташкент',
                        'route' => 'Самарканд – Ташкент',
                        'custom_transport' => 'Туристический микроавтобус с кондиционером',
                        'duration' => 4,
                        'description' => 'Короткий и комфортный тур по историческим и современным достопримечательностям.',
                        'included' => $defaultIncluded['ru'],
                        'not_included' => $defaultNotIncluded['ru'],
                    ],
                    'uz' => [
                        'title' => 'Samarqand-Toshkent qisqa sayohat',
                        'route' => 'Samarqand – Toshkent',
                        'custom_transport' => 'Konditsionerli sayyohlik mikroavtobusi',
                        'duration' => 4,
                        'description' => 'Tarixiy va zamonaviy diqqatga sazovor joylarni qamrab oluvchi qisqa va qulay sayohat.',
                        'included' => $defaultIncluded['uz'],
                        'not_included' => $defaultNotIncluded['uz'],
                    ],
                ],
            ],
        ];

        $tours = array_merge($tours, self::officialDocxTours());

        foreach ($tours as $data) {
            self::upsertTourRecord($data, $defaultPricingTiers);
        }
    }

    public static function upsertTourRecord(array $data, ?array $defaultPricingTiers = null): Tour
    {
        $defaultPricingTiers ??= [
            'en' => [],
            'ru' => [],
            'uz' => [],
        ];

        $existingTour = Tour::where('slug', $data['slug'])->first();
        $attrs = [
            'status' => $data['status'] ?? 'active',
            'category' => $data['category'] ?? 'cultural',
            'cost'   => $data['cost'],
            'max_group_size' => $data['max_group_size'] ?? null,
            'single_supplement' => $data['single_supplement'] ?? null,
            'pricing_tiers' => $data['pricing_tiers'] ?? null,
        ];

        if (!$existingTour) {
            $minOrder = Tour::min('sort_order');
            if ($minOrder !== null && $minOrder <= 1) {
                Tour::query()->increment('sort_order', 2 - $minOrder);
            }
            $attrs['sort_order'] = $data['sort_order'] ?? 1;
        } elseif (isset($data['sort_order'])) {
            $attrs['sort_order'] = $data['sort_order'];
        }

        $tour = Tour::updateOrCreate(
            ['slug' => $data['slug']],
            $attrs
        );

        if (!empty($data['cities'])) {
            $citySync = [];
            foreach ($data['cities'] as $index => $citySlug) {
                $city = City::where('slug', $citySlug)->first();
                if ($city) {
                    $citySync[$city->id] = ['order' => $index + 1];

                    $hotels = Hotel::where('city_id', $city->id)
                        ->pluck('id')
                        ->unique();

                    foreach ($hotels as $hotelId) {
                        $tour->hotels()->syncWithoutDetaching($hotelId);
                    }
                }
            }
            $tour->cities()->sync($citySync);
        }

        if (!empty($data['transports'])) {
            $transportIds = [];
            foreach ($data['transports'] as $slug) {
                $transport = Transport::where('slug', $slug)->first();
                if ($transport) {
                    $transportIds[] = $transport->id;
                }
            }
            $tour->transports()->sync($transportIds);
        }

        foreach ($data['translations'] as $locale => $t) {
            TourTranslation::updateOrCreate(
                ['tour_id' => $tour->id, 'locale' => $locale],
                [
                    'title'            => $t['title'],
                    'route'            => $t['route'] ?? '',
                    'custom_transport' => $t['custom_transport'] ?? null,
                    'duration'         => $t['duration'] ?? 1,
                    'description'      => $t['description'] ?? '',
                    'included'         => $t['included'] ?? [],
                    'not_included'     => $t['not_included'] ?? [],
                    'optional_addons'  => $t['optional_addons'] ?? [],
                    'pricing_tiers'    => $t['pricing_tiers'] ?? ($defaultPricingTiers[$locale] ?? []),
                ]
            );
        }

        if (!empty($data['images'])) {
            Image::where('imageable_type', Tour::class)
                ->where('imageable_id', $tour->id)
                ->delete();

            foreach ($data['images'] as $imgIdx => $imgPath) {
                $img = Image::create([
                    'imageable_type' => Tour::class,
                    'imageable_id'   => $tour->id,
                    'path'           => $imgPath,
                    'is_main'        => $imgIdx === 0,
                    'order'          => $imgIdx + 1,
                ]);

                foreach (['en', 'ru', 'uz'] as $loc) {
                    $img->translations()->create([
                        'locale' => $loc,
                        'alt'    => ($data['translations'][$loc]['title'] ?? $tour->slug) . ' #' . ($imgIdx + 1),
                    ]);
                }
            }
        }

        if (!empty($data['schedules'])) {
            $existingScheduleIds = TourSchedule::where('tour_id', $tour->id)->pluck('id');
            if ($existingScheduleIds->isNotEmpty()) {
                Image::where('imageable_type', TourSchedule::class)
                    ->whereIn('imageable_id', $existingScheduleIds)
                    ->delete();
                TourScheduleTranslation::whereIn('tour_schedule_id', $existingScheduleIds)->delete();
                TourSchedule::whereIn('id', $existingScheduleIds)->delete();
            }

            foreach ($data['schedules'] as $schedData) {
                $schedule = TourSchedule::create([
                    'tour_id' => $tour->id,
                    'day'     => $schedData['day'],
                    'time'    => $schedData['time'] ?? null,
                ]);

                foreach ($schedData['translations'] as $loc => $st) {
                    TourScheduleTranslation::create([
                        'tour_schedule_id' => $schedule->id,
                        'locale'           => $loc,
                        'title'            => $st['title'],
                        'description'      => $st['description'],
                    ]);
                }

                if (!empty($schedData['image'])) {
                    $sImg = Image::create([
                        'imageable_type' => TourSchedule::class,
                        'imageable_id'   => $schedule->id,
                        'path'           => $schedData['image'],
                        'is_main'        => true,
                        'order'          => 1,
                    ]);

                    foreach (['en', 'ru', 'uz'] as $loc) {
                        $sImg->translations()->create([
                            'locale' => $loc,
                            'alt'    => $schedData['translations'][$loc]['title'] ?? $tour->slug,
                        ]);
                    }
                }
            }
        }

        return $tour;
    }

    /**
     * @return list<array<string, mixed>>
     */
    public static function officialDocxTours(): array
    {
        return [
            [
                'slug' => 'khiva-khanate-journey',
                'status' => 'active',
                'sort_order' => 2,
                'category' => 'cultural',
                'cost' => 365,
                'max_group_size' => 10,
                'single_supplement' => 70,
                'pricing_tiers' => [
                    ['group_size' => '10 people', 'price_per_person' => 365],
                ],
                'cities' => ['khiva'],
                'transports' => ['domestic-flight', 'minibus'],
                'images' => [
                    'XT_content/khiva/Photos/khiva1.jpg',
                    'XT_content/khiva/Photos/khiva3.jpg',
                    'XT_content/khiva/Photos/khiva5.jpg',
                    'XT_content/festivals/Qovun-sayli/photo_2025-12-31_23-16-28.jpg',
                ],
                'translations' => [
                    'en' => [
                        'title' => 'Journey to the Khanate of Khiva',
                        'route' => 'Moscow – Urgench – Khiva – Urgench – Moscow.',
                        'custom_transport' => 'Plane, air-conditioned minibus.',
                        'duration' => '4 days / 3 nights.',
                        'description' => 'Sightseeing & gastronomic tour in the fairy-tale city of Khiva (Uzbekistan), for full immersion into the magic atmosphere of the Great Silk Road',
                        'pricing_tiers' => [
                            ['group_size' => '10 people', 'price_per_person' => 365],
                        ],
                        'included' => [
                            'Double hotel accommodation, 3 nights, with breakfast;',
                            'All airport meet-and-greet services as well as excursion transfers in a comfortable minibus;',
                            'Escort guide services, 3 days;',
                            'Entrance tickets to museums and attractions;',
                            'Melon tasting;',
                            'Meals, 3 lunches (including masterclass) and 2 dinners;',
                            'Folklore concert.',
                        ],
                        'not_included' => [
                            'Airfare;',
                            'Personal expenses.',
                        ],
                        'optional_addons' => [],
                    ],
                    'ru' => [
                        'title' => 'Путешествие в Хивинское ханство',
                        'route' => 'Москва – Ургенч – Хива – Ургенч – Москва.',
                        'custom_transport' => 'самолет, микроавтобус с кондиционером.',
                        'duration' => '4 дней / 3 ночей.',
                        'description' => 'Экскурсионно – гастрономический тур в сказочном городе Хива (Узбекистан), для полного погружение в атмосферу магии Великой Шелковой Пути',
                        'pricing_tiers' => [
                            ['group_size' => '10 чел', 'price_per_person' => 365],
                        ],
                        'included' => [
                            'Двухместное размещение в гостинице, 3 ночей, с завтраком;',
                            'Все встречи и проводы, а также трансферы во время экскурсий на комфортабельном микроавтобусе;',
                            'Услуги гида сопровождающего, 3 дней;',
                            'Входные билеты в музеи и достопримечательности;',
                            'Дегустация дыни;',
                            'Питание, 3 обеда (включая мастер класс) и 2 ужина;',
                            'Фольклорный концерт.',
                        ],
                        'not_included' => [
                            'Авиабилеты;',
                            'Личные расходы.',
                        ],
                        'optional_addons' => [],
                    ],
                    'uz' => [
                        'title' => 'Xiva xonligiga sayohat',
                        'route' => 'Moskva – Urganch – Xiva – Urganch – Moskva.',
                        'custom_transport' => 'samolyot, konditsionerli mikroavtobus.',
                        'duration' => '4 kun / 3 kecha.',
                        'description' => 'Buyuk Ipak yo‘lining sehrli muhitiga to‘liq sho‘ng‘ish uchun ertaknamo Xiva shahrida (O‘zbekiston) ekskursiya va gastronomik tur',
                        'pricing_tiers' => [
                            ['group_size' => '10 kishi', 'price_per_person' => 365],
                        ],
                        'included' => [
                            'Mehmonxonada ikki kishilik joylashish, 3 kecha, nonushta bilan;',
                            'Barcha kutib olish va kuzatishlar hamda ekskursiyalar davomida qulay mikroavtobusda transferlar;',
                            'Hamroh gid xizmatlari, 3 kun;',
                            'Muzeylar va diqqatga sazovor joylarga kirish chiptalari;',
                            'Qovun degustatsiyasi;',
                            'Ovqatlanish, 3 ta tushlik (master-klass bilan) va 2 ta kechki ovqat;',
                            'Folklor konserti.',
                        ],
                        'not_included' => [
                            'Aviachiptalar;',
                            'Shaxsiy xarajatlar.',
                        ],
                        'optional_addons' => [],
                    ],
                ],
                'schedules' => [
                    [
                        'day' => 1,
                        'time' => null,
                        'image' => 'XT_content/transports/domestic_flight.jpg',
                        'translations' => [
                            'en' => [
                                'title' => 'Moscow, 05.03.2027.',
                                'description' => '22:20 Departure from Moscow, Vnukovo.',
                            ],
                            'ru' => [
                                'title' => 'Москва, 05.03.2027г.',
                                'description' => '22:20 Вылет из Москвы, Внуково.',
                            ],
                            'uz' => [
                                'title' => 'Moskva, 05.03.2027-y.',
                                'description' => '22:20 Moskva, Vnukovodan uchish.',
                            ],
                        ],
                    ],
                    [
                        'day' => 2,
                        'time' => null,
                        'image' => 'XT_content/khiva/Photos/khiva1.jpg',
                        'translations' => [
                            'en' => [
                                'title' => 'Urgench - Khiva, 06.03.2027.',
                                'description' => "03:55 Arrival in Urgench.\n"
                                    . "Airport welcome with a «____________» signboard, transfer and check-in at Asia Khiva Hotel / similar, 30 min.\n"
                                    . "07:00 – 10:00 Breakfast at the hotel.\n"
                                    . "Free time.\n"
                                    . "13:00 Lunch at the hotel restaurant.\n"
                                    . "14:00 Excursions in the Ichan-Kala Museum-Reserve (UNESCO World Heritage Site):\n"
                                    . "– Muhammad Amin Khan Madrasa and Kalta Minor Minaret (19th c.) – the calling card of the city,\n"
                                    . "- Kunya-Ark Palace (residence of Khiva rulers), including Kurinish-Khana (reception hall of the Khiva khans, 17th c.);\n"
                                    . "- Muhammad Rahimkhan Feruz Madrasa (19th c.) – ruler of Khiva who sat on the throne for 46 years.\n"
                                    . "- Mennonite Museum – Khiva Germans, from whom the world-famous singer Anna German originates.\n"
                                    . "- visits to woodcarving, handwoven carpet, puppetry workshops, and more.\n"
                                    . "19:00 Dinner with a folklore concert at the national restaurant Mirzaboshi / similar, overlooking historic monuments.\n"
                                    . "20:30 Night walk in Khiva – evening illumination of the fortress gives the city's historic sites a magical look.\n"
                                    . "Overnight in Khiva.",
                            ],
                            'ru' => [
                                'title' => 'Ургенч- Хива, 06.03.2027г.',
                                'description' => "03:55 Прилет в г. Ургенч.\n"
                                    . "Встреча в аэропорту с табличкой «____________», трансфер и размещение в гостинице «Азия Хива», / похожие, 30 мин.\n"
                                    . "07:00 – 10:00 Завтрак в гостинице.\n"
                                    . "Свободное время.\n"
                                    . "13:00 Обед в ресторане гостиницы.\n"
                                    . "14:00 Экскурсии в музее заповеднике «Ичан Кала» (признан ЮНЕСКО как всемирное наследие):\n"
                                    . "– медресе «Мухаммед Амин Хана» и минарет «Калта минор» (XIX) – визитная карточка города,\n"
                                    . "- дворец «Куня Арк» (резиденция правителей Хивы), включая «Куриниш хана» (приемная Хивинских ханов, XVII);\n"
                                    . "- медресе «Мухаммад Рахимхана Феруз» (XIX) – правитель Хивы который 46 лет был на троне.\n"
                                    . "- музей меннонитов – Хивинские немцы, из которых родом всемирно известная певица Анна Герман.\n"
                                    . "- посещение мастерские резьбы по дереву, изготовлению ковров вручную, мастера кукловода и др.\n"
                                    . "19:00 Ужин с фольклорным концертом в национальном ресторане «Мирзабоши» / похожие, с видом на исторические объекты.\n"
                                    . "20:30 Ночная прогулка в Хиве – ночная освещения крепости придает магический вид историческим объектам города.\n"
                                    . "Ночь в Хиве.",
                            ],
                            'uz' => [
                                'title' => 'Urganch - Xiva, 06.03.2027-y.',
                                'description' => "03:55 Urganch shahriga qo‘nish.\n"
                                    . "Aeroportda «____________» yozuvli taxtacha bilan kutib olish, «Asia Khiva» / shunga o‘xshash mehmonxonaga transfer va joylashish, 30 daq.\n"
                                    . "07:00 – 10:00 Mehmonxonada nonushta.\n"
                                    . "Bo‘sh vaqt.\n"
                                    . "13:00 Mehmonxona restoranida tushlik.\n"
                                    . "14:00 «Ichan-Qal’a» muzey-qo‘riqxonasi (YUNESKO jahon merosi) bo‘ylab ekskursiyalar:\n"
                                    . "– «Muhammad Aminxon» madrasasi va «Kalta Minor» minorasi (XIX) – shaharning tashrif qog‘ozi,\n"
                                    . "- «Ko‘hna Ark» saroyi (Xiva hukmdorlari qarorgohi), shu jumladan «Ko‘rinishxona» (Xiva xonlarining qabulxonasi, XVII);\n"
                                    . "- «Muhammad Rahimxon Feruz» madrasasi (XIX) – 46 yil taxtda o‘tirgan Xiva hukmdori.\n"
                                    . "- Mennonitlar muzeyi – jahonga mashhur xonanda Anna German ajdodlari bo‘lgan Xiva nemislari.\n"
                                    . "- yog‘och o‘ymakorligi, qo‘lda gilam to‘qish, qo‘g‘irchoqboz ustaxonalari va boshqalarga tashrif.\n"
                                    . "19:00 Tarixiy obidalarga qaragan «Mirzaboshi» / shunga o‘xshash milliy restoranda folklor konsertli kechki ovqat.\n"
                                    . "20:30 Xivada tungi sayr – qal’aning tungi yoritilishi shahar obidalariga sehrli ko‘rinish bag‘ishlaydi.\n"
                                    . "Xivada tunash.",
                            ],
                        ],
                    ],
                    [
                        'day' => 3,
                        'time' => null,
                        'image' => 'XT_content/festivals/Qovun-sayli/photo_2025-12-31_23-16-28.jpg',
                        'translations' => [
                            'en' => [
                                'title' => 'Khiva, 07.03.2027.',
                                'description' => "07:00 – 10:00 Breakfast at the hotel.\n"
                                    . "10:00 Visit to the 19th-century Caravanserai – a medieval eastern bazaar still operating for guests of Khiva (shopping for souvenirs, ceramics, national clothing, etc.),\n"
                                    . "11:30 Tasting of world-famous Khorezm melon varieties (preserved from August until April of the following year).\n"
                                    . "12:00 Lunch and masterclass on cooking Khiva diet plov at the national house Khiva Moon / similar.\n"
                                    . "14:30 Continuation of the excursion:\n"
                                    . "- Khorezm Silk Museum – hosting hands-on workshops: wind silk thread from a cocoon, weave on a loom, and even paint a silk scarf in batik (creating a unique souvenir).\n"
                                    . "- Tash-Hovli complex (19th c.) – the harem of the Khiva rulers.\n"
                                    . "- climb onto the wall of the Ichan-Kala fortress.\n"
                                    . "19:00 Dinner at Ayvan restaurant inside the Ichan-Kala fortress.\n"
                                    . "Optional evening walk.\n"
                                    . "Overnight in Khiva.",
                            ],
                            'ru' => [
                                'title' => 'Хива, 07.03.2027г.',
                                'description' => "07:00 – 10:00 Завтрак в гостинице.\n"
                                    . "10:00 Посещение «Каравансарай» (XIX) – средневековый восточный рынок, который до сих пор работает для гостей Хивы (шопинг – сувениры, керамика, национальные одежды и др.),\n"
                                    . "11:30 Дегустация всемирно известных сортов Хорезмской дыни (сохраняются с августа по апрелю следующего года).\n"
                                    . "12:00 Обед и мастер класс по приготовлению Хивинского диетического плова в национальном доме «Khiva Moon» / похожие.\n"
                                    . "14:30 Продолжение экскурсии:\n"
                                    . "- Музей шёлка Хорезма – где проводят мастер классы: можете намотать нить из кокона, попробовать ткать на станке и даже покрасить шёлковый платок батиком (получается уникальный сувенир).\n"
                                    . "- комплекс «Ташхаули» (XIX) – гарем Хивинских правителей.\n"
                                    . "- подъем на стену крепости «Ичан Кала».\n"
                                    . "19:00 Ужин в ресторане «Айван», на территории крепости «Ичан Кала».\n"
                                    . "Ночная прогулка для желающих.\n"
                                    . "Ночь в Хиве.",
                            ],
                            'uz' => [
                                'title' => 'Xiva, 07.03.2027-y.',
                                'description' => "07:00 – 10:00 Mehmonxonada nonushta.\n"
                                    . "10:00 «Karvonsaroy»ga (XIX) tashrif – Xiva mehmonlari uchun hanuz faoliyat yuritayotgan o‘rta asr sharq bozori (xaridlar – suvenirlar, kulolchilik, milliy liboslar va boshqalar),\n"
                                    . "11:30 Jahonga mashhur Xorazm qovun navlari degustatsiyasi (avgustdan kelasi yil apreligacha saqlanadi).\n"
                                    . "12:00 «Khiva Moon» / shunga o‘xshash milliy uyda tushlik va Xiva parhez palovini tayyorlash master-klassi.\n"
                                    . "14:30 Ekskursiya davomi:\n"
                                    . "- Xorazm ipak muzeyi – master-klasslar o‘tkaziladigan maskan: pilladan ip o‘rash, dastgohda to‘qib ko‘rish va hatto batik usulida ipak ro‘mol bo‘yash mumkin (betakror esdalik sovg‘a bo‘ladi).\n"
                                    . "- «Tosh-Hovli» majmuasi (XIX) – Xiva hukmdorlarining harami.\n"
                                    . "- «Ichan-Qal’a» qal’a devoriga chiqish.\n"
                                    . "19:00 «Ichan-Qal’a» qal’asi hududidagi «Ayvon» restoranida kechki ovqat.\n"
                                    . "Xohlovchilar uchun tungi sayr.\n"
                                    . "Xivada tunash.",
                            ],
                        ],
                    ],
                    [
                        'day' => 4,
                        'time' => null,
                        'image' => 'XT_content/khiva/Photos/khiva2.jpg',
                        'translations' => [
                            'en' => [
                                'title' => 'Khiva – Urgench – Moscow, 08.03.2027.',
                                'description' => "07:00 – 10:00 Breakfast at the hotel.\n"
                                    . "10:30 Continuation of the excursion inside the Ichan-Kala fortress:\n"
                                    . "- Juma Mosque (18th c.) – the religious center of the city.\n"
                                    . "- Pahlavan Mahmud Mausoleum (14th–19th c.) – the great wrestler, poet, and philosopher,\n"
                                    . "- Islam Khoja Madrasa and Minaret (19th–20th c.) – Prime Minister of Khiva who pioneered modern schools, hospitals, post and telegraph offices, etc.\n"
                                    . "13:00 Lunch at Arkhi Terrasa national restaurant overlooking historical monuments.\n"
                                    . "14:30 Excursions on the grounds of Nurullabay Palace (19th–20th c.) – the suburban residence of the Khiva rulers, built with the participation of masters from Russia.\n"
                                    . "16:00 Transfer to Urgench Airport.\n"
                                    . "19:00 Flight to Moscow.\n"
                                    . "20:50 Arrival in Moscow.",
                            ],
                            'ru' => [
                                'title' => 'Хива–Ургенч – Москва, 08.03.2027г.',
                                'description' => "07:00 – 10:00 Завтрак в гостинице.\n"
                                    . "10:30 Продолжение экскурсии на территории крепости «Ичан Кала»:\n"
                                    . "- «Джума» мечеть (XVIII) – религиозный центр города.\n"
                                    . "- мавзолей «Пахлаван Махмуд» (XIV-XIX) – великий борец, поэт и философ,\n"
                                    . "- медресе и минарет «Ислам Ходжа» (XIX-XX) – Премьер министр Хивы, который впервые начал строит современные школы, больницы, почта-телеграф и др.\n"
                                    . "13:00 Обед в национальном ресторане «Архи Терраса» с видом на исторические объекты.\n"
                                    . "14:30 Экскурсии на территории дворца «Нуруллабай» (XIX - XX) – загородная резиденция правителей Хивы, в строительство которого участвовали мастера из России.\n"
                                    . "16:00 Трансфер в аэропорт г. Ургенч.\n"
                                    . "19:00 Вылет в Москву.\n"
                                    . "20:50 Прилет в Москву.",
                            ],
                            'uz' => [
                                'title' => 'Xiva – Urganch – Moskva, 08.03.2027-y.',
                                'description' => "07:00 – 10:00 Mehmonxonada nonushta.\n"
                                    . "10:30 «Ichan-Qal’a» qal’asi hududida ekskursiya davomi:\n"
                                    . "- «Juma» masjidi (XVIII) – shaharning diniy markazi.\n"
                                    . "- «Pahlavon Mahmud» maqbarasi (XIV–XIX) – buyuk polvon, shoir va faylasuf,\n"
                                    . "- «Islom Xo‘ja» madrasasi va minorasi (XIX–XX) – Xivada ilk bor zamonaviy maktablar, shifoxonalar, pochta-telegraf va boshqalarni qurdirgan bosh vazir.\n"
                                    . "13:00 Tarixiy obidalarga qaragan «Arxi Terrasa» milliy restoranida tushlik.\n"
                                    . "14:30 «Nurullaboy» saroyi (XIX–XX) hududida ekskursiya – rossiyalik ustalar ham ishtirok etib qurgan Xiva hukmdorlarining shahar tashqarisidagi qarorgohi.\n"
                                    . "16:00 Urganch aeroportiga transfer.\n"
                                    . "19:00 Moskvaga parvoz.\n"
                                    . "20:50 Moskvaga qo‘nish.",
                            ],
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'navruz-eastern-fairytale',
                'status' => 'active',
                'sort_order' => 1,
                'category' => 'premium',
                'cost' => 670,
                'max_group_size' => 10,
                'single_supplement' => 200,
                'pricing_tiers' => [
                    ['group_size' => '6 people', 'price_per_person' => 750],
                    ['group_size' => '8 people', 'price_per_person' => 710],
                    ['group_size' => '10 people', 'price_per_person' => 670],
                ],
                'cities' => ['khiva', 'bukhara', 'samarkand'],
                'transports' => ['domestic-flight', 'afrosiyob-train', 'minibus'],
                'images' => [
                    'XT_content/tours/navruz_khiva.jpg',
                    'XT_content/bukhara/photos/bukhara1.jpg',
                    'XT_content/khiva/Photos/khiva_main.jpg',
                    'XT_content/samarkand/photos/samarkand6.jpg',
                    'XT_content/national-dishes/xorazm_shivit_osh.jpg',
                    'XT_content/national-dishes/samarkand_palov.jpg',
                ],
                'translations' => [
                    'en' => [
                        'title' => 'Eastern New Year Fairytale (Tour to Uzbekistan for Navruz Holidays)',
                        'route' => 'Moscow – Urgench – Khiva – Bukhara – Samarkand – Moscow.',
                        'custom_transport' => 'plane, high-speed train, air-conditioned minibus.',
                        'duration' => '7 days / 6 nights.',
                        'description' => "\"Navruz\" means \"new day\", celebrated on March 19–22 and considered the beginning of the new year. For Uzbeks, it is something far greater than an ordinary holiday. The merrier and more joyful \"Navruz\" passes, the more generous nature will be to people. Therefore, ritual Navruz songs pour forth on this day, people dance and celebrate, rejoice at the arrival of spring, exchange gifts, and help orphans and those in need.\n"
                            . "During the tour you will get acquainted with historical cities, ancient traditions, and the culinary diversity of the Great Silk Road.",
                        'pricing_tiers' => [
                            ['group_size' => '6 people', 'price_per_person' => 750],
                            ['group_size' => '8 people', 'price_per_person' => 710],
                            ['group_size' => '10 people', 'price_per_person' => 670],
                        ],
                        'included' => [
                            'Double hotel accommodation, 6 nights, with breakfast;',
                            'All airport/station transfers as well as excursion transfers in a comfortable minibus;',
                            'High-speed train tickets along the Khiva – Bukhara – Samarkand route;',
                            'Local guide services in each city, 6 days;',
                            'Entrance tickets to museums and attractions;',
                            'Melon tasting in Khiva;',
                            'Meals, 2 lunches (including masterclasses) and 1 festive dinner in Khiva;',
                            'Folklore concert and preparation of «Sumalak» - the signature dish of the «Navruz» holiday.',
                        ],
                        'not_included' => [
                            'Airfare;',
                            'Lunches and dinners that are not included in the price.',
                        ],
                        'optional_addons' => [
                            'visit to the Khorezm Silk Museum – where masterclasses are held: you can wind thread from a cocoon, try weaving on a loom and even dye a silk scarf in batik (making a unique souvenir) – $5 / 1 person;',
                            'masterclasses on baking 1.5 kg Samarkand flatbreads (each) – $7 / 1 person;',
                            'visit to the El Merosi Historical Costume Theatre in Samarkand – $20 / 1 person;',
                            'Wine tasting at the Khovrenko Winery in Samarkand – $30 / 1 person;',
                        ],
                    ],
                    'ru' => [
                        'title' => 'Восточная Новогодняя сказка (Тур в Узбекистан на праздники «Навруз»)',
                        'route' => 'Москва – Ургенч – Хива – Бухара – Самарканд – Москва.',
                        'custom_transport' => 'самолет, скоростной поезд, микроавтобус с кондиционером.',
                        'duration' => '7 дней / 6 ночей.',
                        'description' => "«Навруз» обозначает «новый день», отмечается 19 - 22 марта и считается началом нового года. Для узбеков - это что-то больше, нежели просто праздник. Чем веселее и радостнее «Навруз» пройдет, тем щедрее будет к людям природа. Поэтому льются в этот день обрядовые песни Навруза, танцуют и веселятся люди, радуются приходу весны, дарят друг другу подарки, помогают сиротам и неимущим.\n"
                            . "В период тура будете ознакомиться историческими городами, древними традициями и разнообразием кулинарии Великого Шелкового Пути.",
                        'pricing_tiers' => [
                            ['group_size' => '6 чел', 'price_per_person' => 750],
                            ['group_size' => '8 чел', 'price_per_person' => 710],
                            ['group_size' => '10 чел', 'price_per_person' => 670],
                        ],
                        'included' => [
                            'Двухместное размещение в гостинице, 6 ночей, с завтраком;',
                            'Все встречи и проводы, а также трансферы во время экскурсий на комфортабельном микроавтобусе;',
                            'ж/д билеты на скоростной поезд по маршруту тура Хива – Бухара - Самарканд;',
                            'Услуги локального гида в каждом городе, 6 дней;',
                            'Входные билеты в музеи и достопримечательности;',
                            'Дегустация дыни в Хиве;',
                            'Питание, 2 обеда (включая мастер классы) и 1 праздничный ужин в Хиве;',
                            'Фольклорный концерт и приготовление «Сумалак» - главное блюда праздника «Навруз».',
                        ],
                        'not_included' => [
                            'Авиабилеты;',
                            'Обеды и ужины, которые не включены в стоимость.',
                        ],
                        'optional_addons' => [
                            'посещение Музея шёлка Хорезма – где проводят мастер классы: можете намотать нить из кокона, попробовать ткать на станке и даже покрасить шёлковый платок батиком (получается уникальный сувенир) – 5 $ / 1 чел;',
                            'мастер классы по приготовлению Самаркандских лепешек с весом 1,5 кг (каждый) – 7 $ / 1 чел;',
                            'посещение театра исторического костюма «Эл Мероси» в Самарканде – 20 $ / 1 чел;',
                            'Дегустация вина в заводе им. «Ховренко» в Самарканде -  30 $ / 1 чел;',
                        ],
                    ],
                    'uz' => [
                        'title' => 'Sharqona Yangi yil ertagi («Navro‘z» bayrami kunlari O‘zbekistonga tur)',
                        'route' => 'Moskva – Urganch – Xiva – Buxoro – Samarqand – Moskva.',
                        'custom_transport' => 'samolyot, tezyurar poyezd, konditsionerli mikroavtobus.',
                        'duration' => '7 kun / 6 kecha.',
                        'description' => "«Navro‘z» «yangi kun» ma’nosini anglatadi, 19–22-mart kunlari nishonlanadi va yangi yilning boshlanishi hisoblanadi. O‘zbeklar uchun bu oddiy bayramdan ko‘ra ko‘proq ma’noga ega. «Navro‘z» qanchalik shodiyona va quvnoq o‘tsa, tabiat ham insonlarga shunchalik saxiy bo‘ladi. Shu bois bu kunda Navro‘z marosim qo‘shiqlari yangraydi, odamlar raqsga tushib xursandchilik qiladi, bahor kelishini nishonlaydi, bir-biriga sovg‘alar ulashadi hamda yetim va muhtojlarga yordam beradi.\n"
                            . "Tur davomida Buyuk Ipak yo‘lining tarixiy shaharlari, qadimiy an’analari va oshxonasining xilma-xilligi bilan tanishasiz.",
                        'pricing_tiers' => [
                            ['group_size' => '6 kishi', 'price_per_person' => 750],
                            ['group_size' => '8 kishi', 'price_per_person' => 710],
                            ['group_size' => '10 kishi', 'price_per_person' => 670],
                        ],
                        'included' => [
                            'Mehmonxonada ikki kishilik joylashish, 6 kecha, nonushta bilan;',
                            'Barcha kutib olish va kuzatishlar hamda ekskursiyalar davomida qulay mikroavtobusda transferlar;',
                            'Xiva – Buxoro – Samarqand yo‘nalishi bo‘yicha tezyurar poyezd temir yo‘l chiptalari;',
                            'Har bir shaharda mahalliy gid xizmatlari, 6 kun;',
                            'Muzeylar va diqqatga sazovor joylarga kirish chiptalari;',
                            'Xivada qovun degustatsiyasi;',
                            'Ovqatlanish, 2 ta tushlik (master-klasslar bilan) va Xivada 1 ta bayramona kechki ovqat;',
                            'Folklor konserti va «Navro‘z» bayramining bosh taomi «Sumalak» tayyorlash.',
                        ],
                        'not_included' => [
                            'Aviachiptalar;',
                            'Narxga kiritilmagan tushlik va kechki ovqatlar.',
                        ],
                        'optional_addons' => [
                            'Xorazm ipak muzeyiga tashrif – master-klasslar o‘tkaziladi: pilladan ip o‘rash, dastgohda to‘qish va batik usulida ipak ro‘mol bo‘yash (betakror esdalik sovg‘a bo‘ladi) – 5 $ / 1 kishi;',
                            'har biri 1,5 kg vazndagi Samarqand nonlarini yopish bo‘yicha master-klasslar – 7 $ / 1 kishi;',
                            'Samarqanddagi «El Merosi» tarixiy liboslar teatriga tashrif – 20 $ / 1 kishi;',
                            'Samarqanddagi «Xovrenko» nomidagi zavodda vino degustatsiyasi – 30 $ / 1 kishi;',
                        ],
                    ],
                ],
                'schedules' => [
                    [
                        'day' => 1,
                        'time' => null,
                        'image' => 'XT_content/transports/domestic_flight.jpg',
                        'translations' => [
                            'en' => [
                                'title' => 'Moscow, 19.03.2027,',
                                'description' => '22:20 Overnight flight departure from Moscow, Vnukovo, Uzbekistan Airways.',
                            ],
                            'ru' => [
                                'title' => 'Москва, 19.03.2027г.,',
                                'description' => '22:20 Ночной вылет из Москвы, Внуково, Авиалинии Узбекистана.',
                            ],
                            'uz' => [
                                'title' => 'Moskva, 19.03.2027-y.,',
                                'description' => '22:20 Moskva, Vnukovodan O‘zbekiston Havo Yo‘llari tungi reysi bilan uchish.',
                            ],
                        ],
                    ],
                    [
                        'day' => 2,
                        'time' => null,
                        'image' => 'XT_content/khiva/Photos/khiva_main.jpg',
                        'translations' => [
                            'en' => [
                                'title' => 'Urgench - Khiva, 20.03.2027.',
                                'description' => "03:55 Arrival in Urgench.\n"
                                    . "Airport meet-and-greet with a signboard reading «____________», transfer and check-in at Asia Khiva Hotel / similar, 30 min.\n"
                                    . "07:00 – 10:00 Breakfast at the hotel.\n"
                                    . "Free time, rest at the hotel.\n"
                                    . "13:00 Lunch, on your own.\n"
                                    . "14:00 Meeting with the guide in the lobby.\n"
                                    . "14:10 Excursions in the Ichan-Kala Museum-Reserve (UNESCO World Heritage Site):\n"
                                    . "– Muhammad Amin Khan Madrasa and Kalta Minor Minaret (19th c.) – the calling card of the city,\n"
                                    . "- Kunya-Ark Palace (residence of Khiva rulers), including Kurinish-Khana (reception hall of the Khiva khans, 17th c.);\n"
                                    . "- Muhammad Rahimkhan Feruz Madrasa (19th c.) – ruler of Khiva who sat on the throne for 46 years.\n"
                                    . "- Mennonite Museum – Khiva Germans, from whom the world-famous singer Anna German originates.\n"
                                    . "- visits to woodcarving, handwoven carpet, puppetry workshops, and more.\n"
                                    . "18:00 Participation in Navruz holiday festivities – folklore concerts and cooking the signature holiday dish «Sumalak» (simmered all night in a kazan).\n"
                                    . "19:30 Festive dinner at the national restaurant Mirzaboshi / similar.\n"
                                    . "Night walk in Khiva – night illumination gives the city's historic sites a magical look.\n"
                                    . "Overnight in Khiva.",
                            ],
                            'ru' => [
                                'title' => 'Ургенч- Хива, 20.03.2027г.',
                                'description' => "03:55 Прилет в г. Ургенч.\n"
                                    . "Встреча в аэропорту с табличкой с надписью «____________», трансфер и размещение в гостинице «Азия Хива», / похожие, 30 мин.\n"
                                    . "07:00 – 10:00 Завтрак в гостинице.\n"
                                    . "Свободное время, отдых в гостинице.\n"
                                    . "13:00 Обед, свободное.\n"
                                    . "14:00 Встреча с гидом в лобби.\n"
                                    . "14:10 Экскурсии в музее заповеднике «Ичан Кала» (признан ЮНЕСКО как всемирное наследие):\n"
                                    . "– медресе «Мухаммед Амин Хана» и минарет «Калта минор» (XIX) – визитная карточка города,\n"
                                    . "- дворец «Куня Арк» (резиденция правителей Хивы), включая «Куриниш хана» (приемная Хивинских ханов, XVII);\n"
                                    . "- медресе «Мухаммад Рахимхана Феруз» (XIX) – правитель Хивы который 46 лет был на троне.\n"
                                    . "- музей меннонитов – Хивинские немцы, из которых родом всемирно известная певица Анна Герман.\n"
                                    . "- посещение мастерские резьбы по дереву, изготовлению ковров вручную, мастера кукловода и др.\n"
                                    . "18:00 Участие в мероприятиях праздника Навруз – фольклорные концерты и приготовления главного блюда праздника «Сумалак» (приготовится весь ночь на казане).\n"
                                    . "19:30 Праздничный ужин в национальном ресторане «Мирзабоши» / похожие.\n"
                                    . "Ночная прогулка в Хиве – ночная подсветка придает магический вид историческим объектам города.\n"
                                    . "Ночь в Хиве.",
                            ],
                            'uz' => [
                                'title' => 'Urganch - Xiva, 20.03.2027-y.',
                                'description' => "03:55 Urganch shahriga qo‘nish.\n"
                                    . "Aeroportda «____________» yozuvli taxtacha bilan kutib olish, «Asia Khiva» / shunga o‘xshash mehmonxonaga transfer va joylashish, 30 daq.\n"
                                    . "07:00 – 10:00 Mehmonxonada nonushta.\n"
                                    . "Bo‘sh vaqt, mehmonxonada dam olish.\n"
                                    . "13:00 Tushlik, erkin.\n"
                                    . "14:00 Mehmonxona foyesida gid bilan uchrashuv.\n"
                                    . "14:10 «Ichan-Qal’a» muzey-qo‘riqxonasi (YUNESKO jahon merosi) bo‘ylab ekskursiyalar:\n"
                                    . "– «Muhammad Aminxon» madrasasi va «Kalta Minor» minorasi (XIX) – shaharning tashrif qog‘ozi,\n"
                                    . "- «Ko‘hna Ark» saroyi (Xiva hukmdorlari qarorgohi), shu jumladan «Ko‘rinishxona» (Xiva xonlarining qabulxonasi, XVII);\n"
                                    . "- «Muhammad Rahimxon Feruz» madrasasi (XIX) – 46 yil taxtda o‘tirgan Xiva hukmdori.\n"
                                    . "- Mennonitlar muzeyi – jahonga mashhur xonanda Anna German ajdodlari bo‘lgan Xiva nemislari.\n"
                                    . "- yog‘och o‘ymakorligi, qo‘lda gilam to‘qish, qo‘g‘irchoqboz ustaxonalari va boshqalarga tashrif.\n"
                                    . "18:00 Navro‘z bayrami tadbirlarida ishtirok etish – folklor konsertlari va bayramning bosh taomi «Sumalak» tayyorlash (tun bo‘yi qozonda pishiriladi).\n"
                                    . "19:30 «Mirzaboshi» / shunga o‘xshash milliy restoranda bayramona kechki ovqat.\n"
                                    . "Xivada tungi sayr – tungi chiroqlar shahar obidalariga sehrli ko‘rinish beradi.\n"
                                    . "Xivada tunash.",
                            ],
                        ],
                    ],
                    [
                        'day' => 3,
                        'time' => null,
                        'image' => 'XT_content/national-dishes/xorazm_shivit_osh.jpg',
                        'translations' => [
                            'en' => [
                                'title' => 'Khiva, 21.03.2027,',
                                'description' => "07:00 – 10:00 Breakfast at the hotel.\n"
                                    . "10:30 Continuation of the excursion in the Ichan-Kala Museum-Reserve:\n"
                                    . "- Juma Mosque (18th c.) – the religious center of the city.\n"
                                    . "- Pahlavan Mahmud Mausoleum (14th–19th c.) – the great wrestler, poet, and philosopher,\n"
                                    . "- Islam Khoja Madrasa and Minaret (19th–20th c.) – Prime Minister of Khiva who pioneered modern schools, hospitals, post and telegraph offices, etc.\n"
                                    . "12:00 Lunch and masterclass on preparing «Shivit Oshi» (Khan's dish formerly prepared exclusively for the rulers of Khiva) at the national house Khiva Moon / similar.\n"
                                    . "14:30 Continuation of the excursion:\n"
                                    . "- Tash-Hovli complex (19th c.) – the harem of the Khiva rulers.\n"
                                    . "- Caravanserai (19th c.) for shopping – a medieval eastern bazaar still operating for guests of Khiva.\n"
                                    . "Free time.\n"
                                    . "18:00 Tasting of world-famous Khorezm melon varieties (stored from August until April of the following year).\n"
                                    . "____ Dinner, on your own.\n"
                                    . "Overnight in Khiva.",
                            ],
                            'ru' => [
                                'title' => 'Хива, 21.03.2027г.,',
                                'description' => "07:00 – 10:00 Завтрак в гостинице.\n"
                                    . "10:30 Продолжение экскурсии в музее заповеднике «Ичан Кала»:\n"
                                    . "- «Джума» мечеть (XVIII) – религиозный центр города.\n"
                                    . "- мавзолей «Пахлаван Махмуд» (XIV-XIX) – великий борец, поэт и философ,\n"
                                    . "- медресе и минарет «Ислам Ходжа» (XIX-XX) – Премьер министр Хивы, который впервые начал строит современные школы, больницы, почта-телеграф и др.\n"
                                    . "12:00 Обед и мастер класс по приготовлению «Шивит оши» (Ханское блюда, которого раньше приготовили только правителям Хивы) в национальном доме «Khiva Moon» / похожие.\n"
                                    . "14:30 Продолжение экскурсии:\n"
                                    . "- комплекс «Ташхаули» (XIX) – гарем Хивинских правителей.\n"
                                    . "- «Каравансарай» (XIX) для шопинга – средневековый восточный рынок, который до сих пор работает для гостей Хивы.\n"
                                    . "Свободное время.\n"
                                    . "18:00 Дегустация всемирно известных сортов Хорезмской дыни (хранятся с августа по апрелю следующего года).\n"
                                    . "____ Ужин, свободное.\n"
                                    . "Ночь в Хиве.",
                            ],
                            'uz' => [
                                'title' => 'Xiva, 21.03.2027-y.,',
                                'description' => "07:00 – 10:00 Mehmonxonada nonushta.\n"
                                    . "10:30 «Ichan-Qal’a» muzey-qo‘riqxonasida ekskursiya davomi:\n"
                                    . "- «Juma» masjidi (XVIII) – shaharning diniy markazi.\n"
                                    . "- «Pahlavon Mahmud» maqbarasi (XIV–XIX) – buyuk polvon, shoir va faylasuf,\n"
                                    . "- «Islom Xo‘ja» madrasasi va minorasi (XIX–XX) – Xivada ilk bor zamonaviy maktablar, shifoxonalar, pochta-telegraf va boshqalarni qurdirgan bosh vazir.\n"
                                    . "12:00 «Khiva Moon» / shunga o‘xshash milliy uyda tushlik va «Shivit oshi» (ilgari faqat Xiva hukmdorlari uchun tayyorlangan xonlar taomi) tayyorlash master-klassi.\n"
                                    . "14:30 Ekskursiya davomi:\n"
                                    . "- «Tosh-Hovli» majmuasi (XIX) – Xiva hukmdorlarining harami.\n"
                                    . "- Xaridlar uchun «Karvonsaroy» (XIX) – Xiva mehmonlari uchun hanuz ishlayotgan o‘rta asr sharq bozori.\n"
                                    . "Bo‘sh vaqt.\n"
                                    . "18:00 Jahonga mashhur Xorazm qovun navlari degustatsiyasi (avgustdan kelasi yil apreligacha saqlanadi).\n"
                                    . "____ Kechki ovqat, erkin.\n"
                                    . "Xivada tunash.",
                            ],
                        ],
                    ],
                    [
                        'day' => 4,
                        'time' => null,
                        'image' => 'XT_content/bukhara/photos/bukhara1.jpg',
                        'translations' => [
                            'en' => [
                                'title' => 'Khiva - Bukhara, 22.03.2027,',
                                'description' => "06:00 Breakfast at the hotel or takeaway lunch boxes.\n"
                                    . "06:30 Transfer to Khiva railway station, 15 min.\n"
                                    . "07:10 Departure to Bukhara by high-speed train.\n"
                                    . "10:38 Arrival in Bukhara. Meet-and-greet and transfer to the hotel, 30–40 min. Luggage dropped at hotel reception (early check-in upon arrival subject to room availability).\n"
                                    . "12:00 Lunch, on your own.\n"
                                    . "14:00 Check-in at Shahriston Hotel / similar.\n"
                                    . "15:00 Excursions in Bukhara:\n"
                                    . "- Poi-Kalyan Complex – including Kalyan Minaret and Mosque (12th–15th c.),\n"
                                    . "- Mir-i-Arab Madrasa (16th c.) – an active Islamic university,\n"
                                    . "- Mirzo Ulugh Beg (15th c.) and Abdulaziz Khan (18th c.) Madrasas,\n"
                                    . "- 16th-century trading domes,\n"
                                    . "- Magoki Attori Mosque (12th c.) – one of the oldest mosques in the city.\n"
                                    . "- visit to the workshop of Bukhara's world-famous puppet master,\n"
                                    . "- Lyabi-Hauz Ensemble (16th–17th c.) – central part of the old city around a historic water basin,\n"
                                    . "- Monument to Khoja Nasreddin.\n"
                                    . "19:00 Dinner at Nodir Devonbegi Madrasa with folklore concert and Fashion show (extra fee $25 / 1 person).\n"
                                    . "Evening walk (optional).\n"
                                    . "Overnight in Bukhara.",
                            ],
                            'ru' => [
                                'title' => 'Хива - Бухара, 22.03.2027г.,',
                                'description' => "06:00 Завтрак в гостинице или собой в ланч боксах.\n"
                                    . "06:30 Трансфер в ж/д вокзал г. Хива, 15 мин.\n"
                                    . "07:10 Отправление в Бухару на скоростном поезде.\n"
                                    . "10:38 Прибитые в Бухару. Встреча и трансфер в гостиницу, 30 – 40 мин. Багаж сдаем в ресепшен гостиницы (размещение по прибытию по факту, если будут свободные номера).\n"
                                    . "12:00 Обед, свободное.\n"
                                    . "14:00 Размещение в гостинице «Шахристон» / похожие.\n"
                                    . "15:00 Экскурсии в Бухаре:\n"
                                    . "- комплекс «Пойи Калон» -  включающий минарет и мечеть «Калон» (XII-XV),\n"
                                    . "- медресе «Мир Араб» (XVI) – действующий религиозный ВУЗ,\n"
                                    . "- медресе «Мирзо Улугбек» (XV) и «Абдулазизхана» (XVIII),\n"
                                    . "- торговые купола XVI века,\n"
                                    . "- мечеть «Магоки Аттори» (XII) – один из древнейших мечетей города.\n"
                                    . "- посещение мастерской всемирно известного кукловода Бухары,\n"
                                    . "- ансамбль «Ляби Хауз» (XVI- XVII) – центральный часть старого города вокруг искусственного водоема,\n"
                                    . "- памятник «Ходжа Насреддина».\n"
                                    . "19:00 Ужин в медресе «Нодир Диванбеги» с фольклорным концертом и Fashion show (с доплатой 25 $ / 1 чел.).\n"
                                    . "Ночная прогулка (для желающих).\n"
                                    . "Ночь в Бухаре.",
                            ],
                            'uz' => [
                                'title' => 'Xiva – Buxoro, 22.03.2027-y.,',
                                'description' => "06:00 Mehmonxonada nonushta yoki o‘zingiz bilan lanch-bokslar.\n"
                                    . "06:30 Xiva temir yo‘l vokzaliga transfer, 15 daq.\n"
                                    . "07:10 Tezyurar poyezdda Buxoroga jo‘nash.\n"
                                    . "10:38 Buxoroga yetib kelish. Kutib olish va mehmonxonaga transfer, 30–40 daq. Yuklar mehmonxona qabulxonasiga topshiriladi (bo‘sh xonalar bo‘lsa, kelish bilan joylashish).\n"
                                    . "12:00 Tushlik, erkin.\n"
                                    . "14:00 «Shahriston» / shunga o‘xshash mehmonxonaga joylashish.\n"
                                    . "15:00 Buxoroda ekskursiyalar:\n"
                                    . "- «Poyi Kalon» majmuasi – «Kalon» minorasi va masjidi (XII–XV),\n"
                                    . "- «Mir Arab» madrasasi (XVI) – faoliyat yuritayotgan diniy oliygoh,\n"
                                    . "- «Mirzo Ulug‘bek» (XV) va «Abdulazizxon» (XVIII) madrasalari,\n"
                                    . "- XVI asr savdo toqlari,\n"
                                    . "- «Mag‘oki Attoriy» masjidi (XII) – shaharning eng qadimiy masjidlaridan biri.\n"
                                    . "- Buxoroning jahonga mashhur qo‘g‘irchoqboz ustaxonasiga tashrif,\n"
                                    . "- «Labi Hovuz» ansambli (XVI–XVII) – sun’iy hovuz atrofidagi eski shaharning markaziy qismi,\n"
                                    . "- «Xo‘ja Nasriddin» haykali.\n"
                                    . "19:00 «Nodir Devonbegi» madrasasida folklor konserti va Fashion show bilan kechki ovqat (qo‘shimcha to‘lov 25 $ / 1 kishi).\n"
                                    . "Tungi sayr (xohlovchilar uchun).\n"
                                    . "Buxoroda tunash.",
                            ],
                        ],
                    ],
                    [
                        'day' => 5,
                        'time' => null,
                        'image' => 'XT_content/transports/afrosiyob_train.jpg',
                        'translations' => [
                            'en' => [
                                'title' => 'Bukhara – Samarkand, 23.03.2027,',
                                'description' => "07:00 – 09:00 Breakfast at the hotel.\n"
                                    . "09:30 Continuation of the excursion:\n"
                                    . "- Chor Minor Madrasa (17th c.) – madrasa with four minarets,\n"
                                    . "- Ark Fortress – residence of the rulers of Bukhara (1st c. BC – 19th c.),\n"
                                    . "- Samanid Mausoleum (10th c.) – the ruling dynasty of Bukhara in the 10th century\n"
                                    . "- Sitorai Mokhi-Khosa Palace (19th–20th c.) – suburban residence of Bukhara's rulers.\n"
                                    . "13:30 Lunch, on your own.\n"
                                    . "15:00 Transfer to the railway station (30 min.)\n"
                                    . "16:16 Departure to Samarkand via Afrosiyob high-speed train.\n"
                                    . "18:05 Arrival in Samarkand. Meet-and-greet and transfer to Sangzor Boutique Hotel / similar.\n"
                                    . "____ Dinner, on your own.\n"
                                    . "Overnight in Samarkand.",
                            ],
                            'ru' => [
                                'title' => 'Бухара – Самарканд, 23.03.2027г.,',
                                'description' => "07:00 – 09:00 Завтрак в гостинице.\n"
                                    . "09:30 Продолжение экскурсии:\n"
                                    . "- медресе «Чор минор» (XVII) – медресе с четырьмя минаретами,\n"
                                    . "- Крепость “Арк” –, резиденция правителей Бухары (I д.н.э. – XIX),\n"
                                    . "- Мавзолей «Саманидов» (X) – династия правителей Бухары в Х веке\n"
                                    . "- дворец «Ситораи Мохи Хоса» (XIX – XX) – загородная резиденция правителей Бухары.\n"
                                    . "13:30 Обед, свободное.\n"
                                    . "15:00 Трансфер в ж/д вокзал (30 мин.)\n"
                                    . "16:16 Отправление в г. Самарканд, скоростной поезд «Афрасияб».\n"
                                    . "18:05 Прибытие в г. Самарканд. Встреча и трансфер в бутик гостиницу «Сангзор» / похожие.\n"
                                    . "____ Ужин, свободное.\n"
                                    . "Ночь в Самарканде.",
                            ],
                            'uz' => [
                                'title' => 'Buxoro – Samarqand, 23.03.2027-y.,',
                                'description' => "07:00 – 09:00 Mehmonxonada nonushta.\n"
                                    . "09:30 Ekskursiya davomi:\n"
                                    . "- «Chor Minor» madrasasi (XVII) – to‘rt minorali madrasa,\n"
                                    . "- “Ark” qal’asi – Buxoro hukmdorlari qarorgohi (mil. avv. I – XIX),\n"
                                    . "- «Somoniylar» maqbarasi (X) – X asrda Buxoroni boshqargan sulola,\n"
                                    . "- «Sitorai Mohi Xosa» saroyi (XIX–XX) – Buxoro hukmdorlarining shahar tashqarisidagi qarorgohi.\n"
                                    . "13:30 Tushlik, erkin.\n"
                                    . "15:00 Temir yo‘l vokzaliga transfer (30 daq.)\n"
                                    . "16:16 «Afrosiyob» tezyurar poyezdida Samarqandga jo‘nash.\n"
                                    . "18:05 Samarqandga yetib kelish. Kutib olish va «Sangzor» / shunga o‘xshash butik-mehmonxonaga transfer.\n"
                                    . "____ Kechki ovqat, erkin.\n"
                                    . "Samarqandda tunash.",
                            ],
                        ],
                    ],
                    [
                        'day' => 6,
                        'time' => null,
                        'image' => 'XT_content/national-dishes/samarkand_palov.jpg',
                        'translations' => [
                            'en' => [
                                'title' => 'Samarkand, 24.03.2027,',
                                'description' => "07:00 – 09:00 Breakfast at the hotel.\n"
                                    . "09:30 Excursions in Samarkand:\n"
                                    . "- Gur-e-Amir Mausoleum (14th–15th c.), housing the tomb of Tamerlane and his relatives,\n"
                                    . "- Registan Square (15th–17th c.) including Ulugh Beg, Tilya-Kori, and Sher-Dor Madrasas.\n"
                                    . "12:30 Lunch and masterclass on preparing the legendary «Samarkand Plov» at Zargaron restaurant overlooking historical monuments.\n"
                                    . "15:00 Continuation of the excursion:\n"
                                    . "- Bibi-Khanym Mosque (14th c.), built in honor of Tamerlane's beloved wife,\n"
                                    . "- Siab Bazaar – one of the oldest markets in the city,\n"
                                    . "- Ulugh Beg Observatory (15th c.) – astronomer, scholar, ruler, and Tamerlane's beloved grandson,\n"
                                    . "Free time.\n"
                                    . "_____ Dinner, on your own.\n"
                                    . "20:30 Light show at Registan Square.\n"
                                    . "Overnight in Samarkand.",
                            ],
                            'ru' => [
                                'title' => 'Самарканд, 24.03.2027г.,',
                                'description' => "07:00 – 09:00 Завтрак в гостинице.\n"
                                    . "09:30 Экскурсии в Самарканде:\n"
                                    . "- мавзолей Гур-Эмир (XIV-XV), в котором находится гробница Тамерлана и его родственников,\n"
                                    . "- Площадь «Регистан» (XV-XVII) в который входят: медресе «Улугбек», медресе «Тиля-Кори», медресе «Шер-дор».\n"
                                    . "12:30 Обед и мастер класс по приготовлению легендарного «Самаркандского плова» в ресторане «Заргарон» с видом на исторические объекты.\n"
                                    . "15:00 Продолжение экскурсии:\n"
                                    . "- мечет «Биби Ханум» (XIV), построенной в честь любимой жены Тамерлана,\n"
                                    . "- рынок «Сияб» - один из древнейших рынков города,\n"
                                    . "- обсерватория Улугбека (XV) – астроном, ученый, правитель и любимый внук Тамерлана,\n"
                                    . "Свободное время.\n"
                                    . "_____ Ужин, свободное.\n"
                                    . "20:30 Посещение световое шоу на площади «Регистан».\n"
                                    . "Ночь в Самарканде.",
                            ],
                            'uz' => [
                                'title' => 'Samarqand, 24.03.2027-y.,',
                                'description' => "07:00 – 09:00 Mehmonxonada nonushta.\n"
                                    . "09:30 Samarqandda ekskursiyalar:\n"
                                    . "- Go‘ri Amir maqbarasi (XIV–XV), Amir Temur va uning qarindoshlari dafn etilgan,\n"
                                    . "- «Registon» maydoni (XV–XVII), uning tarkibiga «Ulug‘bek», «Tillakori», «Sherdor» madrasalari kiradi.\n"
                                    . "12:30 Tarixiy obidalarga qaragan «Zargaron» restoranida tushlik va afsonaviy «Samarqand palovi»ni tayyorlash master-klassi.\n"
                                    . "15:00 Ekskursiya davomi:\n"
                                    . "- Amir Temurning suyukli rafiqasi sharafiga qurilgan «Bibixonim» masjidi (XIV),\n"
                                    . "- «Siyob» bozori – shaharning eng qadimiy bozorlaridan biri,\n"
                                    . "- Ulug‘bek rasadxonasi (XV) – astronom, olim, hukmdor va Amir Temurning suyukli nabirasi,\n"
                                    . "Bo‘sh vaqt.\n"
                                    . "_____ Kechki ovqat, erkin.\n"
                                    . "20:30 «Registon» maydonidagi nur shousini tomosha qilish.\n"
                                    . "Samarqandda tunash.",
                            ],
                        ],
                    ],
                    [
                        'day' => 7,
                        'time' => null,
                        'image' => 'XT_content/samarkand/photos/samarkand6.jpg',
                        'translations' => [
                            'en' => [
                                'title' => 'Samarkand - Moscow, 25.03.2027,',
                                'description' => "07:00 – 10:00 Breakfast at the hotel.\n"
                                    . "Free time and rest at the hotel before the late flight.\n"
                                    . "12:00 Hotel check-out.\n"
                                    . "12:30 Continuation of the excursion:\n"
                                    . "- Shah-i-Zinda Complex (14th–15th c.) – an ensemble of mausoleums of Samarkand nobility,\n"
                                    . "14:00 Lunch, on your own.\n"
                                    . "15:30 Visit to the Samarkand Paper Mill using 12th-century technologies in Konigil village (a scenic natural setting; pottery masterclass available upon request, $5–7 / 1 person).\n"
                                    . "18:30 Transfer to the airport.\n"
                                    . "21:15 Departure from Samarkand, Uzbekistan Airways.\n"
                                    . "23:30 Arrival in Moscow, Vnukovo.",
                            ],
                            'ru' => [
                                'title' => 'Самарканд - Москва, 25.03.2027г.,',
                                'description' => "07:00 – 10:00 Завтрак в гостинице.\n"
                                    . "Свободное время и отдых в гостинице перед поздним вылетом.\n"
                                    . "12:00 Выселение из гостиницы.\n"
                                    . "12:30 Продолжение экскурсии:\n"
                                    . "- комплекс «Шахи Зинда» (XIV-XV) – ансамбль мавзолеев самаркандской знати,\n"
                                    . "14:00 Обед, свободное.\n"
                                    . "15:30 Посещение Фабрики по изготовлению Самаркандской бумаги по технологиям XII века в селе «Конигил» (живописное место на природе, можно заказать мастер класс по керамике, 5-7 $ / 1 чел.).\n"
                                    . "18:30 Трансфер в аэропорт.\n"
                                    . "21:15 Вылет из Самарканда, Авиалинии Узбекистана.\n"
                                    . "23:30 Прилет в Москву, Внуково.",
                            ],
                            'uz' => [
                                'title' => 'Samarqand – Moskva, 25.03.2027-y.,',
                                'description' => "07:00 – 10:00 Mehmonxonada nonushta.\n"
                                    . "Kechki parvoz oldidan bo‘sh vaqt va mehmonxonada dam olish.\n"
                                    . "12:00 Mehmonxonadan chiqish.\n"
                                    . "12:30 Ekskursiya davomi:\n"
                                    . "- «Shohi Zinda» majmuasi (XIV–XV) – Samarqand zodagonlari maqbaralari ansambli,\n"
                                    . "14:00 Tushlik, erkin.\n"
                                    . "15:30 Konigil qishlog‘idagi XII asr texnologiyalari asosida Samarqand qog‘ozi ishlab chiqarish fabrikasiga tashrif (tabiat qo‘ynidagi go‘zal maskan; xohishga ko‘ra kulolchilik master-klassi buyurtma qilish mumkin, 5–7 $ / 1 kishi).\n"
                                    . "18:30 Aeroportga transfer.\n"
                                    . "21:15 Samarqanddan O‘zbekiston Havo Yo‘llari reysi bilan uchish.\n"
                                    . "23:30 Moskva, Vnukovoga qo‘nish.",
                            ],
                        ],
                    ],
                ],
            ],
        ];
    }
}
