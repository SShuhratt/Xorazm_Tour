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
            [
                'slug' => 'khiva-khanate-journey',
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
                        'route' => 'Moscow – Urgench – Khiva – Urgench – Moscow',
                        'custom_transport' => 'Plane, air-conditioned minibus',
                        'duration' => 4,
                        'description' => 'A 4-day / 3-night sightseeing and gastronomic tour to the fairy-tale city of Khiva (05.03.2027 – 08.03.2027), offering full immersion into the magic, crafts, and cuisine of the Great Silk Road.',
                        'pricing_tiers' => [
                            ['group_size' => '10 people', 'price_per_person' => 365],
                        ],
                        'included' => [
                            'Double hotel accommodation (3 nights) with breakfast (Asia Khiva or similar)',
                            'All airport meet-and-greet transfers and excursion transfers by comfortable air-conditioned minibus',
                            'Escort guide services (3 days)',
                            'Entrance tickets to museums and historical attractions',
                            'Khorezm melon tasting',
                            'Meals: 3 lunches (including a Khiva diet plov masterclass) and 2 dinners',
                            'Folklore concert',
                        ],
                        'not_included' => [
                            'Airfare',
                            'Personal expenses',
                        ],
                    ],
                    'ru' => [
                        'title' => 'Путешествие в Хивинское ханство',
                        'route' => 'Москва – Ургенч – Хива – Ургенч – Москва',
                        'custom_transport' => 'Самолет, микроавтобус с кондиционером',
                        'duration' => 4,
                        'description' => 'Экскурсионно-гастрономический тур (4 дня / 3 ночи, 05.03.2027 – 08.03.2027) в сказочном городе Хива (Узбекистан) для полного погружения в атмосферу магии Великого Шелкового пути.',
                        'pricing_tiers' => [
                            ['group_size' => '10 чел', 'price_per_person' => 365],
                        ],
                        'included' => [
                            'Двухместное размещение в гостинице (3 ночи) с завтраком («Азия Хива» или аналогичная)',
                            'Все встречи и проводы, а также трансферы во время экскурсий на комфортабельном микроавтобусе',
                            'Услуги сопровождающего гида (3 дня)',
                            'Входные билеты в музеи и достопримечательности',
                            'Дегустация Хорезмской дыни',
                            'Питание: 3 обеда (включая мастер-класс по приготовлению Хивинского плова) и 2 ужина',
                            'Фольклорный концерт',
                        ],
                        'not_included' => [
                            'Авиабилеты',
                            'Личные расходы',
                        ],
                    ],
                    'uz' => [
                        'title' => 'Xiva xonligiga sayohat',
                        'route' => 'Moskva – Urganch – Xiva – Urganch – Moskva',
                        'custom_transport' => 'Samolyot, konditsionerli mikroavtobus',
                        'duration' => 4,
                        'description' => 'Buyuk Ipak yo‘lining sehrli muhitiga to‘liq sho‘ng‘ish uchun mo‘ljallangan ertaknamo Xiva shahriga 4 kunlik / 3 kechalik (05.03.2027 – 08.03.2027) ekskursiya va gastronomik tur.',
                        'pricing_tiers' => [
                            ['group_size' => '10 kishi', 'price_per_person' => 365],
                        ],
                        'included' => [
                            'Mehmonxonada ikki kishilik joylashish (3 kecha), nonushta bilan («Asia Khiva» yoki shunga o‘xshash)',
                            'Aeroportda kutib olish/kuzatish va ekskursiyalar davomida qulay konditsionerli mikroavtobusda barcha transferlar',
                            'Hamroh gid xizmatlari (3 kun)',
                            'Muzeylar va tarixiy obidalarga kirish chiptalari',
                            'Xorazm qovunlari degustatsiyasi',
                            'Ovqatlanish: 3 ta tushlik (Xiva parhez palovi master-klassi bilan) va 2 ta kechki ovqat',
                            'Folklor konserti',
                        ],
                        'not_included' => [
                            'Aviachiptalar',
                            'Shaxsiy xarajatlar',
                        ],
                    ],
                ],
                'schedules' => [
                    [
                        'day' => 1,
                        'time' => '22:20:00',
                        'image' => 'XT_content/transports/domestic_flight.jpg',
                        'translations' => [
                            'en' => [
                                'title' => 'Departure from Moscow (05.03.2027)',
                                'description' => '22:20 Evening flight departure from Moscow (Vnukovo Airport) to Urgench.',
                            ],
                            'ru' => [
                                'title' => 'Вылет из Москвы (05.03.2027)',
                                'description' => '22:20 Вылет из Москвы (аэропорт Внуково) в Ургенч.',
                            ],
                            'uz' => [
                                'title' => 'Moskvadan uchish (05.03.2027)',
                                'description' => '22:20 Moskva (Vnukovo aeroporti)dan Urganchga parvoz.',
                            ],
                        ],
                    ],
                    [
                        'day' => 2,
                        'time' => '03:55:00',
                        'image' => 'XT_content/transports/minibus.jpg',
                        'translations' => [
                            'en' => [
                                'title' => 'Arrival in Urgench & Transfer to Khiva (06.03.2027)',
                                'description' => '03:55 Arrival in Urgench. Airport greeting, 30-minute transfer and check-in at Asia Khiva Hotel (or similar). 07:00–10:00 Breakfast, free time to rest. 13:00 Lunch at the hotel restaurant.',
                            ],
                            'ru' => [
                                'title' => 'Прилет в Ургенч и размещение в Хиве (06.03.2027)',
                                'description' => '03:55 Прилет в Ургенч. Встреча в аэропорту с табличкой, трансфер (30 мин) и размещение в гостинице «Азия Хива» (или аналогичной). 07:00–10:00 Завтрак, отдых. 13:00 Обед в ресторане гостиницы.',
                            ],
                            'uz' => [
                                'title' => 'Urganchga kelish va Xivaga joylashish (06.03.2027)',
                                'description' => '03:55 Urganch aeroportiga qo‘nish, kutib olish va «Asia Khiva» (yoki shunga o‘xshash) mehmonxonasiga transfer (30 daqiqa). 07:00–10:00 Nonushta va dam olish. 13:00 Mehmonxona restoranida tushlik.',
                            ],
                        ],
                    ],
                    [
                        'day' => 2,
                        'time' => '14:00:00',
                        'image' => 'XT_content/khiva/Photos/khiva1.jpg',
                        'translations' => [
                            'en' => [
                                'title' => 'Ichan-Kala UNESCO Guided Tour',
                                'description' => 'Guided exploration of Ichan-Kala: Muhammad Amin Khan Madrasa & Kalta Minor Minaret (19th c.), Kunya-Ark Fortress and Kurinish-Khana throne hall (17th c.), Muhammad Rahimkhan Feruz Madrasa (19th c.), Mennonite Museum (Khiva Germans & Anna German heritage), plus woodcarving, handmade carpet, and puppet workshops.',
                            ],
                            'ru' => [
                                'title' => 'Экскурсия по музею-заповеднику «Ичан-Кала»',
                                'description' => 'Осмотр объектов ЮНЕСКО: медресе Мухаммед Амин-хана и минарет Кальта-Минор (XIX в.), крепость Куня-Арк и Куриниш-хана (XVII в.), медресе Мухаммад Рахимхана Феруза (XIX в.), музей меннонитов (история хивинских немцев и Анны Герман), мастерские резьбы по дереву, ковроткачества и кукловодов.',
                            ],
                            'uz' => [
                                'title' => 'Ichan-Qal’a muzey-qo‘riqxonasi bo‘ylab ekskursiya',
                                'description' => 'YUNESKO merosi bo‘ylab sayohat: Muhammad Aminxon madrasasi va Kalta Minor (XIX asr), Ko‘hna Ark va Ko‘rinishxona (XVII asr), Muhammad Rahimxon Feruz madrasasi (XIX asr), Mennonitlar muzeyi (Xiva nemislari va Anna German merosi), yog‘och o‘ymakorligi, qo‘lda gilam to‘qish va qo‘g‘irchoq ustaxonalari.',
                            ],
                        ],
                    ],
                    [
                        'day' => 2,
                        'time' => '19:00:00',
                        'image' => 'XT_content/festivals/Lazgi-festival/photo_2025-12-31_23-14-32.jpg',
                        'translations' => [
                            'en' => [
                                'title' => 'Folklore Dinner & Night Walk in Khiva',
                                'description' => '19:00 Dinner with live folklore concert at Mirzaboshi national restaurant overlooking historic monuments. 20:30 Magical illuminated night walk through Ichan-Kala. Overnight in Khiva.',
                            ],
                            'ru' => [
                                'title' => 'Ужин с фольклорным концертом и ночная прогулка',
                                'description' => '19:00 Ужин с фольклорным концертом в национальном ресторане «Мирзабоши» с видом на исторические памятники. 20:30 Ночная прогулка по освещенной крепости Ичан-Кала. Ночь в Хиве.',
                            ],
                            'uz' => [
                                'title' => 'Folklor konsertli kechki ovqat va tungi sayr',
                                'description' => '19:00 Tarixiy obidalarga qaragan «Mirzaboshi» milliy restoranida folklor konserti bilan kechki ovqat. 20:30 Chiroqlar bilan bezatilgan tungi Xiva bo‘ylab sehrli sayr. Xivada tunash.',
                            ],
                        ],
                    ],
                    [
                        'day' => 3,
                        'time' => '10:00:00',
                        'image' => 'XT_content/festivals/Qovun-sayli/photo_2025-12-31_23-16-28.jpg',
                        'translations' => [
                            'en' => [
                                'title' => 'Caravanserai Bazaar, Melon Tasting & Plov Masterclass (07.03.2027)',
                                'description' => '07:00–10:00 Breakfast. 10:00 Visit 19th-century Caravanserai eastern bazaar (ceramics, souvenirs, national garments). 11:30 Tasting of world-famous Khorezm winter melons. 12:00 Lunch and Khiva diet plov cooking masterclass at Khiva Moon national house.',
                            ],
                            'ru' => [
                                'title' => 'Караван-сарай, дегустация дынь и мастер-класс плова (07.03.2027)',
                                'description' => '07:00–10:00 Завтрак. 10:00 Посещение средневекового рынка «Каравансарай» (XIX в.) — сувениры, керамика, национальная одежда. 11:30 Дегустация знаменитых сортов Хорезмской дыни. 12:00 Обед и мастер-класс по приготовлению Хивинского диетического плова в национальном доме «Khiva Moon».',
                            ],
                            'uz' => [
                                'title' => 'Karvonsaroy, qovun degustatsiyasi va palov master-klassi (07.03.2027)',
                                'description' => '07:00–10:00 Nonushta. 10:00 XIX asr Karvonsaroy sharq bozoriga tashrif (kulolchilik, suvenirlar, milliy liboslar). 11:30 Mashhur Xorazm qishki qovunlari degustatsiyasi. 12:00 «Khiva Moon» milliy uyida tushlik va Xiva parhez palovi tayyorlash master-klassi.',
                            ],
                        ],
                    ],
                    [
                        'day' => 3,
                        'time' => '14:30:00',
                        'image' => 'XT_content/khiva/Photos/khiva3.jpg',
                        'translations' => [
                            'en' => [
                                'title' => 'Khorezm Silk Museum, Tash-Hovli Palace & Fortress Wall',
                                'description' => '14:30 Khorezm Silk Museum workshops (cocoon reeling, loom weaving, batik scarf dyeing), 19th-century Tash-Hovli Palace (royal harem), and climbing the Ichan-Kala fortress wall. 19:00 Dinner at Ayvan restaurant inside Ichan-Kala. Overnight in Khiva.',
                            ],
                            'ru' => [
                                'title' => 'Музей шёлка Хорезма, дворец Таш-Хаули и стена крепости',
                                'description' => '14:30 Музей шёлка Хорезма (мастер-классы: намотка нити из кокона, ткачество, роспись батиком), комплекс Таш-Хаули (XIX в.) и подъем на крепостную стену Ичан-Калы. 19:00 Ужин в ресторане «Айван» внутри крепости. Ночь в Хиве.',
                            ],
                            'uz' => [
                                'title' => 'Xorazm ipak muzeyi, Tosh-Hovli saroyi va qal’a devori',
                                'description' => '14:30 Xorazm ipak muzeyida master-klasslar (pilladan ip yigirish, dastgohda to‘qish, batik bo‘yash), Tosh-Hovli saroyi (XIX asr) va Ichan-Qal’a devoriga chiqish. 19:00 Ichan-Qal’a ichidagi «Ayvon» restoranida kechki ovqat. Xivada tunash.',
                            ],
                        ],
                    ],
                    [
                        'day' => 4,
                        'time' => '10:30:00',
                        'image' => 'XT_content/khiva/Photos/khiva2.jpg',
                        'translations' => [
                            'en' => [
                                'title' => 'Juma Mosque, Pahlavan Mahmud & Islam Khoja (08.03.2027)',
                                'description' => '07:00–10:00 Breakfast. 10:30 Continued Ichan-Kala tour: 18th-century Juma Mosque, Pahlavan Mahmud Mausoleum (14th–19th c.), and Islam Khoja Madrasa & Minaret (19th–20th c.). 13:00 Lunch at Arkhi Terrasa restaurant with panoramic monument views.',
                            ],
                            'ru' => [
                                'title' => 'Мечеть Джума, Пахлаван Махмуд и Ислам Ходжа (08.03.2027)',
                                'description' => '07:00–10:00 Завтрак. 10:30 Продолжение экскурсии по Ичан-Кале: мечеть Джума (XVIII в.), мавзолей Пахлаван Махмуда (XIV–XIX вв.), медресе и минарет Ислам Ходжа (XIX–XX вв.). 13:00 Обед в ресторане «Архи Терраса» с панорамным видом.',
                            ],
                            'uz' => [
                                'title' => 'Juma masjidi, Pahlavon Mahmud va Islom Xo‘ja (08.03.2027)',
                                'description' => '07:00–10:00 Nonushta. 10:30 Ichan-Qal’a bo‘ylab davomiy ekskursiya: Juma masjidi (XVIII asr), Pahlavon Mahmud maqbarasi (XIV–XIX asrlar), Islom Xo‘ja madrasasi va minorasi (XIX–XX asrlar). 13:00 «Arxi Terrasa» restoranida tushlik.',
                            ],
                        ],
                    ],
                    [
                        'day' => 4,
                        'time' => '14:30:00',
                        'image' => 'XT_content/khiva/Photos/khiva5.jpg',
                        'translations' => [
                            'en' => [
                                'title' => 'Nurullabay Palace & Flight to Moscow',
                                'description' => '14:30 Excursion to the 19th–20th century Nurullabay Palace (summer residence built with Russian masters). 16:00 Transfer to Urgench Airport. 19:00 Departure to Moscow (20:50 arrival).',
                            ],
                            'ru' => [
                                'title' => 'Дворец Нуруллабай и вылет в Москву',
                                'description' => '14:30 Экскурсия во дворец Нуруллабай (XIX–XX вв.) — загородная резиденция хивинских ханов. 16:00 Трансфер в аэропорт Ургенча. 19:00 Вылет в Москву (прилет в 20:50).',
                            ],
                            'uz' => [
                                'title' => 'Nurullaboy saroyi va Moskvaga qaytish',
                                'description' => '14:30 Xiva xonlarining shahar tashqarisidagi Nurullaboy saroyiga ekskursiya (XIX–XX asrlar). 16:00 Urganch aeroportiga transfer. 19:00 Moskvaga parvoz (20:50 da qo‘nish).',
                            ],
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'navruz-eastern-fairytale',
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
                        'title' => 'Eastern New Year Fairytale (Navruz Holiday Tour)',
                        'route' => 'Moscow – Urgench – Khiva – Bukhara – Samarkand – Moscow',
                        'custom_transport' => 'Plane, high-speed train, air-conditioned minibus',
                        'duration' => 7,
                        'description' => 'Celebrate Navruz ("New Day", March 19–25, 2027) across Khiva, Bukhara, and Samarkand: join joyful spring rituals, overnight Sumalak cooking, folklore concerts, culinary masterclasses, and high-speed rail journeys along the Great Silk Road.',
                        'pricing_tiers' => [
                            ['group_size' => '6 people', 'price_per_person' => 750],
                            ['group_size' => '8 people', 'price_per_person' => 710],
                            ['group_size' => '10 people', 'price_per_person' => 670],
                        ],
                        'included' => [
                            'Double hotel accommodation (6 nights) with breakfast',
                            'All airport/station transfers and excursion transfers in a comfortable air-conditioned minibus',
                            'High-speed train tickets along the Khiva – Bukhara – Samarkand route',
                            'Local guide services in each city (6 days)',
                            'Entrance tickets to museums and historical attractions',
                            'Khorezm melon tasting in Khiva',
                            'Meals: 2 lunches (including Shivit Oshi and Samarkand Plov masterclasses) and 1 festive dinner in Khiva',
                            'Folklore concert and traditional preparation of Sumalak — the signature Navruz dish',
                        ],
                        'not_included' => [
                            'Airfare',
                            'Lunches and dinners not specified in the included program',
                            'Optional add-on: Khorezm Silk Museum & batik scarf masterclass ($5/person)',
                            'Optional add-on: 1.5 kg Samarkand bread baking masterclass ($7/person)',
                            'Optional add-on: Nodir Devonbegi folklore dinner & fashion show in Bukhara ($25/person)',
                            'Optional add-on: El Merosi Historical Costume Theatre ($20/person) & Khovrenko Winery wine tasting ($30/person) in Samarkand',
                        ],
                    ],
                    'ru' => [
                        'title' => 'Восточная Новогодняя сказка (Тур на Навруз)',
                        'route' => 'Москва – Ургенч – Хива – Бухара – Самарканд – Москва',
                        'custom_transport' => 'Самолет, скоростной поезд, микроавтобус с кондиционером',
                        'duration' => 7,
                        'description' => '«Навруз» означает «новый день» и празднуется 19–25 марта 2027 г. как начало весны и нового года. Погрузитесь в обрядовые песни, ночное приготовление «Сумаляка», древнюю архитектуру и гастрономию Хивы, Бухары и Самарканда.',
                        'pricing_tiers' => [
                            ['group_size' => '6 чел', 'price_per_person' => 750],
                            ['group_size' => '8 чел', 'price_per_person' => 710],
                            ['group_size' => '10 чел', 'price_per_person' => 670],
                        ],
                        'included' => [
                            'Двухместное размещение в гостиницах (6 ночей) с завтраком',
                            'Все встречи и проводы, а также трансферы во время экскурсий на комфортабельном микроавтобусе',
                            'Ж/д билеты на скоростной поезд по маршруту Хива – Бухара – Самарканд',
                            'Услуги локального гида в каждом городе (6 дней)',
                            'Входные билеты в музеи и достопримечательности',
                            'Дегустация дыни в Хиве',
                            'Питание: 2 обеда (включая мастер-классы «Шивит оши» и «Самаркандский плов») и 1 праздничный ужин в Хиве',
                            'Фольклорный концерт и приготовление «Сумаляк» — главного блюда праздника Навруз',
                        ],
                        'not_included' => [
                            'Авиабилеты',
                            'Обеды и ужины, не включенные в стоимость программы',
                            'Дополнительно по желанию: Музей шёлка Хорезма и батик (5 $ / чел)',
                            'Дополнительно по желанию: мастер-класс Самаркандских лепешек 1,5 кг (7 $ / чел)',
                            'Дополнительно по желанию: ужин и Fashion show в медресе Нодир Диванбеги в Бухаре (25 $ / чел)',
                            'Дополнительно по желанию: театр костюма «Эл Мероси» (20 $ / чел) и дегустация вин на заводе им. Ховренко (30 $ / чел)',
                        ],
                    ],
                    'uz' => [
                        'title' => 'Sharqona Yangi yil ertagi (Navro‘z bayrami turi)',
                        'route' => 'Moskva – Urganch – Xiva – Buxoro – Samarqand – Moskva',
                        'custom_transport' => 'Samolyot, tezyurar poyezd, konditsionerli mikroavtobus',
                        'duration' => 7,
                        'description' => '19–25-mart 2027-yilda Xiva, Buxoro va Samarqand bo‘ylab Navro‘z («yangi kun») bayramini nishonlang: sumalak sayli, folklor konsertlari, gastronomik master-klasslar va Buyuk Ipak yo‘lining durdona shaharlari.',
                        'pricing_tiers' => [
                            ['group_size' => '6 kishi', 'price_per_person' => 750],
                            ['group_size' => '8 kishi', 'price_per_person' => 710],
                            ['group_size' => '10 kishi', 'price_per_person' => 670],
                        ],
                        'included' => [
                            'Mehmonxonalarda ikki kishilik joylashish (6 kecha), nonushta bilan',
                            'Aeroport va vokzalda kutib olish/kuzatish hamda qulay konditsionerli mikroavtobusda barcha transferlar',
                            'Xiva – Buxoro – Samarqand yo‘nalishi bo‘yicha tezyurar poyezd chiptalari',
                            'Har bir shaharda mahalliy gid xizmatlari (6 kun)',
                            'Muzeylar va tarixiy obidalarga kirish chiptalari',
                            'Xivada Xorazm qovunlari degustatsiyasi',
                            'Ovqatlanish: 2 ta tushlik («Shivit oshi» va «Samarqand palovi» master-klasslari bilan) va Xivada 1 ta bayram kechki ovqati',
                            'Folklor konserti va Navro‘zning bosh taomi — Sumalak tayyorlash marosimi',
                        ],
                        'not_included' => [
                            'Aviachiptalar',
                            'Dastur narxiga kiritilmagan tushlik va kechki ovqatlar',
                            'Qo‘shimcha xizmat: Xorazm ipak muzeyi va batik master-klassi (kishiga $5)',
                            'Qo‘shimcha xizmat: 1,5 kg Samarqand noni yopish master-klassi (kishiga $7)',
                            'Qo‘shimcha xizmat: Buxoroda Nodir Devonbegi madrasasida kechki ovqat va moda namoyishi (kishiga $25)',
                            'Qo‘shimcha xizmat: Samarqandda «El Merosi» teatri (kishiga $20) va Xovrenko zavodida vino degustatsiyasi (kishiga $30)',
                        ],
                    ],
                ],
                'schedules' => [
                    [
                        'day' => 1,
                        'time' => '22:20:00',
                        'image' => 'XT_content/transports/domestic_flight.jpg',
                        'translations' => [
                            'en' => [
                                'title' => 'Night Flight from Moscow (19.03.2027)',
                                'description' => '22:20 Night flight departure from Moscow (Vnukovo) via Uzbekistan Airways to Urgench.',
                            ],
                            'ru' => [
                                'title' => 'Ночной вылет из Москвы (19.03.2027)',
                                'description' => '22:20 Ночной вылет из Москвы (Внуково), Авиалинии Узбекистана, рейс в Ургенч.',
                            ],
                            'uz' => [
                                'title' => 'Moskvadan tungi parvoz (19.03.2027)',
                                'description' => '22:20 O‘zbekiston Havo Yo‘llari reysi bilan Moskva (Vnukovo)dan Urganchga uchish.',
                            ],
                        ],
                    ],
                    [
                        'day' => 2,
                        'time' => '14:10:00',
                        'image' => 'XT_content/khiva/Photos/khiva_main.jpg',
                        'translations' => [
                            'en' => [
                                'title' => 'Khiva Arrival, Ichan-Kala & Navruz Sumalak Celebration (20.03.2027)',
                                'description' => '03:55 Arrival in Urgench & check-in at Asia Khiva Hotel. Morning rest & breakfast. 14:10 Ichan-Kala tour (Muhammad Amin Khan Madrasa, Kalta Minor, Kunya-Ark & Kurinish-Khana, Feruz Madrasa, Mennonite Museum, craft workshops). 18:00 Navruz festivities, folklore concerts & overnight Sumalak cooking. 19:30 Festive dinner at Mirzaboshi & night walk.',
                            ],
                            'ru' => [
                                'title' => 'Хива: Ичан-Кала, праздник Навруз и Сумаляк (20.03.2027)',
                                'description' => '03:55 Прилет в Ургенч и размещение в гостинице «Азия Хива», завтрак и отдых. 14:10 Экскурсия по Ичан-Кале (Кальта-Минор, Куня-Арк, медресе Феруза, музей меннонитов, мастерские). 18:00 Праздник Навруз — фольклорные концерты и приготовление «Сумаляка». 19:30 Праздничный ужин в «Мирзабоши» и ночная прогулка.',
                            ],
                            'uz' => [
                                'title' => 'Xiva: Ichan-Qal’a, Navro‘z sayli va Sumalak (20.03.2027)',
                                'description' => '03:55 Urganchga qo‘nish, «Asia Khiva» mehmonxonasiga joylashish va dam olish. 14:10 Ichan-Qal’a bo‘ylab ekskursiya (Kalta Minor, Ko‘hna Ark, Feruz madrasasi, Mennonitlar muzeyi, ustaxonalar). 18:00 Navro‘z bayrami, folklor konsertlari va Sumalak pishirish marosimi. 19:30 «Mirzaboshi»da bayramona kechki ovqat va tungi sayr.',
                            ],
                        ],
                    ],
                    [
                        'day' => 3,
                        'time' => '10:30:00',
                        'image' => 'XT_content/national-dishes/xorazm_shivit_osh.jpg',
                        'translations' => [
                            'en' => [
                                'title' => 'Khiva Heritage, Shivit Oshi Masterclass & Melon Tasting (21.03.2027)',
                                'description' => '10:30 Juma Mosque, Pahlavan Mahmud Mausoleum, Islam Khoja Madrasa & Minaret. 12:00 Lunch and royal Shivit Oshi cooking masterclass at Khiva Moon. 14:30 Tash-Hovli Palace harem & 19th-century Caravanserai shopping. 18:00 Khorezm melon tasting.',
                            ],
                            'ru' => [
                                'title' => 'Хива: Шивит оши, Таш-Хаули и дегустация дынь (21.03.2027)',
                                'description' => '10:30 Мечеть Джума, мавзолей Пахлаван Махмуда, медресе и минарет Ислам Ходжа. 12:00 Обед и мастер-класс по приготовлению ханского блюда «Шивит оши» в «Khiva Moon». 14:30 Дворец Таш-Хаули и рынок Каравансарай. 18:00 Дегустация Хорезмской дыни.',
                            ],
                            'uz' => [
                                'title' => 'Xiva: Shivit oshi master-klassi va qovun sayli (21.03.2027)',
                                'description' => '10:30 Juma masjidi, Pahlavon Mahmud maqbarasi, Islom Xo‘ja majmuasi. 12:00 «Khiva Moon» milliy uyida tushlik va xonlar taomi «Shivit oshi» master-klassi. 14:30 Tosh-Hovli saroyi va Karvonsaroy bozori. 18:00 Xorazm qovunlari degustatsiyasi.',
                            ],
                        ],
                    ],
                    [
                        'day' => 4,
                        'time' => '07:10:00',
                        'image' => 'XT_content/bukhara/photos/bukhara1.jpg',
                        'translations' => [
                            'en' => [
                                'title' => 'Train to Bukhara & Old City Ensemble (22.03.2027)',
                                'description' => '07:10 High-speed train from Khiva to Bukhara (arrives 10:38), check-in at Shahriston Hotel. 15:00 Bukhara walking tour: Poi-Kalyan minaret & mosque, Mir-i-Arab, Ulugh Beg & Abdulaziz Khan madrasas, 16th-c. trading domes, Magoki Attori Mosque, puppet workshop, Lyabi-Hauz & Khoja Nasreddin. 19:00 Optional Nodir Devonbegi folklore dinner & fashion show ($25/person).',
                            ],
                            'ru' => [
                                'title' => 'Переезд в Бухару и Старый город (22.03.2027)',
                                'description' => '07:10 Скоростной поезд Хива – Бухара (прибытие 10:38), размещение в гостинице «Шахристон». 15:00 Экскурсия: Пойи-Калон, медресе Мир Араб, Улугбека и Абдулазизхана, торговые купола XVI в., мечеть Магоки Аттори, мастерская кукловода, Ляби-Хауз и Ходжа Насреддин. 19:00 По желанию ужин и Fashion show в медресе Нодир Диванбеги (25 $).',
                            ],
                            'uz' => [
                                'title' => 'Buxoroga poyezd safari va Eski shahar (22.03.2027)',
                                'description' => '07:10 Xivadan Buxoroga tezyurar poyezd (10:38 yetib kelish), «Shahriston» mehmonxonasiga joylashish. 15:00 Poy-Kalon, Mir Arab, Ulug‘bek va Abdulazizxon madrasalari, XVI asr savdo toqlari, Mag‘oki Attoriy, qo‘g‘irchoq ustaxonasi, Labi Hovuz va Xo‘ja Nasriddin. 19:00 Ixtiyoriy Nodir Devonbegi kechki ovqati ($25).',
                            ],
                        ],
                    ],
                    [
                        'day' => 5,
                        'time' => '09:30:00',
                        'image' => 'XT_content/transports/afrosiyob_train.jpg',
                        'translations' => [
                            'en' => [
                                'title' => 'Bukhara Palaces & Afrosiyob Train to Samarkand (23.03.2027)',
                                'description' => '09:30 Chor Minor Madrasa, Ark Fortress, 10th-century Samanid Mausoleum, and Sitorai Mokhi-Khosa Summer Palace. 15:00 Station transfer; 16:16 Afrosiyob high-speed train to Samarkand (arrives 18:05). Check-in at Sangzor Boutique Hotel.',
                            ],
                            'ru' => [
                                'title' => 'Бухара и скоростной поезд «Афрасияб» в Самарканд (23.03.2027)',
                                'description' => '09:30 Медресе Чор-Минор, крепость Арк, мавзолей Саманидов (X в.), загородный дворец Ситораи Мохи-Хоса. 15:00 Трансфер на вокзал, 16:16 скоростной поезд «Афрасияб» в Самарканд (прибытие 18:05), заселение в бутик-отель «Сангзор».',
                            ],
                            'uz' => [
                                'title' => 'Buxoro saroylari va Afrosiyobda Samarqandga safar (23.03.2027)',
                                'description' => '09:30 Chor Minor madrasasi, Ark qal’asi, Somoniylar maqbarasi (X asr), Sitorai Mohi-Xosa saroyi. 15:00 Vokzalga transfer; 16:16 «Afrosiyob» tezyurar poyezdida Samarqandga jo‘nash (18:05 yetib kelish), «Sangzor» butik-mehmonxonasiga joylashish.',
                            ],
                        ],
                    ],
                    [
                        'day' => 6,
                        'time' => '09:30:00',
                        'image' => 'XT_content/national-dishes/samarkand_palov.jpg',
                        'translations' => [
                            'en' => [
                                'title' => 'Samarkand Icons, Plov Masterclass & Registan Light Show (24.03.2027)',
                                'description' => '09:30 Gur-e-Amir Mausoleum and Registan Square (Ulugh Beg, Sher-Dor & Tilya-Kori madrasas). 12:30 Lunch and legendary Samarkand Plov masterclass at Zargaron restaurant. 15:00 Bibi-Khanym Mosque, Siab Bazaar, and Ulugh Beg Observatory. 20:30 Evening light show at Registan Square.',
                            ],
                            'ru' => [
                                'title' => 'Самарканд: Регистан, мастер-класс плова и световое шоу (24.03.2027)',
                                'description' => '09:30 Мавзолей Гур-Эмир и площадь Регистан (медресе Улугбека, Шер-Дор и Тилля-Кари). 12:30 Обед и мастер-класс легендарного Самаркандского плова в ресторане «Заргарон». 15:00 Мечеть Биби-Ханум, Сиабский базар и обсерватория Улугбека. 20:30 Световое шоу на площади Регистан.',
                            ],
                            'uz' => [
                                'title' => 'Samarqand: Registon, palov master-klassi va nur shousi (24.03.2027)',
                                'description' => '09:30 Go‘ri Amir maqbarasi va Registon maydoni (Ulug‘bek, Sherdor, Tillakori madrasalari). 12:30 «Zargaron» restoranida tushlik va Samarqand palovi master-klassi. 15:00 Bibixonim masjidi, Siyob bozori va Ulug‘bek rasadxonasi. 20:30 Registon maydonida kechki nur shousi.',
                            ],
                        ],
                    ],
                    [
                        'day' => 7,
                        'time' => '12:30:00',
                        'image' => 'XT_content/samarkand/photos/samarkand6.jpg',
                        'translations' => [
                            'en' => [
                                'title' => 'Shah-i-Zinda, Konigil Paper Mill & Flight Home (25.03.2027)',
                                'description' => 'Morning rest & 12:00 check-out. 12:30 Shah-i-Zinda necropolis ensemble. 15:30 Konigil 12th-century Samarkand mulberry paper mill (optional pottery masterclass $5–7). 18:30 Airport transfer. 21:15 Uzbekistan Airways flight from Samarkand to Moscow (23:30 arrival at Vnukovo).',
                            ],
                            'ru' => [
                                'title' => 'Шахи-Зинда, бумажная фабрика Конигил и вылет домой (25.03.2027)',
                                'description' => 'Утренний отдых и выселение в 12:00. 12:30 Ансамбль мавзолеев Шахи-Зинда (XIV–XV вв.). 15:30 Фабрика самаркандской бумаги XII века в селе Конигил (по желанию мастер-класс керамики 5–7 $). 18:30 Трансфер в аэропорт. 21:15 Вылет в Москву (прилет во Внуково в 23:30).',
                            ],
                            'uz' => [
                                'title' => 'Shohi Zinda, Konigil qog‘oz fabrikasi va qaytish (25.03.2027)',
                                'description' => 'Ertalab dam olish va 12:00 da mehmonxonadan chiqish. 12:30 Shohi Zinda majmuasi (XIV–XV asrlar). 15:30 Konigil qishlog‘idagi XII asr Samarqand qog‘ozi fabrikasi (kulolchilik master-klassi $5–7). 18:30 Aeroportga transfer. 21:15 Moskvaga parvoz (23:30 Vnukovoga qo‘nish).',
                            ],
                        ],
                    ],
                ],
            ],
        ];

        foreach ($tours as $data) {
            $existingTour = Tour::where('slug', $data['slug'])->first();
            $attrs = [
                'status' => 'active',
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
                $attrs['sort_order'] = 1;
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
        }
    }
}
