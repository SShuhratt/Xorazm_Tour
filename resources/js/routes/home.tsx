import React from 'react';
import { Head, Link } from '@inertiajs/react';
import { motion } from 'framer-motion';
import { Tour, City, Festival, Hotel } from '@/types';
import MainLayout from '@/layouts/main-layout';
import HeroCarousel from '@/components/hero-carousel';
import { Clock, ArrowRight } from 'lucide-react';
import { useTranslations } from '@/hooks/use-translations';
import IntroPreloader from '@/components/intro-preloader';

interface Props {
    featuredTours: Tour[];
    cities: City[];
    festivals: Festival[];
    hotels: Hotel[];
    locale: 'en' | 'ru' | 'uz';
}

function Home({ featuredTours, cities, festivals, hotels, locale }: Props) {
    const { t } = useTranslations();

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

    return (
        <div
            className="bg-ivory"
            style={{
                backgroundImage: 'url(/XT_content/khiva/Photos/hero_background.jpg)',
                backgroundAttachment: 'fixed',
                backgroundPosition: 'center',
                backgroundSize: 'cover',
            }}
        >
            <div className="bg-ivory/95 backdrop-blur-sm">
                <IntroPreloader />
                <Head title="Discover Ancient Uzbekistan" />

                {/* Hero section */}
                <HeroCarousel
                    cities={cities}
                    festivals={festivals}
                    hotels={hotels}
                    featuredTours={featuredTours}
                    locale={locale}
                />

                {/* CITIES SECTION - CARD STYLE */}
                <section className="py-14 sm:py-20 bg-ivory">
                    <div className="mx-auto max-w-7xl px-3 sm:px-6 lg:px-8">
                        <div className="mb-8 sm:mb-12">
                            <h2 className="font-serif text-2xl sm:text-4xl text-navy font-bold mb-2">
                                {t('home.destinations')}
                            </h2>
                            <p className="text-gray-600 text-sm sm:text-base">{t('home.destinations_sub')}</p>
                        </div>

                        <div className="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-5 lg:gap-6">
                            {cities.map((city, idx) => {
                                const cityT = city.translations.find(trans => trans.locale === locale) || city.translations[0];
                                return (
                                    <motion.div
                                        key={city.id}
                                        initial={{ opacity: 0, y: 12 }}
                                        whileInView={{ opacity: 1, y: 0 }}
                                        transition={{ delay: Math.min(idx, 7) * 0.04, duration: 0.3 }}
                                        viewport={{ once: true, amount: 0.05 }}
                                        className="min-w-0"
                                    >
                                        <Link href={`/${locale}/cities/${city.slug}`} className="block h-full">
                                            <div className="group bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-md border border-gold/25 flex flex-col justify-between transition-all duration-300 hover:-translate-y-1 h-full">
                                                <div className="relative h-28 sm:h-36 overflow-hidden bg-navy/5 flex-shrink-0">
                                                    <img
                                                        src={city.main_image?.path}
                                                        alt={cityT.name}
                                                        className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                                    />
                                                    <span className="absolute top-2 left-2 sm:top-2.5 sm:left-2.5 z-10 px-2 py-0.5 sm:px-2.5 sm:py-1 text-[9px] sm:text-[10px] font-bold tracking-wider uppercase rounded bg-gold text-white">
                                                        {locale === 'ru' ? 'Достопримечательность' : locale === 'uz' ? 'Tarixiy obida' : 'Landmark'}
                                                    </span>
                                                </div>
                                                <div className="p-3 sm:p-4 flex flex-col flex-grow justify-between gap-2.5 min-w-0">
                                                    <div className="min-w-0">
                                                        <h3 className="font-serif text-[0.82rem] sm:text-[0.95rem] lg:text-[1.02rem] text-navy group-hover:text-gold transition-colors duration-300 font-bold leading-snug line-clamp-1">
                                                            {cityT.name}
                                                        </h3>
                                                        <p className="hidden sm:line-clamp-2 text-gray-600 text-[0.68rem] leading-relaxed mt-1.5">
                                                            {cityT.description || t('carousel.city_desc')}
                                                        </p>
                                                    </div>
                                                    <div className="pt-2 border-t border-gold/10">
                                                        <div className="w-full inline-flex items-center justify-center py-1.5 sm:py-2 bg-turquoise text-white text-[0.58rem] sm:text-[0.6rem] font-bold uppercase tracking-wider rounded hover:bg-turquoise-light transition-all duration-300">
                                                            {t('home.explore_city')}
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </Link>
                                    </motion.div>
                                );
                            })}
                        </div>
                    </div>
                </section>

                {/* FEATURED TOURS SECTION - CARD STYLE */}
                <section className="py-14 sm:py-20 bg-navy">
                    <div className="mx-auto max-w-7xl px-3 sm:px-6 lg:px-8">
                        <div className="mb-8 sm:mb-12 text-center">
                            <h2 className="font-serif text-2xl sm:text-4xl text-gold font-bold mb-2">
                                {t('home.curated')}
                            </h2>
                            <p className="text-ivory/70 text-sm sm:text-base">{t('tours.subtitle')}</p>
                        </div>

                        <div className="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-5 lg:gap-6">
                            {featuredTours.map((tour, idx) => {
                                const tourT = tour.translations.find(trans => trans.locale === locale) || tour.translations[0];
                                return (
                                    <motion.div
                                        key={tour.id}
                                        initial={{ opacity: 0, y: 12 }}
                                        whileInView={{ opacity: 1, y: 0 }}
                                        transition={{ delay: Math.min(idx, 3) * 0.05, duration: 0.3 }}
                                        viewport={{ once: true, amount: 0.05 }}
                                        className="min-w-0"
                                    >
                                        <Link href={`/${locale}/tours/${tour.slug}`} className="block h-full">
                                            <div className="group bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-md border border-gold/25 flex flex-col justify-between transition-all duration-300 hover:-translate-y-1 h-full">
                                                <div className="relative h-28 sm:h-36 overflow-hidden bg-navy/5 flex-shrink-0">
                                                    <img
                                                        src={tour.main_image?.path}
                                                        alt={tourT.title}
                                                        className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                                    />
                                                    <span className={`absolute top-2 left-2 sm:top-2.5 sm:left-2.5 z-10 px-2 py-0.5 sm:px-2.5 sm:py-1 text-[9px] sm:text-[10px] font-bold tracking-wider uppercase rounded ${getCategoryBadgeColorClass(getTourCategory(tour))}`}>
                                                        {getTourCategory(tour) === 'adventure'
                                                            ? (locale === 'ru' ? 'Приключение' : locale === 'uz' ? 'Sarguzasht' : 'Adventure')
                                                            : getTourCategory(tour) === 'premium'
                                                            ? (locale === 'ru' ? 'Премиум' : locale === 'uz' ? 'Premium' : 'Premium')
                                                            : (locale === 'ru' ? 'Культура' : locale === 'uz' ? 'Madaniyat' : 'Cultural')
                                                        }
                                                    </span>
                                                </div>
                                                <div className="p-3 sm:p-4 flex flex-col flex-grow justify-between gap-2 sm:gap-2.5 min-w-0">
                                                    <div className="min-w-0">
                                                        <h3 className="font-serif text-[0.82rem] sm:text-[0.95rem] lg:text-[1.02rem] text-navy group-hover:text-gold transition-colors duration-300 font-bold leading-snug line-clamp-2 min-h-[2.3rem] sm:min-h-[2.6rem]">
                                                            {tourT.title}
                                                        </h3>
                                                        <p className="hidden sm:line-clamp-2 text-gray-600 text-[0.68rem] leading-relaxed mt-1.5">
                                                            {tourT.description || t('carousel.tour_desc', { duration: tourT.duration })}
                                                        </p>
                                                    </div>
                                                    <div className="space-y-2">
                                                        <div className="flex items-center gap-1.5 text-[0.62rem] sm:text-[0.64rem] text-gray-500 font-semibold tabular-nums">
                                                            <Clock className="w-3.5 h-3.5 text-gold shrink-0" />
                                                            <span>
                                                                {typeof tourT.duration === 'string' && /[a-zA-Zа-яА-Я]/.test(tourT.duration)
                                                                    ? tourT.duration
                                                                    : `${tourT.duration} ${t('home.days')}`}
                                                            </span>
                                                        </div>
                                                        <div className="pt-2 border-t border-gold/10 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                                                            <div className="text-turquoise text-[0.62rem] sm:text-[0.64rem] font-semibold tabular-nums whitespace-nowrap">
                                                                {locale === 'ru' ? 'От' : locale === 'uz' ? 'Dan' : 'From'}{' '}
                                                                <span className="font-serif text-[0.9rem] sm:text-[0.95rem] font-bold">
                                                                    ${tour.cost}
                                                                </span>
                                                                <span className="text-gray-500 text-[0.58rem] sm:text-[0.6rem] font-normal">
                                                                    {' '}/{locale === 'ru' ? 'чел' : locale === 'uz' ? 'kishi' : 'p'}
                                                                </span>
                                                            </div>
                                                            <div className="w-full sm:w-auto inline-flex items-center justify-center px-3 py-1.5 bg-turquoise text-white text-[0.58rem] sm:text-[0.6rem] font-bold uppercase tracking-wider rounded hover:bg-turquoise-light transition-all duration-300 whitespace-nowrap">
                                                                {locale === 'ru' ? 'Детали' : locale === 'uz' ? 'Batafsil' : 'Details'}
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </Link>
                                    </motion.div>
                                );
                            })}
                        </div>
                    </div>
                </section>

                {/* FESTIVALS SECTION */}
                <section className="py-20 sm:py-32 bg-ivory">
                    <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                        <motion.div
                            initial={{ opacity: 0, y: 20 }}
                            whileInView={{ opacity: 1, y: 0 }}
                            transition={{ duration: 0.8 }}
                            viewport={{ once: true }}
                        >
                            <h2 className="font-serif text-3xl sm:text-4xl text-navy font-bold mb-8">
                                {t('home.upcoming_festivals')}
                            </h2>
                            <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                                {festivals.map((fest, idx) => {
                                    const festT = fest.translations.find(trans => trans.locale === locale) || fest.translations[0];
                                    return (
                                        <motion.div
                                            key={fest.id}
                                            initial={{ opacity: 0, y: 10 }}
                                            whileInView={{ opacity: 1, y: 0 }}
                                            transition={{ delay: idx * 0.1 }}
                                            viewport={{ once: true }}
                                        >
                                            <Link href={`/${locale}/festivals/${fest.slug}`}>
                                                <div className="group p-4 bg-white rounded-lg border border-gold/20 hover:border-gold hover:shadow-lg transition-all duration-300 flex gap-4 h-full">
                                                    <div className="w-20 h-20 flex-shrink-0 rounded-lg overflow-hidden bg-navy/10">
                                                        <img
                                                            src={fest.main_image?.path}
                                                            alt={festT.title}
                                                            className="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300"
                                                        />
                                                    </div>
                                                    <div className="flex-1 flex flex-col justify-center">
                                                        <h4 className="font-serif text-xl text-navy group-hover:text-gold transition-colors duration-300 font-bold">
                                                            {festT.title}
                                                        </h4>
                                                        <p className="text-gray-700 text-base line-clamp-1 font-medium">{festT.description}</p>
                                                    </div>
                                                    <ArrowRight className="h-5 w-5 text-gold flex-shrink-0 mt-1 group-hover:translate-x-1 transition-transform" />
                                                </div>
                                            </Link>
                                        </motion.div>
                                    );
                                })}
                            </div>
                        </motion.div>
                    </div>
                </section>
            </div>
        </div>
    );
}

Home.layout = (page: React.ReactNode) => <MainLayout children={page} />;
export default Home;
