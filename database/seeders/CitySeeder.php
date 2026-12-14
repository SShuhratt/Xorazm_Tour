<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\CityTranslation;
use App\Models\Image;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cities = [
            'khiva' => [
                'coords' => [41.3783, 60.3639],
                'translations' => [
                    'en' => [
                        'name' => 'Khiva',
                        'description' => 'Over 2,500 years old in the Khorezm oasis along the Amu Darya delta, Khiva preserves the walled inner city of Ichan-Kala intact with blue-tiled minarets, royal palaces, and medieval caravanserais.',
                        'era' => 'X-XIX Centuries',
                        'heritage_status' => 'UNESCO World Heritage',
                        'recommended_time' => '2-3 Days Visit',
                        'highlights' => [
                            [
                                'id' => 1,
                                'title' => 'Kalta Minor Minaret',
                                'description' => 'Commissioned in 1851 by Muhammad Amin Khan, this massive minaret was intended to reach 70-80 meters, allowing one to see all the way to Bukhara. Construction halted at 29 meters after the Khan\'s death.',
                                'image' => '/XT_content/khiva/Photos/khiva1.jpg',
                                'time' => '1851',
                            ],
                            [
                                'id' => 2,
                                'title' => 'Islam Khodja Complex',
                                'description' => 'Built in 1908-1910, the complex features a minaret standing at 56.6 meters and a madrasah. It represents the peak of Khiva\'s late Islamic architectural traditions, offering a majestic view of the entire city.',
                                'image' => '/XT_content/khiva/Photos/khiva2.jpg',
                                'time' => '1910',
                            ],
                            [
                                'id' => 3,
                                'title' => 'Tosh Hovli Palace',
                                'description' => 'Constructed by Allah Kuli Khan in the 1830s, this labyrinthine palace contains over 150 rooms, featuring three main courtyards for reception, court, and harem, adorned with exquisite blue majolica.',
                                'image' => '/XT_content/khiva/Photos/khiva3.jpg',
                                'time' => '1830',
                            ],
                        ],
                    ],
                    'ru' => [
                        'name' => 'Хива',
                        'description' => 'Древний оазисный город в низовьях Амударьи с более чем 2500-летней историей. Внутренняя крепость Ичан-Кала сохранила подлинные минареты, ханские дворцы и средневековые медресе.',
                        'era' => 'X-XIX Века',
                        'heritage_status' => 'Наследие ЮНЕСКО',
                        'recommended_time' => '2-3 Дня',
                        'highlights' => [
                            [
                                'id' => 1,
                                'title' => 'Минарет Кальта-Минор',
                                'description' => 'Строительство этого массивного минарета началось в 1851 году по приказу Мухаммад Амин-хана. Планировалось достичь высоты 70-80 метров, но после его гибели стройка остановилась на высоте 29 метров.',
                                'image' => '/XT_content/khiva/Photos/khiva1.jpg',
                                'time' => '1851',
                            ],
                            [
                                'id' => 2,
                                'title' => 'Комплекс Ислам-Ходжа',
                                'description' => 'Построенный в 1908-1910 годах, этот комплекс включает в себя минарет высотой 56,6 метров и медресе, олицетворяя пик позднего исламского зодчества и открывая панорамный вид на весь город.',
                                'image' => '/XT_content/khiva/Photos/khiva2.jpg',
                                'time' => '1910',
                            ],
                            [
                                'id' => 3,
                                'title' => 'Дворец Таш-Хаули',
                                'description' => 'Построенный Аллакули-ханом в 1830-х годах, этот дворец-лабиринт содержит более 150 комнат с тремя главными дворами (для приемов, суда и гарема), украшенными изысканной голубой майоликой.',
                                'image' => '/XT_content/khiva/Photos/khiva3.jpg',
                                'time' => '1830',
                            ],
                        ],
                    ],
                    'uz' => [
                        'name' => 'Xiva',
                        'description' => '2500 yildan ortiq tarixga ega Xorazm vohasining gavhari. Uning ichki Ichan-Qal’a majmuasi ko‘hna minoralar, xon saroylari va madrasalari bilan ochiq osmon ostidagi noyob muzey shahar sanaladi.',
                        'era' => 'X-XIX Asrlar',
                        'heritage_status' => 'YUNESKO Merosi',
                        'recommended_time' => '2-3 Kunlik Ziyorat',
                        'highlights' => [
                            [
                                'id' => 1,
                                'title' => 'Kalta Minor minorasi',
                                'description' => '1851-yilda Muhammad Aminxon tomonidan qurilishi boshlangan ushbu minoraning balandligi 70-80 metr bo\'lishi rejalashtirilgan edi. Xon vafotidan so\'ng qurilish 29 metrda to\'xtatilgan.',
                                'image' => '/XT_content/khiva/Photos/khiva1.jpg',
                                'time' => '1851',
                            ],
                            [
                                'id' => 2,
                                'title' => 'Islom Xo\'ja majmuasi',
                                'description' => '1908-1910 yillarda bunyod etilgan ushbu majmua 56.6 metrli minora va madrasani o\'z ichiga oladi. U Xiva me\'morchilik an\'analarining cho\'qqisi bo\'lib, butun shaharga go\'zal manzara ochadi.',
                                'image' => '/XT_content/khiva/Photos/khiva2.jpg',
                                'time' => '1910',
                            ],
                            [
                                'id' => 3,
                                'title' => 'Tosh Hovli saroyi',
                                'description' => '1830-yillarda Olloqulixon tomonidan qurilgan ushbu saroy 150 dan ortiq xonadan iborat bo\'lib, unda qabulxona, sud va haram uchun mo\'ljallangan hovlilar zangori koshinlar bilan bezatilgan.',
                                'image' => '/XT_content/khiva/Photos/khiva3.jpg',
                                'time' => '1830',
                            ],
                        ],
                    ],
                ],
            ],
            'samarkand' => [
                'coords' => [39.6542, 66.9597],
                'translations' => [
                    'en' => [
                        'name' => 'Samarkand',
                        'description' => 'Cradle of the Timurid Renaissance in the Zarafshan valley, Samarkand dazzles visitors with the monumental Registan Square, the azure-domed Gur-e-Amir Mausoleum, and centuries-old Silk Road observatories.',
                        'era' => 'XV-XVII Centuries',
                        'heritage_status' => 'UNESCO World Heritage',
                        'recommended_time' => '2-3 Days Visit',
                        'highlights' => [
                            [
                                'id' => 1,
                                'title' => 'Registan Square',
                                'description' => 'The majestic public square is the crown jewel of Central Asian architecture, featuring the Ulugh Beg, Sher-Dor, and Tilya-Kori madrasahs built between the 15th and 17th centuries.',
                                'image' => '/XT_content/samarkand/photos/samarkand2.jpg',
                                'time' => 'XV-XVII C.',
                            ],
                            [
                                'id' => 2,
                                'title' => 'Gur-e-Amir Mausoleum',
                                'description' => 'Known for its azure fluted dome, Gur-e-Amir serves as the final resting place of Timur (Tamerlane), his sons, and grandsons, including the astronomer Ulugh Beg.',
                                'image' => '/XT_content/samarkand/photos/samarkand6.jpg',
                                'time' => '1404',
                            ],
                            [
                                'id' => 3,
                                'title' => 'Shah-i-Zinda Ensemble',
                                'description' => 'A sacred necropolis dating from the 11th to 15th centuries, featuring stunning blue-and-turquoise mosaic tiles. It marks the legendary burial site of Kusam ibn Abbas.',
                                'image' => '/XT_content/khiva/Photos/khiva4.jpg',
                                'time' => 'XI-XV C.',
                            ],
                        ],
                    ],
                    'ru' => [
                        'name' => 'Самарканд',
                        'description' => 'Жемчужина эпохи Тимуридов в долине Зеравшана и ключевой перекресток Великого Шелкового пути, знаменитый величественной площадью Регистан, мавзолеем Гур-Эмир и некрополем Шахи-Зинда.',
                        'era' => 'XV-XVII Века',
                        'heritage_status' => 'Наследие ЮНЕСКО',
                        'recommended_time' => '2-3 Дня',
                        'highlights' => [
                            [
                                'id' => 1,
                                'title' => 'Площадь Регистан',
                                'description' => 'Эта величественная площадь — жемчужина среднеазиатской архитектуры, объединяющая медресе Улугбека, Шердор и Тилля-Кари, построенные в XV-XVII веках.',
                                'image' => '/XT_content/samarkand/photos/samarkand2.jpg',
                                'time' => 'XV-XVII вв.',
                            ],
                            [
                                'id' => 2,
                                'title' => 'Мавзолей Гур-Эмир',
                                'description' => 'Известный своим ребристым бирюзовым куполом, Гур-Эмир является усыпальницей великого завоевателя Амира Тимура (Тамерлана), его сыновей и внуков.',
                                'image' => '/XT_content/samarkand/photos/samarkand6.jpg',
                                'time' => '1404',
                            ],
                            [
                                'id' => 3,
                                'title' => 'Ансамбль Шахи-Зинда',
                                'description' => 'Священный некрополь XI-XV веков с потрясающей сине-голубой мозаикой, где, по преданию, похоронен двоюродный брат пророка Мухаммеда — Кусам ибн Аббас.',
                                'image' => '/XT_content/khiva/Photos/khiva4.jpg',
                                'time' => 'XI-XV вв.',
                            ],
                        ],
                    ],
                    'uz' => [
                        'name' => 'Samarqand',
                        'description' => 'Zarafshon vodiysida joylashgan Temuriylar uyg‘onish davrining markazi va Buyuk Ipak yo‘lining bosh chorrahasi. Shahar Registon maydoni, Go‘ri Amir va Shohi Zinda majmualari bilan dunyoga mashhur.',
                        'era' => 'XV-XVII Asrlar',
                        'heritage_status' => 'YUNESKO Merosi',
                        'recommended_time' => '2-3 Kunlik Ziyorat',
                        'highlights' => [
                            [
                                'id' => 1,
                                'title' => 'Registon maydoni',
                                'description' => 'Ushbu mahobatli maydon Markaziy Osiyo me\'morchiligining durdonasi bo\'lib, XV-XVII asrlarda qurilgan Ulug\'bek, Sherdor va Tillakori madrasalarini o\'z ichiga oladi.',
                                'image' => '/XT_content/samarkand/photos/samarkand2.jpg',
                                'time' => 'XV-XVII A.',
                            ],
                            [
                                'id' => 2,
                                'title' => 'Go\'ri Amir maqbarasi',
                                'description' => 'Zangori qaborgali gumbazi bilan mashhur bo\'lgan ushbu maqbarada buyuk sarkarda Amir Temur, uning o\'g\'illari va nabirasi Mirzo Ulug\'bek dafn etilgan.',
                                'image' => '/XT_content/samarkand/photos/samarkand6.jpg',
                                'time' => '1404',
                            ],
                            [
                                'id' => 3,
                                'title' => 'Shohi Zinda majmuasi',
                                'description' => 'XI-XV asrlarga oid muqaddas ziyoratgoh va maqbaralar majmuasi bo\'lib, zangori va feruza rang koshinlari kishini lol qoldiradi.',
                                'image' => '/XT_content/khiva/Photos/khiva4.jpg',
                                'time' => 'XI-XV A.',
                            ],
                        ],
                    ],
                ],
            ],
            'bukhara' => [
                'coords' => [39.7747, 64.4286],
                'translations' => [
                    'en' => [
                        'name' => 'Bukhara',
                        'description' => 'Long renowned as a center of Islamic scholarship, science, and Silk Road trade, Bukhara’s historic quarter unites the towering Kalon Minaret, trading domes, and the royal Ark Citadel.',
                        'era' => 'V-XX Centuries',
                        'heritage_status' => 'UNESCO World Heritage',
                        'recommended_time' => '2-3 Days Visit',
                        'highlights' => [
                            [
                                'id' => 1,
                                'title' => 'Sitorai Mokhi-Khosa Palace',
                                'description' => 'The splendid summer palace of the last Emirs of Bukhara, blending traditional oriental architecture with European interior artistry, ornate mirrors, and royal gardens.',
                                'image' => '/XT_content/bukhara/photos/bukhara5.jpg',
                                'time' => '1912',
                            ],
                            [
                                'id' => 2,
                                'title' => 'Ark of Bukhara',
                                'description' => 'A monumental royal residence and fortress, the Ark was once home to the Emirs of Bukhara, housing palaces, temples, arsenals, and even a prison behind its high earthen walls.',
                                'image' => '/XT_content/bukhara/photos/bukhara1.jpg',
                                'time' => 'V C.',
                            ],
                            [
                                'id' => 3,
                                'title' => 'Chor Minor',
                                'description' => 'Built in 1807 by a wealthy Turkmen merchant, this unique structure features four turquoise-domed towers representing four major world religions or cardinal directions.',
                                'image' => '/XT_content/bukhara/photos/bukhara2.jpg',
                                'time' => '1807',
                            ],
                        ],
                    ],
                    'ru' => [
                        'name' => 'Бухара',
                        'description' => 'Древний центр исламской науки, богословия и караванной торговли с более чем двумя тысячами памятников, включая минарет Калян, торговые купола и неприступную крепость Арк.',
                        'era' => 'V-XX Века',
                        'heritage_status' => 'Наследие ЮНЕСКО',
                        'recommended_time' => '2-3 Дня',
                        'highlights' => [
                            [
                                'id' => 1,
                                'title' => 'Дворец Ситораи Мохи-Хоса',
                                'description' => 'Великолепный летний дворец последних эмиров Бухары, сочетающий восточные традиции с европейским стилем, зеркальными залами и прекрасным садом.',
                                'image' => '/XT_content/bukhara/photos/bukhara5.jpg',
                                'time' => '1912',
                            ],
                            [
                                'id' => 2,
                                'title' => 'Арк Бухары',
                                'description' => 'Монументальная резиденция бухарских эмиров, за высокими глинобитными стенами которой располагавались дворцы, храмы, монетный двор и государственные учреждения.',
                                'image' => '/XT_content/bukhara/photos/bukhara1.jpg',
                                'time' => 'V в.',
                            ],
                            [
                                'id' => 3,
                                'title' => 'Чор-Минор',
                                'description' => 'Построенное в 1807 году богатым туркменским купцом, это уникальное здание украшено четырьмя бирюзовыми башнями-минаретами.',
                                'image' => '/XT_content/bukhara/photos/bukhara2.jpg',
                                'time' => '1807',
                            ],
                        ],
                    ],
                    'uz' => [
                        'name' => 'Buxoro',
                        'description' => 'Ilm-fan, madaniyat va karvon savdosining qadimiy markazi. Buxoroning tarixiy qismida Minorai Kalon, qadimiy savdo toqlari hamda amirlar qarorgohi bo‘lgan Ark qal’asi yaxlit saqlanib qolgan.',
                        'era' => 'V-XX Asrlar',
                        'heritage_status' => 'YUNESKO Merosi',
                        'recommended_time' => '2-3 Kunlik Ziyorat',
                        'highlights' => [
                            [
                                'id' => 1,
                                'title' => 'Sitorai Mohi-Xosa saroyi',
                                'description' => 'Buxoroning so\'nggi amirlarining yozgi qarorgohi. Sharqona nafis me\'morchilik va yevropacha hashamat uyg\'unlashgan noyob saroy majmuasi.',
                                'image' => '/XT_content/bukhara/photos/bukhara5.jpg',
                                'time' => '1912',
                            ],
                            [
                                'id' => 2,
                                'title' => 'Buxoro Arki',
                                'description' => 'Buxoro amirlarining qarorgohi bo\'lgan ushbu ko\'hna qal\'a devorlari ortida muzeylar, saroylar va tarixiy osori-atiqalar saqlanadi.',
                                'image' => '/XT_content/bukhara/photos/bukhara1.jpg',
                                'time' => 'V A.',
                            ],
                            [
                                'id' => 3,
                                'title' => 'Chor Minor darvozasi',
                                'description' => '1807-yilda badavlat turkman savdogari tomonidan qurilgan ushbu inshootning to\'rtta minorasi to\'rtta dunyo dinining ramziy bezaklarini o\'zida aks ettiradi.',
                                'image' => '/XT_content/bukhara/photos/bukhara2.jpg',
                                'time' => '1807',
                            ],
                        ],
                    ],
                ],
            ],
            'tashkent' => [
                'coords' => [41.2995, 69.2401],
                'translations' => [
                    'en' => [
                        'name' => 'Tashkent',
                        'description' => 'Capital of Uzbekistan at the foothills of the Chimgan mountains, Tashkent blends the ancient Chorsu Bazaar and Hazrati Imam ensemble with leafy boulevards, museums, and ornate metro stations.',
                        'era' => 'Modern & Ancient',
                        'heritage_status' => 'Capital City',
                        'recommended_time' => '1-2 Days Visit',
                        'highlights' => [
                            [
                                'id' => 1,
                                'title' => 'Hazrati Imam Complex',
                                'description' => 'This grand architectural complex houses the famous Uthman Quran (Muyi Muborak Madrasah), dating back to the 7th century, written on deerskin and stained with the blood of Caliph Uthman.',
                                'image' => '/XT_content/toshkent/photos/photo_2025-12-31_23-17-37.jpg',
                                'time' => 'VII C.',
                            ],
                            [
                                'id' => 2,
                                'title' => 'Chorsu Bazaar',
                                'description' => 'Operating for centuries on the Silk Road, this market is crowned by a giant blue dome. It is the perfect place to sample traditional Uzbek street food, spices, and crafts.',
                                'image' => '/XT_content/bukhara/photos/bukhara4.jpg',
                                'time' => 'XVI C.',
                            ],
                        ],
                    ],
                    'ru' => [
                        'name' => 'Ташкент',
                        'description' => 'Современная столица Узбекистана с более чем двухтысячелетней историей, гармонично соединяющая древний комплекс Хазрет-Имам, восточный базар Чорсу, музеи и парковые проспекты.',
                        'era' => 'Современный и Древний',
                        'heritage_status' => 'Столица',
                        'recommended_time' => '1-2 Дня',
                        'highlights' => [
                            [
                                'id' => 1,
                                'title' => 'Комплекс Хазрет Имам',
                                'description' => 'В этом грандиозном архитектурном комплексе хранится знаменитый Коран Усмана (медресе Муйи Муборак), датируемый VII веком, написанный на оленьей коже.',
                                'image' => '/XT_content/toshkent/photos/photo_2025-12-31_23-17-37.jpg',
                                'time' => 'VII в.',
                            ],
                            [
                                'id' => 2,
                                'title' => 'Базар Чорсу',
                                'description' => 'Этот рынок, функционирующий на Шелковом пути на протяжении веков, увенчан гигантским синим куполом. Это идеальное место для дегустации специй и сладостей.',
                                'image' => '/XT_content/bukhara/photos/bukhara4.jpg',
                                'time' => 'XVI в.',
                            ],
                        ],
                    ],
                    'uz' => [
                        'name' => 'Toshkent',
                        'description' => 'O‘zbekistonning poytaxti va Markaziy Osiyoning yirik madaniy markazi. Qadimiy Hazrati Imom majmuasi va Chorsu bozori zamonaviy xiyobonlar hamda muzeylar bilan uyg‘unlashgan.',
                        'era' => 'Zamonaviy va Ko\'hna',
                        'heritage_status' => 'Poytaxt',
                        'recommended_time' => '1-2 Kunlik Ziyorat',
                        'highlights' => [
                            [
                                'id' => 1,
                                'title' => 'Hazrati Imom majmuasi',
                                'description' => 'Ushbu muhtasham majmuada dunyodagi eng qadimgi Qur\'oni Karim - Usmon Mus\'hafi (Muyi Muborak madrasasi) saqlanadi.',
                                'image' => '/XT_content/toshkent/photos/photo_2025-12-31_23-17-37.jpg',
                                'time' => 'VII A.',
                            ],
                            [
                                'id' => 2,
                                'title' => 'Chorsu bozori',
                                'description' => 'Asrlar davomida Ipak yo\'lida faoliyat ko\'rsatgan ushbu bozor o\'zining ko\'k gumbazi va sharqona muhiti, shirin mevalari hamda ziravorlari bilan mashhur.',
                                'image' => '/XT_content/bukhara/photos/bukhara4.jpg',
                                'time' => 'XVI A.',
                            ],
                        ],
                    ],
                ],
            ],
            'shakhrisabz' => [
                'coords' => [39.0578, 66.8342],
                'translations' => [
                    'en' => [
                        'name' => 'Shakhrisabz',
                        'description' => 'Situated south of the Zarafshan mountains in Kashkadarya, Shakhrisabz is the birthplace of Amir Temur and home to the colossal 14th-century Ak-Saray Palace ruins and Timurid mausoleums.',
                        'era' => 'XIV-XVI Centuries',
                        'heritage_status' => 'UNESCO World Heritage',
                        'recommended_time' => '1 Day Visit',
                        'highlights' => [
                            [
                                'id' => 1,
                                'title' => 'Ak-Saray Palace Ruins',
                                'description' => 'Built between 1380 and 1404 as Amir Temur’s grand summer palace, its surviving 38-meter tiled entrance pylons showcase bold Timurid scale and intricate mosaic calligraphy.',
                                'image' => '/XT_content/cities/shakhrisabz.jpg',
                                'time' => '1380',
                            ],
                            [
                                'id' => 2,
                                'title' => 'Dorut Tilovat & Kok Gumbaz Mosque',
                                'description' => 'A serene Timurid memorial ensemble erected by Ulugh Beg in the 1430s, featuring the blue dome of the Kok Gumbaz Friday Mosque and ancestral tombs.',
                                'image' => '/XT_content/cities/shakhrisabz.jpg',
                                'time' => '1435',
                            ],
                        ],
                    ],
                    'ru' => [
                        'name' => 'Шахрисабз',
                        'description' => 'Родина великого полководца Амира Тимура в Кашкадарьинском оазисе, известная грандиозными руинами дворца Ак-Сарай, мечетью Кок-Гумбаз и ансамблем Дорут-Тиловат.',
                        'era' => 'XIV-XVI Века',
                        'heritage_status' => 'Наследие ЮНЕСКО',
                        'recommended_time' => '1 День',
                        'highlights' => [
                            [
                                'id' => 1,
                                'title' => 'Дворец Ак-Сарай',
                                'description' => 'Возведенная в 1380-1404 годах загородная резиденция Амира Тимура, чьи уцелевшие 38-метровые пилоны портала поражают мозаичной отделкой.',
                                'image' => '/XT_content/cities/shakhrisabz.jpg',
                                'time' => '1380',
                            ],
                            [
                                'id' => 2,
                                'title' => 'Ансамбль Дорут-Тиловат',
                                'description' => 'Духовный и мемориальный комплекс эпохи Улугбека с соборной мечетью Кок-Гумбаз, увенчанной высоким голубым куполом.',
                                'image' => '/XT_content/cities/shakhrisabz.jpg',
                                'time' => '1435',
                            ],
                        ],
                    ],
                    'uz' => [
                        'name' => 'Shahrisabz',
                        'description' => 'Qashqadaryo vohasida joylashgan Shahrisabz — Sohibqiron Amir Temurning ona shahri bo‘lib, XIV asr oxirida qurilgan mahobatli Oqsaroy qarorgohi hamda Dorut Tilovat majmuasi bilan mashhur.',
                        'era' => 'XIV-XVI Asrlar',
                        'heritage_status' => 'YUNESKO Merosi',
                        'recommended_time' => '1 Kunlik Ziyorat',
                        'highlights' => [
                            [
                                'id' => 1,
                                'title' => 'Oqsaroy majmuasi',
                                'description' => '1380-1404-yillarda Amir Temur farmoni bilan bunyod etilgan muhtasham saroyning saqlanib qolgan peshtoqlari Temuriylar me’morchiligining qudratini namoyon etadi.',
                                'image' => '/XT_content/cities/shakhrisabz.jpg',
                                'time' => '1380',
                            ],
                            [
                                'id' => 2,
                                'title' => 'Dorut Tilovat va Ko‘k Gumbaz',
                                'description' => '1435-yilda Mirzo Ulug‘bek tomonidan barpo etilgan jome masjidi va tarixiy maqbaralardan iborat yodgorlik majmuasi.',
                                'image' => '/XT_content/cities/shakhrisabz.jpg',
                                'time' => '1435',
                            ],
                        ],
                    ],
                ],
            ],
            'termez' => [
                'coords' => [37.2242, 67.2783],
                'translations' => [
                    'en' => [
                        'name' => 'Termez',
                        'description' => 'Standing at the southern crossroads of Central Asia along the Amu Darya river, Termez unites Greco-Bactrian and Kushan Buddhist sanctuaries with the 10th-century Sultan Saodat necropolis.',
                        'era' => 'III BC - XVII AD',
                        'heritage_status' => 'Silk Road Archaeological Hub',
                        'recommended_time' => '1-2 Days Visit',
                        'highlights' => [
                            [
                                'id' => 1,
                                'title' => 'Sultan Saodat Ensemble',
                                'description' => 'Built between the 10th and 17th centuries, this brick architectural ensemble of domed mausoleums and pointed portals is one of southern Uzbekistan’s finest Islamic shrines.',
                                'image' => '/XT_content/cities/termez.jpg',
                                'time' => 'X-XVII C.',
                            ],
                            [
                                'id' => 2,
                                'title' => 'Fayaz Tepe & Kirk Kiz Fortress',
                                'description' => 'Excavated 1st–3rd century Kushan Buddhist monastery ruins alongside an enigmatic baked-brick caravanserai palace overlooking the ancient Oxus corridor.',
                                'image' => '/XT_content/cities/termez.jpg',
                                'time' => 'I-X C.',
                            ],
                        ],
                    ],
                    'ru' => [
                        'name' => 'Термез',
                        'description' => 'Южные ворота Узбекистана на берегу Амударьи, где сохранились уникальные буддийские монастыри Кушанской эпохи и знаменитый мемориальный ансамбль Султан-Саодат.',
                        'era' => 'III в. до н.э. - XVII в.',
                        'heritage_status' => 'Археологический Центр',
                        'recommended_time' => '1-2 Дня',
                        'highlights' => [
                            [
                                'id' => 1,
                                'title' => 'Комплекс Султан-Саодат',
                                'description' => 'Ансамбль купольных мавзолеев и стрельчатых порталов из жженого кирпича, возводившийся с X по XVII век на пути великих паломников.',
                                'image' => '/XT_content/cities/termez.jpg',
                                'time' => 'X-XVII вв.',
                            ],
                            [
                                'id' => 2,
                                'title' => 'Фаяз-Тепе и крепость Кырк-Кыз',
                                'description' => 'Руины буддийского храмового комплекса I-III веков и средневековая загородная резиденция из сырцового кирпича.',
                                'image' => '/XT_content/cities/termez.jpg',
                                'time' => 'I-X вв.',
                            ],
                        ],
                    ],
                    'uz' => [
                        'name' => 'Termiz',
                        'description' => 'Amudaryo bo‘yida joylashgan qadimiy Termiz Baqtriya, Kushon davri buddizm yodgorliklari hamda X-XVII asrlarga oid Sulton Saodat me’moriy majmuasi bilan tarixiy meros markazi hisoblanadi.',
                        'era' => 'Mil.avv III - XVII Asrlar',
                        'heritage_status' => 'Arxeologik Meros Shahri',
                        'recommended_time' => '1-2 Kunlik Ziyorat',
                        'highlights' => [
                            [
                                'id' => 1,
                                'title' => 'Sulton Saodat majmuasi',
                                'description' => 'X-XVII asrlarda pishiq g‘ishtdan barpo etilgan mahobatli maqbaralar va peshtoqlar ansambli O‘zbekistonning janubidagi eng muhim me’moriy yodgorlikdir.',
                                'image' => '/XT_content/cities/termez.jpg',
                                'time' => 'X-XVII A.',
                            ],
                            [
                                'id' => 2,
                                'title' => 'Fayoztepa va Qirq Qiz qal’asi',
                                'description' => 'Milodiy I-III asrlarga mansub Kushon buddizm ibodatxonasi xarobalari hamda o‘rta asrlar mudofaa inshooti.',
                                'image' => '/XT_content/cities/termez.jpg',
                                'time' => 'I-X A.',
                            ],
                        ],
                    ],
                ],
            ],
            'kokand' => [
                'coords' => [40.5286, 70.9425],
                'translations' => [
                    'en' => [
                        'name' => 'Kokand',
                        'description' => 'Former capital of the 18th–19th century Kokand Khanate in the Fergana Valley, celebrated for the vibrantly tiled Palace of Khudayar Khan, wood-carved mosques, and artisan crafts.',
                        'era' => 'XVIII-XIX Centuries',
                        'heritage_status' => 'Fergana Royal Capital',
                        'recommended_time' => '1 Day Visit',
                        'highlights' => [
                            [
                                'id' => 1,
                                'title' => 'Palace of Khudayar Khan',
                                'description' => 'Completed in 1871 on an elevated brick terrace, the Pearl of Kokand features seven courtyards, polychrome glazed facades, and carved walnut columns.',
                                'image' => '/XT_content/cities/kokand.jpg',
                                'time' => '1871',
                            ],
                            [
                                'id' => 2,
                                'title' => 'Juma Mosque & Modari Khan Mausoleum',
                                'description' => 'An architectural masterpiece supported by 98 intricately painted elm columns alongside the delicately tiled 1825 royal mausoleum.',
                                'image' => '/XT_content/cities/kokand.jpg',
                                'time' => '1816',
                            ],
                        ],
                    ],
                    'ru' => [
                        'name' => 'Коканд',
                        'description' => 'Столица Кокандского ханства XVIII-XIX веков в Ферганской долине, знаменитая полихромным дворцом Худояр-хана, резными айванами мечети Джума и традициями гончарства.',
                        'era' => 'XVIII-XIX Века',
                        'heritage_status' => 'Столица Ханства',
                        'recommended_time' => '1 День',
                        'highlights' => [
                            [
                                'id' => 1,
                                'title' => 'Дворец Худояр-хана',
                                'description' => 'Построенный в 1871 году парадный ханский дворец с яркой разноцветной изразцовой облицовкой, семью дворами и расписными потолками.',
                                'image' => '/XT_content/cities/kokand.jpg',
                                'time' => '1871',
                            ],
                            [
                                'id' => 2,
                                'title' => 'Мечеть Джума и Модари-хан',
                                'description' => 'Соборная мечеть начала XIX века с залом на 98 резных деревянных колоннах и изящный мавзолей 1825 года.',
                                'image' => '/XT_content/cities/kokand.jpg',
                                'time' => '1816',
                            ],
                        ],
                    ],
                    'uz' => [
                        'name' => 'Qo‘qon',
                        'description' => 'Farg‘ona vodiysidagi XVIII-XIX asrlar Qo‘qon xonligining poytaxti. Rang-barang koshinlar bilan bezatilgan Xudoyorxon saroyi, o‘ymakor ustunli Jome masjidi va hunarmandchilik maktabi bilan tanilgan.',
                        'era' => 'XVIII-XIX Asrlar',
                        'heritage_status' => 'Tarixiy Xonlik Poytaxti',
                        'recommended_time' => '1 Kunlik Ziyorat',
                        'highlights' => [
                            [
                                'id' => 1,
                                'title' => 'Xudoyorxon saroyi',
                                'description' => '1871-yilda qurib bitkazilgan muhtasham saroy o‘zining serjilo sirlangan g‘ishtlari, baland peshtoqlari va naqshinkor shiplari bilan ajralib turadi.',
                                'image' => '/XT_content/cities/kokand.jpg',
                                'time' => '1871',
                            ],
                            [
                                'id' => 2,
                                'title' => 'Jome masjidi va Modarixon maqbarasi',
                                'description' => '98 ta naqshinkor yog‘och ustunga tayanib turuvchi keng ayvonli jome masjidi hamda XIX asr me’morchilik durdonasi.',
                                'image' => '/XT_content/cities/kokand.jpg',
                                'time' => '1816',
                            ],
                        ],
                    ],
                ],
            ],
            'margilan' => [
                'coords' => [40.4711, 71.7247],
                'translations' => [
                    'en' => [
                        'name' => 'Margilan',
                        'description' => 'Uzbekistan’s historic silk-weaving capital in the Fergana Valley, famous for hand-loomed Khan-Atlas ikat fabrics at the Yodgorlik factory and the turquoise-domed Pir Siddiq architectural complex.',
                        'era' => 'X-XIX Centuries',
                        'heritage_status' => 'UNESCO Silk Craft Heritage',
                        'recommended_time' => '1 Day Visit',
                        'highlights' => [
                            [
                                'id' => 1,
                                'title' => 'Pir Siddiq Complex',
                                'description' => 'An 18th-century ensemble known locally as Kaptarlik, featuring a turquoise-domed mausoleum, mosque, minaret, and traditional Fergana brick masonry.',
                                'image' => '/XT_content/cities/margilan.jpg',
                                'time' => 'XVIII C.',
                            ],
                            [
                                'id' => 2,
                                'title' => 'Yodgorlik Silk Factory & Said Ahmad-Khoja Madrasa',
                                'description' => 'Artisan workshops preserving natural-dye silk ikat weaving alongside a 19th-century madrasa filled with master craft studios.',
                                'image' => '/XT_content/cities/margilan.jpg',
                                'time' => 'XIX C.',
                            ],
                        ],
                    ],
                    'ru' => [
                        'name' => 'Маргилан',
                        'description' => 'Историческая столица узбекского шелкоткачества в Ферганской долине, прославленная ручным производством иката на фабрике «Ёдгорлик» и старинным комплексом Пир-Сиддик.',
                        'era' => 'X-XIX Века',
                        'heritage_status' => 'Центр Шелкоткачества ЮНЕСКО',
                        'recommended_time' => '1 День',
                        'highlights' => [
                            [
                                'id' => 1,
                                'title' => 'Комплекс Пир-Сиддик',
                                'description' => 'Архитектурный ансамль XVIII века с бирюзовым куполом мавзолея, мечетью и уютным внутренним двориком.',
                                'image' => '/XT_content/cities/margilan.jpg',
                                'time' => 'XVIII в.',
                            ],
                            [
                                'id' => 2,
                                'title' => 'Шелковая фабрика «Ёдгорлик» и медресе Саида Ахмад-Ходжи',
                                'description' => 'Живой центр ремесел, где вручную красят и ткут традиционный шелк хан-атлас и адрас по древним технологиям.',
                                'image' => '/XT_content/cities/margilan.jpg',
                                'time' => 'XIX в.',
                            ],
                        ],
                    ],
                    'uz' => [
                        'name' => 'Marg‘ilon',
                        'description' => 'O‘zbekiston ipakchilik san’atining qadimiy beshigi. Shahar «Yodgorlik» fabrikasida qo‘lda to‘qiladigan xonatlas va adras matolari hamda XVIII asrga oid Pir Siddiq majmuasi bilan mashhur.',
                        'era' => 'X-XIX Asrlar',
                        'heritage_status' => 'YUNESKO Hunarmandchilik Merosi',
                        'recommended_time' => '1 Kunlik Ziyorat',
                        'highlights' => [
                            [
                                'id' => 1,
                                'title' => 'Pir Siddiq majmuasi',
                                'description' => 'XVIII asrda barpo etilgan, moviy gumbazli maqbara, masjid va an’anaviy Farg‘ona me’morchiligi uslubidagi majmua.',
                                'image' => '/XT_content/cities/margilan.jpg',
                                'time' => 'XVIII A.',
                            ],
                            [
                                'id' => 2,
                                'title' => 'Yodgorlik ipak fabrikasi va Said Ahmadxo‘ja madrasasi',
                                'description' => 'Tabiiy bo‘yoqlar yordamida qo‘lda xonatlas to‘qish an’analari asrab-avaylab kelinayotgan mashhur hunarmandchilik maskani.',
                                'image' => '/XT_content/cities/margilan.jpg',
                                'time' => 'XIX A.',
                            ],
                        ],
                    ],
                ],
            ],
            'nukus' => [
                'coords' => [42.4619, 59.6166],
                'translations' => [
                    'en' => [
                        'name' => 'Nukus & Ancient Fortresses',
                        'description' => 'Capital of Karakalpakstan and gateway to the ancient desert fortresses of Khorezm—Ayaz-Kala and Toprak-Kala—as well as the world-famous Savitsky Museum of Avant-Garde Art.',
                        'era' => 'IV BC - XX AD',
                        'heritage_status' => 'Desert Castles & Art Capital',
                        'recommended_time' => '1-2 Days Visit',
                        'highlights' => [
                            [
                                'id' => 1,
                                'title' => 'Ayaz-Kala & Toprak-Kala Fortresses',
                                'description' => 'Dramatic mud-brick citadels rising above the Kyzylkum Desert from the 4th century BC to 4th century AD along ancient Khorezm’s frontier.',
                                'image' => '/XT_content/cities/nukus.jpg',
                                'time' => 'IV BC - IV AD',
                            ],
                            [
                                'id' => 2,
                                'title' => 'Savitsky Museum & Mizdakhan Necropolis',
                                'description' => 'Houses one of the largest collections of Russian Avant-Garde and Karakalpak folk art near the centuries-old Mizdakhan hilltop shrine.',
                                'image' => '/XT_content/cities/nukus.jpg',
                                'time' => 'XI-XX C.',
                            ],
                        ],
                    ],
                    'ru' => [
                        'name' => 'Нукус и Древние Крепости',
                        'description' => 'Столица Каракалпакстана и отправная точка к пустынным крепостям древнего Хорезма — Аяз-Кала и Топрак-Кала, знаменитая также всемирно известным музеем искусств имени И. В. Савицкого.',
                        'era' => 'IV в. до н.э. - XX в.',
                        'heritage_status' => 'Музей Авангарда и Крепости Хорезма',
                        'recommended_time' => '1-2 Дня',
                        'highlights' => [
                            [
                                'id' => 1,
                                'title' => 'Крепости Аяз-Кала и Топрак-Кала',
                                'description' => 'Монументальные глинобитные цитадели древнего Хорезма, возвышающиеся посреди пустыни Кызылкум со времен античности.',
                                'image' => '/XT_content/cities/nukus.jpg',
                                'time' => 'IV в. до н.э.',
                            ],
                            [
                                'id' => 2,
                                'title' => 'Музей Савицкого и некрополь Миздакхан',
                                'description' => 'Уникальное собрание искусства русского авангарда и каракалпакской культуры рядом с древним священным холмом Миздакхан.',
                                'image' => '/XT_content/cities/nukus.jpg',
                                'time' => 'XI-XX вв.',
                            ],
                        ],
                    ],
                    'uz' => [
                        'name' => 'Nukus va Qadimiy Qal’alar',
                        'description' => 'Qoraqalpog‘iston poytaxti hamda Qizilqum sahrosidagi qadimiy Xorazm qal’alari — Ayozqal’a va Tuproqqal’aga, shuningdek dunyoga mashhur Savitskiy san’at muzeyiga olib boruvchi darvoza.',
                        'era' => 'Mil.avv IV - XX Asrlar',
                        'heritage_status' => 'Cho‘l Qal’alari va Muzey Markazi',
                        'recommended_time' => '1-2 Kunlik Ziyorat',
                        'highlights' => [
                            [
                                'id' => 1,
                                'title' => 'Ayozqal’a va Tuproqqal’a yodgorliklari',
                                'description' => 'Miloddan avvalgi IV asrdan milodiy IV asrgacha bo‘lgan davrda Qizilqum bag‘rida barpo etilgan mahobatli antik Xorazm qo‘rg‘onlari.',
                                'image' => '/XT_content/cities/nukus.jpg',
                                'time' => 'Mil.avv IV A.',
                            ],
                            [
                                'id' => 2,
                                'title' => 'Savitskiy muzeyi va Mizdaxkon majmuasi',
                                'description' => 'Noyob tasviriy san’at asarlari va Qoraqalpoq xalq amaliy san’ati to‘plamini saqlovchi muzey hamda ko‘hna Mizdaxkon yodgorligi.',
                                'image' => '/XT_content/cities/nukus.jpg',
                                'time' => 'XI-XX A.',
                            ],
                        ],
                    ],
                ],
            ],
        ];

        $cityMainImages = [
            'tashkent' => 'XT_content/toshkent/photos/photo_2025-12-31_23-17-37.jpg',
            'shakhrisabz' => 'XT_content/cities/shakhrisabz.jpg',
            'termez' => 'XT_content/cities/termez.jpg',
            'kokand' => 'XT_content/cities/kokand.jpg',
            'margilan' => 'XT_content/cities/margilan.jpg',
            'nukus' => 'XT_content/cities/nukus.jpg',
        ];

        foreach ($cities as $slug => $data) {
            $city = City::updateOrCreate(
                ['slug' => $slug],
                [
                    'status'    => true,
                    'latitude'  => $data['coords'][0],
                    'longitude' => $data['coords'][1],
                ]
            );

            foreach ($data['translations'] as $locale => $trans) {
                CityTranslation::updateOrCreate(
                    ['city_id' => $city->id, 'locale' => $locale],
                    [
                        'name'             => $trans['name'],
                        'description'      => $trans['description'],
                        'era'              => $trans['era'],
                        'heritage_status'  => $trans['heritage_status'],
                        'recommended_time' => $trans['recommended_time'],
                        'highlights'       => $trans['highlights'],
                    ]
                );
            }

            if (isset($cityMainImages[$slug])) {
                $path = $cityMainImages[$slug];
                Image::where('imageable_type', City::class)
                    ->where('imageable_id', $city->id)
                    ->where(function ($q) {
                        $q->where('is_main', true)
                            ->orWhere('path', 'like', '%XT_content/other/%');
                    })
                    ->where('path', '!=', $path)
                    ->delete();

                $img = Image::updateOrCreate(
                    [
                        'imageable_type' => City::class,
                        'imageable_id'   => $city->id,
                        'path'           => $path,
                    ],
                    [
                        'is_main' => true,
                        'order'   => 1,
                    ]
                );

                foreach (['en', 'ru', 'uz'] as $loc) {
                    $img->translations()->updateOrCreate(
                        ['locale' => $loc],
                        ['alt' => ($data['translations'][$loc]['name'] ?? $slug) . ' — Uzbekistan']
                    );
                }
            }
        }
    }
}
