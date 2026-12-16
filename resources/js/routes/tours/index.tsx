import React from 'react';
import { Head, Link } from '@inertiajs/react';
import { motion } from 'framer-motion';
import { Tour } from '@/types';
import MainLayout from '@/layouts/main-layout';
import CardCarousel from '@/components/card-carousel';
import { Clock, Users } from 'lucide-react';
import { useTranslations } from '@/hooks/use-translations';

interface Props {
    tours: Tour[];
}

function Index({ tours }: Props) {
    const { t, locale } = useTranslations();
    const [activeCategory, setActiveCategory] = React.useState('all');

    const getTourCategory = (tour: Tour): 'cultural' | 'adventure' | 'premium' => {
        if (tour.category === 'adventure' || tour.category === 'premium' || tour.category === 'cultural') {
            return tour.category;
        }
        return 'cultural';
    };

    const getCategoryBadgeColorClass = (category: string) => {
        if (category === 'adventure') return 'bg-terracotta text-white';
        return 'bg-gold text-white';
    };

    const filteredTours = React.useMemo(() => {
        if (activeCategory === 'all') return tours;
        return tours.filter(tour => getTourCategory(tour) === activeCategory);
    }, [tours, activeCategory]);

    return (
        <div className="min-h-screen bg-cream">
            <Head title={t('tours.title')} />

            {/* Inner Page Hero Layout */}
            <section className="relative bg-navy py-8 sm:py-10 lg:py-11 overflow-hidden">
                <div className="absolute inset-0 z-0">
                    <div className="absolute top-0 left-0 w-96 h-96 bg-gold/5 rounded-full blur-3xl" />
                    <div className="absolute bottom-0 right-0 w-96 h-96 bg-gold/5 rounded-full blur-3xl" />
                </div>
                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
                    <span className="text-[11px] font-bold uppercase tracking-widest text-gold mb-2 block">
                        {locale === 'ru' ? 'Эксклюзивные Направления' : locale === 'uz' ? 'Eksklyuziv Yo\'nalishlar' : 'Exclusive Destinations'}
                    </span>
                    <h1 className="font-serif text-3xl sm:text-5xl text-white mb-2.5">
                        {t('tours.title')}
                    </h1>
                    <p className="text-gold/90 text-sm sm:text-base max-w-2xl mx-auto leading-relaxed italic">
                        {t('tours.subtitle')}
                    </p>
                </div>
            </section>

            <div className="islamic-border" />

            {/* Interactive Category Filter Controls */}
            <section className="py-8 sm:py-12">
                <div className="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8">

                    <div className="flex justify-center items-center gap-2 sm:gap-3 flex-wrap mb-7 sm:mb-10">
                        {[
                            { id: 'all', label: t('tours.filter_all') },
                            { id: 'cultural', label: t('tours.filter_cultural') },
                            { id: 'adventure', label: t('tours.filter_adventure') },
                            { id: 'premium', label: t('tours.filter_premium') },
                        ]
                            .filter((cat) => cat.id === 'all' || tours.some((tour) => getTourCategory(tour) === cat.id))
                            .map((cat) => {
                            const isActive = activeCategory === cat.id;
                            return (
                                <button
                                    key={cat.id}
                                    onClick={() => setActiveCategory(cat.id)}
                                    className={`min-w-[96px] sm:min-w-[130px] py-2 sm:py-2.5 px-3.5 sm:px-5 rounded-full border text-xs sm:text-sm font-semibold transition-all duration-300 ${
                                        isActive
                                            ? 'bg-turquoise border-turquoise text-white shadow-md'
                                            : 'bg-transparent border-gold text-gold hover:bg-turquoise hover:text-white hover:border-turquoise'
                                    }`}
                                >
                                    {cat.label}
                                </button>
                            );
                        })}
                    </div>

                    {/* Compact Architectural Tour Cards (2-col Mobile, centered 2-col or 4-col Desktop) */}
                    {filteredTours.length > 0 ? (
                        <div className={
                            filteredTours.length === 1
                                ? 'grid grid-cols-1 max-w-md mx-auto gap-4 sm:gap-6'
                                : filteredTours.length === 2
                                ? 'grid grid-cols-2 max-w-4xl mx-auto gap-3 sm:gap-5 lg:gap-6'
                                : 'grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-5 lg:gap-6'
                        }>
                            {filteredTours.map((tour, index) => {
                                const tr = tour.translations.find(trans => trans.locale === locale)
                                    || tour.translations.find(trans => trans.locale === 'en')
                                    || tour.translations[0];
                                const category = getTourCategory(tour);
                                const maxGroup = tour.max_group_size || (category === 'premium' ? 6 : category === 'adventure' ? 8 : 12);
                                const formattedPeriod =
                                    typeof tr.duration === 'string' && /[^\d\s]/.test(tr.duration)
                                        ? tr.duration.replace(/\s*\([^)]*\)\s*/g, ' ').replace(/\s+/g, ' ').trim()
                                        : `${tr.duration} ${locale === 'ru' ? 'Дней' : locale === 'uz' ? 'Kun' : 'Days'}`;
                                const carouselImages = tour.images
                                    ? tour.images.slice(0, 3)
                                    : (tour.main_image ? [tour.main_image] : []);

                                return (
                                    <motion.div
                                        key={tour.id}
                                        initial={{ opacity: 0, y: 12 }}
                                        animate={{ opacity: 1, y: 0 }}
                                        transition={{ delay: Math.min(index, 7) * 0.04, duration: 0.3 }}
                                        className="group bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-md border border-gold/25 flex flex-col justify-between transition-all duration-300 hover:-translate-y-1 min-w-0"
                                    >
                                        {/* Card Header Image */}
                                        <div className="relative h-36 sm:h-52 overflow-hidden bg-navy/[0.04] flex-shrink-0">
                                            <Link href={`/${locale}/tours/${tour.slug}`} className="block w-full h-full">
                                                <CardCarousel images={carouselImages} alt={tr.title} heightClass="h-36 sm:h-52" />
                                            </Link>
                                            <span className={`absolute top-2 left-2 sm:top-2.5 sm:left-2.5 z-10 px-2 py-0.5 sm:px-2.5 sm:py-1 text-[9px] sm:text-[10px] font-bold tracking-wider uppercase rounded ${getCategoryBadgeColorClass(category)}`}>
                                                {category === 'adventure'
                                                    ? (locale === 'ru' ? 'Приключение' : locale === 'uz' ? 'Sarguzasht' : 'Adventure')
                                                    : category === 'premium'
                                                    ? (locale === 'ru' ? 'Премиум' : locale === 'uz' ? 'Premium' : 'Premium')
                                                    : (locale === 'ru' ? 'Культура' : locale === 'uz' ? 'Madaniyat' : 'Cultural')
                                                }
                                            </span>
                                        </div>

                                        {/* Card Body */}
                                        <div className="p-3 sm:p-4 flex flex-col flex-grow justify-between gap-2 sm:gap-2.5 min-w-0">
                                            <div className="min-w-0">
                                                <Link href={`/${locale}/tours/${tour.slug}`}>
                                                    <h4 className="font-serif text-[0.82rem] sm:text-[0.95rem] lg:text-[1.02rem] text-navy group-hover:text-gold transition-colors duration-300 font-bold leading-snug line-clamp-2 min-h-[2.3rem] sm:min-h-[2.6rem]">
                                                        {tr.title}
                                                    </h4>
                                                </Link>

                                                <p className="hidden sm:line-clamp-2 text-gray-600 text-[0.68rem] leading-relaxed mt-1.5">
                                                    {tr.description}
                                                </p>
                                            </div>

                                            <div className="space-y-2">
                                                {/* Meta Parameter items */}
                                                <div className="flex flex-col items-start gap-1 sm:flex-row sm:items-center sm:justify-between sm:gap-2 text-[0.6rem] sm:text-[0.68rem] text-gray-500 font-semibold tabular-nums">
                                                    <div className="flex items-center gap-1 sm:gap-1.5 min-w-0">
                                                        <Clock className="w-3 h-3 sm:w-3.5 sm:h-3.5 text-gold shrink-0" />
                                                        <span className="leading-snug">
                                                            {formattedPeriod}
                                                        </span>
                                                    </div>
                                                    <div className="flex items-center gap-1 sm:gap-1.5 shrink-0">
                                                        <Users className="w-3 h-3 sm:w-3.5 sm:h-3.5 text-gold shrink-0" />
                                                        <span>
                                                            {locale === 'ru'
                                                                ? `${maxGroup} чел`
                                                                : locale === 'uz'
                                                                ? `${maxGroup} kishi`
                                                                : `Max ${maxGroup}`}
                                                        </span>
                                                    </div>
                                                </div>

                                                <div className="pt-2 border-t border-gold/10 flex justify-end">
                                                    <Link
                                                        href={`/${locale}/tours/${tour.slug}`}
                                                        className="w-full inline-flex items-center justify-center px-3 py-1.5 sm:py-2 bg-turquoise text-white text-[0.6rem] sm:text-[0.65rem] font-bold uppercase tracking-wider rounded hover:bg-turquoise-light hover:shadow-sm transition-all duration-300 whitespace-nowrap"
                                                    >
                                                        {locale === 'ru' ? 'Детали' : locale === 'uz' ? 'Batafsil' : 'Details'}
                                                    </Link>
                                                </div>
                                            </div>
                                        </div>
                                    </motion.div>
                                );
                            })}
                        </div>
                    ) : (
                        <div className="text-center py-20 bg-white rounded-xl border border-gold/15 shadow-sm">
                            <p className="text-gray-500 font-medium">
                                {locale === 'ru' 
                                    ? 'Туры не найдены по вашему запросу' 
                                    : locale === 'uz' 
                                    ? 'Sizning so\'rovingiz bo\'yicha turlar topilmadi' 
                                    : 'No tours found matching your search.'}
                            </p>
                        </div>
                    )}
                </div>
            </section>
        </div>
    );
}

Index.layout = (page: React.ReactNode) => <MainLayout children={page} />;
export default Index;
