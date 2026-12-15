import React from 'react';
import { Head, Link } from '@inertiajs/react';
import { motion } from 'framer-motion';
import { City as CityType } from '@/types';
import MainLayout from '@/layouts/main-layout';
import { useTranslations } from '@/hooks/use-translations';
import CardCarousel from '@/components/card-carousel';

interface Props {
    cities: CityType[];
    locale: 'en' | 'ru' | 'uz';
}

function CitiesIndex({ cities, locale }: Props) {
    const { t } = useTranslations();

    return (
        <MainLayout>
            <Head title={t('cities.title')} />

            {/* Hero Section */}
            <section className="relative bg-navy pt-24 sm:pt-28 pb-10 sm:pb-12 overflow-hidden border-b border-gold/10">
                <div className="relative z-10 mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 text-center">
                    <motion.h1
                        initial={{ opacity: 0, y: 12 }}
                        animate={{ opacity: 1, y: 0 }}
                        transition={{ duration: 0.45 }}
                        className="font-serif text-3xl sm:text-5xl text-white mb-2.5"
                    >
                        {t('cities.title')}
                    </motion.h1>
                    <motion.p
                        initial={{ opacity: 0, y: 12 }}
                        animate={{ opacity: 1, y: 0 }}
                        transition={{ duration: 0.45, delay: 0.1 }}
                        className="text-sm sm:text-base text-gold/85 max-w-2xl mx-auto italic font-serif"
                    >
                        {t('cities.subtitle')}
                    </motion.p>
                </div>
            </section>

            {/* Cities Grid */}
            <section className="py-8 sm:py-12 bg-gray-50">
                <div className="mx-auto max-w-7xl px-3 sm:px-6 lg:px-8">
                    <div className="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-5 lg:gap-6">
                        {cities.map((city, index) => {
                            const translation = city.translations.find(t => t.locale === locale) || city.translations[0];
                            const carouselImages = city.images
                                ? city.images.slice(0, 3)
                                : (city.main_image ? [city.main_image] : []);

                            return (
                                <motion.div
                                    key={city.id}
                                    initial={{ opacity: 0, y: 12 }}
                                    animate={{ opacity: 1, y: 0 }}
                                    transition={{ delay: Math.min(index, 7) * 0.04, duration: 0.3 }}
                                    className="min-w-0"
                                >
                                    <div className="group bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-md border border-gold/25 flex flex-col justify-between transition-all duration-300 hover:-translate-y-1 h-full">
                                        {/* Carousel Section */}
                                        <div className="relative h-28 sm:h-36 overflow-hidden bg-navy/5 flex-shrink-0">
                                            <Link href={`/${locale}/cities/${city.slug}`} className="block w-full h-full">
                                                <CardCarousel images={carouselImages} alt={translation.name} heightClass="h-28 sm:h-36" />
                                            </Link>
                                            <span className="absolute top-2 left-2 sm:top-2.5 sm:left-2.5 z-10 max-w-[calc(100%-1rem)] truncate px-2 py-0.5 sm:px-2.5 sm:py-1 text-[9px] sm:text-[10px] font-bold tracking-wider uppercase rounded bg-gold text-white">
                                                {locale === 'ru' ? 'Наследие' : locale === 'uz' ? 'Tarixiy obida' : 'Landmark'}
                                            </span>
                                        </div>

                                        {/* Content Section */}
                                        <div className="p-3 sm:p-4 flex flex-col flex-grow justify-between gap-2.5 sm:gap-3 min-w-0">
                                            <div className="min-w-0">
                                                <Link href={`/${locale}/cities/${city.slug}`}>
                                                    <h2 className="font-serif text-[0.82rem] sm:text-[0.95rem] lg:text-[1.02rem] text-navy group-hover:text-gold transition-colors duration-300 font-bold leading-snug line-clamp-1">
                                                        {translation.name}
                                                    </h2>
                                                </Link>

                                                <p className="hidden sm:line-clamp-2 text-gray-600 text-[0.68rem] leading-relaxed mt-1.5">
                                                    {translation.description || 'Experience the ancient magic and breathtaking architecture of this legendary Silk Road city.'}
                                                </p>
                                            </div>

                                            <div className="pt-2 border-t border-gold/10">
                                                <Link
                                                    href={`/${locale}/cities/${city.slug}`}
                                                    className="w-full inline-flex items-center justify-center px-2 py-1.5 sm:py-2 bg-turquoise text-white text-[0.58rem] sm:text-[0.6rem] font-bold uppercase tracking-wider rounded hover:bg-turquoise-light hover:shadow-sm transition-all duration-300 truncate"
                                                >
                                                    {t('cities.explore')}
                                                </Link>
                                            </div>
                                        </div>
                                    </div>
                                </motion.div>
                            );
                        })}
                    </div>
                </div>
            </section>
        </MainLayout>
    );
}

export default CitiesIndex;
