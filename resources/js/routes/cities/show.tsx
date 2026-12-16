import React, { useState, useMemo } from 'react';
import { Head, Link } from '@inertiajs/react';
import { motion, AnimatePresence } from 'framer-motion';
import { City as CityType } from '@/types';
import MainLayout from '@/layouts/main-layout';
import { useTranslations } from '@/hooks/use-translations';
import { KhivaHeritageIcon } from '@/components/khiva-heritage-icon';

interface Props {
    city: CityType;
}

const labels = {
    era: {
        en: "Historical Foundation",
        ru: "Эпоха основания",
        uz: "Tarixiy poydevor"
    },
    status: {
        en: "Heritage Status",
        ru: "Статус наследия",
        uz: "Muhofaza maqomi"
    },
    time: {
        en: "Recommended Time",
        ru: "Рекомендуемое время",
        uz: "Tavsiya etilgan vaqt"
    },
    explore: {
        en: "Explore Tours",
        ru: "Исследовать туры",
        uz: "Turlarni ko'rish"
    },
    destinationsTitle: {
        en: "Key Historical Sights",
        ru: "Ключевые достопримечательности",
        uz: "Asosiy tarixiy obidalar"
    }
};

function Show({ city }: Props) {
    const { t, locale } = useTranslations();
    const translation = city.translations.find(trans => trans.locale === locale)
        || city.translations.find(trans => trans.locale === 'en')
        || city.translations[0];

    const cityDestinations = useMemo(() => {
        const items = Array.isArray(translation?.highlights) ? translation.highlights : [];
        return items.map((item, idx) => ({
            ...item,
            id: item.id ?? idx + 1,
        }));
    }, [translation]);

    const [selectedDestId, setSelectedDestId] = useState<number | null>(null);
    const activeSelectedId = selectedDestId ?? cityDestinations[0]?.id ?? null;

    const activeDest = useMemo(() => {
        if (!activeSelectedId || cityDestinations.length === 0) return null;
        return cityDestinations.find(d => d.id === activeSelectedId) || cityDestinations[0];
    }, [activeSelectedId, cityDestinations]);

    return (
        <div className="bg-cream min-h-screen">
            <Head title={translation?.name || city.slug} />

            {/* Header / Hero */}
            <section className="page-hero relative min-h-[32vh] sm:min-h-[42vh] flex items-end overflow-hidden bg-navy">
                <div className="page-hero-bg absolute inset-0 z-0">
                    <img 
                        src={city.main_image?.path || city.images?.[0]?.path || "/XT_content/khiva/Photos/hero_background.jpg"} 
                        className="w-full h-full object-cover opacity-40" 
                        alt={translation?.name || city.slug} 
                    />
                    <div className="page-hero-gradient absolute inset-0 bg-gradient-to-t from-navy to-navy/40 z-1" />
                </div>
                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-6 sm:pb-10 pt-8 sm:pt-12 w-full relative z-10">
                    <span className="text-gold-light text-[0.65rem] sm:text-xs font-bold uppercase tracking-widest mb-2 block">
                        {t('cities.historical_center')}
                    </span>
                    <h1 className="font-serif text-white mb-2 sm:mb-4 text-2xl sm:text-4xl md:text-5xl drop-shadow-md leading-tight">
                        {translation?.name || city.slug}
                    </h1>
                    {translation?.description && (
                        <p className="text-gray-200/95 text-xs sm:text-base md:text-lg max-w-3xl leading-relaxed font-sans line-clamp-3 sm:line-clamp-none">
                            {translation.description}
                        </p>
                    )}
                </div>
            </section>

            <div className="islamic-border" />

            <div className="max-w-7xl mx-auto py-6 sm:py-10 px-3.5 sm:px-6 lg:px-8">
                
                {/* Summary Dashboard Card */}
                <div className="summary-dashboard animate__animated animate__fadeIn">
                    <div className="summary-dashboard-item">
                        <span className="text-[0.58rem] sm:text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-0.5 sm:mb-1">
                            {t('cities.location')}
                        </span>
                        <code className="text-navy font-mono font-bold text-xs sm:text-sm mt-0.5 sm:mt-1 bg-navy/5 px-2 py-0.5 sm:py-1 rounded w-fit">
                            {city.latitude && city.longitude ? `${city.latitude}, ${city.longitude}` : (locale === 'ru' ? 'Узбекистан' : locale === 'uz' ? "O'zbekiston" : 'Uzbekistan')}
                        </code>
                    </div>
                    <div className="summary-dashboard-item">
                        <span className="text-[0.58rem] sm:text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-0.5 sm:mb-1">
                            {labels.era[locale]}
                        </span>
                        <span className="text-navy font-bold text-xs sm:text-base mt-0.5 sm:mt-1">
                            {translation?.era || (locale === 'ru' ? 'Эпоха Шёлкового пути' : locale === 'uz' ? 'Ipak yo‘li davri' : 'Silk Road Era')}
                        </span>
                    </div>
                    <div className="summary-dashboard-item">
                        <span className="text-[0.58rem] sm:text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-0.5 sm:mb-1">
                            {labels.status[locale]}
                        </span>
                        <span className="text-navy font-bold text-xs sm:text-base mt-0.5 sm:mt-1">
                            {translation?.heritage_status || (locale === 'ru' ? 'Город-наследие' : locale === 'uz' ? 'Tarixiy shahar' : 'Heritage City')}
                        </span>
                    </div>
                    <div className="summary-dashboard-item border-none pb-0">
                        <div>
                            <span className="text-[0.58rem] sm:text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-0.5 block">
                                {labels.time[locale]}
                            </span>
                            <span className="font-serif text-sm sm:text-lg font-bold text-navy">
                                {translation?.recommended_time || (locale === 'ru' ? '1–3 дня' : locale === 'uz' ? '1–3 kun' : '1-3 Days')}
                            </span>
                        </div>
                        {city.tours && city.tours.length > 0 && (
                            <a 
                                href="#adventures-section"
                                className="summary-dashboard-btn mt-2 sm:mt-3 block text-center"
                            >
                                {labels.explore[locale]}
                            </a>
                        )}
                    </div>
                </div>

                {/* Main Description */}
                {translation?.description && (
                    <div className="text-gray-600 max-w-none mb-8 sm:mb-14">
                        <p className="italic text-[0.78rem] sm:text-base lg:text-lg border-l-3 sm:border-l-4 border-gold pl-3.5 pr-3 py-2.5 sm:pl-6 sm:py-4 bg-gold/5 shadow-sm rounded-r-lg text-navy leading-relaxed font-serif">
                            {translation.description}
                        </p>
                    </div>
                )}

                {/* Destinations Section */}
                {cityDestinations.length > 0 && (
                    <div className="mb-12 sm:mb-24">
                        <h3 className="font-serif text-2xl sm:text-4xl text-navy mb-6 sm:mb-10 border-b-2 border-gold/20 pb-2.5 sm:pb-4 inline-block">
                            {labels.destinationsTitle[locale]}
                        </h3>
                        
                        <div className="itinerary-layout-wrapper">
                            {/* Left Column: Scrollable list of day parts (destinations) */}
                            <div className="itinerary-scroll-container">
                                <div className="timeline-container">
                                    {cityDestinations.map((dest, index) => {
                                        const isSelected = dest.id === (selectedDestId ?? cityDestinations[0]?.id);
                                        return (
                                            <div key={dest.id} className="timeline-section relative">
                                                <div className="timeline-day-circle bg-gold text-navy font-bold text-xs sm:text-sm">
                                                    {index + 1}
                                                </div>

                                                <div className="w-full">
                                                    <div
                                                        onClick={() => setSelectedDestId(dest.id)}
                                                        className={`w-full text-left p-3 sm:p-5 rounded-xl border transition-all duration-300 cursor-pointer flex flex-col gap-1.5 sm:gap-2 relative z-10 ${
                                                            isSelected
                                                                ? 'bg-navy border-gold text-white shadow-md'
                                                                : 'bg-white border-gold/15 text-navy hover:border-gold/50 hover:bg-gold/5'
                                                        }`}
                                                    >
                                                        <div className="flex items-center gap-2.5 sm:gap-3 w-full">
                                                            <div className={`w-7 h-7 sm:w-8 sm:h-8 rounded-full flex items-center justify-center flex-shrink-0 ${
                                                                isSelected ? 'bg-gold/25 text-gold' : 'bg-navy/5 text-navy'
                                                            }`}>
                                                                <KhivaHeritageIcon className="w-4 h-4 sm:w-[18px] sm:h-[18px]" />
                                                            </div>
                                                            <div className="flex-1 min-w-0">
                                                                {dest.time && (
                                                                    <span className={`font-mono text-[10px] font-bold block ${
                                                                        isSelected ? 'text-gold' : 'text-gold-muted'
                                                                    }`}>
                                                                        {dest.time}
                                                                    </span>
                                                                )}
                                                                <h5 className={`font-serif text-sm sm:text-lg font-bold leading-tight ${
                                                                    isSelected ? 'text-white' : 'text-navy'
                                                                }`}>
                                                                    {dest.title}
                                                                </h5>
                                                            </div>
                                                        </div>
                                                        
                                                        {/* Expanding description wrapper */}
                                                        <AnimatePresence initial={false}>
                                                            {isSelected && (
                                                                <motion.div
                                                                    initial={{ opacity: 0, height: 0 }}
                                                                    animate={{ opacity: 1, height: 'auto' }}
                                                                    exit={{ opacity: 0, height: 0 }}
                                                                    transition={{ duration: 0.25 }}
                                                                    className="pl-0 sm:pl-11 pr-0 sm:pr-2 pb-1 overflow-hidden"
                                                                >
                                                                    {dest.image && (
                                                                        <div className="lg:hidden mt-2 mb-2.5 h-52 sm:h-64 rounded-lg overflow-hidden border border-gold/30 bg-navy flex items-center justify-center shadow-sm">
                                                                            <img
                                                                                src={dest.image}
                                                                                alt={dest.title}
                                                                                loading="lazy"
                                                                                decoding="async"
                                                                                className="w-full h-full object-contain"
                                                                            />
                                                                        </div>
                                                                    )}
                                                                    <p className="text-ivory/85 text-[0.72rem] sm:text-sm leading-relaxed border-t border-gold/10 pt-2 mt-1">
                                                                        {dest.description}
                                                                    </p>
                                                                </motion.div>
                                                            )}
                                                        </AnimatePresence>
                                                    </div>
                                                </div>
                                            </div>
                                        );
                                    })}
                                </div>
                            </div>

                            {/* Right Column: One constant sticky image frame (desktop only; mobile shows inline inside active step) */}
                            <div className="itinerary-image-container hidden lg:block">
                                <div className="itinerary-sticky-image-frame">
                                    <AnimatePresence mode="wait">
                                        {activeDest?.image ? (
                                            <motion.img
                                                key={activeDest.id}
                                                initial={{ opacity: 0 }}
                                                animate={{ opacity: 1 }}
                                                exit={{ opacity: 0 }}
                                                transition={{ duration: 0.3 }}
                                                src={activeDest.image}
                                                alt={activeDest.title}
                                                className="w-full h-full object-contain"
                                            />
                                        ) : (
                                            <div className="w-full h-full flex items-center justify-center bg-navy/10 text-gold text-sm font-semibold">
                                                Xorazm Tour
                                            </div>
                                        )}
                                    </AnimatePresence>
                                </div>
                            </div>
                        </div>
                    </div>
                )}

                {/* Tours in this City Section */}
                {city.tours && city.tours.length > 0 && (
                    <section id="adventures-section" className="mt-10 pt-8 sm:mt-20 sm:pt-12 border-t border-gold/20 scroll-mt-24">
                        <h3 className="font-serif text-xl sm:text-3xl text-navy mb-5 sm:mb-8">
                            {t('cities.adventures_in', { name: translation.name })}
                        </h3>
                        <div className={
                            city.tours.length === 1
                                ? 'grid grid-cols-1 max-w-md mx-auto gap-4 sm:gap-5'
                                : city.tours.length === 2
                                ? 'grid grid-cols-2 max-w-4xl mx-auto gap-3 sm:gap-5'
                                : 'grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-5'
                        }>
                            {city.tours.map((tour) => {
                                const tourT = tour.translations?.find(t => t.locale === locale)
                                    || tour.translations?.[0];

                                return (
                                    <Link
                                        key={tour.id}
                                        href={`/${locale}/tours/${tour.slug}`}
                                        className="group flex flex-col justify-between bg-white rounded-xl border border-gold/20 shadow-sm hover:border-gold/40 hover:shadow-md transition-all duration-300 overflow-hidden min-w-0"
                                    >
                                        <div className="h-32 sm:h-44 overflow-hidden relative shrink-0 bg-navy/[0.04]">
                                            {tour.main_image?.path ? (
                                                <img 
                                                    src={tour.main_image.path} 
                                                    alt={tourT?.title} 
                                                    className="w-full h-full object-contain" 
                                                />
                                            ) : (
                                                <div className="w-full h-full bg-navy/10 flex items-center justify-center text-gold font-serif text-xs">
                                                    Xorazm Tour
                                                </div>
                                            )}
                                        </div>
                                        <div className="p-3 sm:p-4 flex flex-col flex-grow justify-between gap-2 min-w-0">
                                            <div className="min-w-0">
                                                <h4 className="font-serif text-[0.82rem] sm:text-[0.95rem] lg:text-[1.02rem] text-navy font-bold leading-snug line-clamp-2 min-h-[2.3rem] sm:min-h-[2.6rem] group-hover:text-gold transition-colors duration-300">
                                                    {tourT?.title || tour.slug}
                                                </h4>
                                                <p className="hidden sm:line-clamp-2 text-[0.68rem] text-gray-500 mt-1.5 leading-relaxed">
                                                    {tourT?.description}
                                                </p>
                                            </div>
                                            <div className="flex justify-between items-center pt-2 border-t border-gold/10 mt-auto">
                                                <span className="text-[0.58rem] sm:text-[0.6rem] uppercase tracking-wider font-bold text-turquoise">
                                                    {locale === 'ru' ? 'Подробнее' : locale === 'uz' ? "Batafsil" : "View Tour"}
                                                </span>
                                                <span className="text-turquoise text-xs group-hover:translate-x-1 transition-transform">→</span>
                                            </div>
                                        </div>
                                    </Link>
                                );
                            })}
                        </div>
                    </section>
                )}

            </div>

            {/* Map Section */}
            {city.latitude && city.longitude && (
                <section className="relative h-48 sm:h-80 bg-gray-200 overflow-hidden border-t-4 border-b-4 border-gold mt-8 sm:mt-16">
                    <iframe
                        title={`${translation.name} Location Map`}
                        src={`https://maps.google.com/maps?q=${city.latitude},${city.longitude}&z=13&output=embed`}
                        width="100%"
                        height="100%"
                        style={{ border: 0 }}
                        allowFullScreen={true}
                        loading="lazy"
                        referrerPolicy="no-referrer-when-downgrade"
                    />
                </section>
            )}
        </div>
    );
}

Show.layout = (page: React.ReactNode) => <MainLayout children={page} />;
export default Show;

