import React, { useRef, useState } from 'react';
import { Head, Link, usePage } from '@inertiajs/react';
import { motion, AnimatePresence } from 'framer-motion';
import MainLayout from '@/layouts/main-layout';
import { useTranslations } from '@/hooks/use-translations';
import { Dish, PageProps } from '@/types';
import { MapPin, ArrowRight, Utensils, ChevronLeft, ChevronRight } from 'lucide-react';

interface DishesIndexProps {
    dbDishes?: Dish[];
}

export default function DishesIndex({ dbDishes }: DishesIndexProps) {
    const { locale } = usePage<PageProps>().props;
    const { t } = useTranslations();
    const [activeRegion, setActiveRegion] = useState<string>('all');
    const regionScrollRef = useRef<HTMLDivElement>(null);

    const scrollRegions = (direction: 'left' | 'right') => {
        if (!regionScrollRef.current) return;
        regionScrollRef.current.scrollBy({
            left: direction === 'left' ? -180 : 180,
            behavior: 'smooth',
        });
    };

    const regions = [
        { code: 'all', label: t('dishes.regions.all') },
        { code: 'xorazm', label: t('dishes.regions.xorazm') },
        { code: 'qoraqalpogiston', label: t('dishes.regions.qoraqalpogiston') },
        { code: 'tashkent', label: t('dishes.regions.tashkent') },
        { code: 'samarkand', label: t('dishes.regions.samarkand') },
        { code: 'bukhara', label: t('dishes.regions.bukhara') },
        { code: 'fergana', label: t('dishes.regions.fergana') },
        { code: 'andijan', label: t('dishes.regions.andijan') },
        { code: 'namangan', label: t('dishes.regions.namangan') },
        { code: 'kashkadarya', label: t('dishes.regions.kashkadarya') },
        { code: 'surkhandarya', label: t('dishes.regions.surkhandarya') },
        { code: 'jizzakh', label: t('dishes.regions.jizzakh') },
        { code: 'syrdarya', label: t('dishes.regions.syrdarya') },
        { code: 'navoi', label: t('dishes.regions.navoi') },
    ];

    const dishes = (dbDishes || []).map((item) => {
        const trans = item.translations?.find((tr) => tr.locale === locale)
            || item.translations?.find((tr) => tr.locale === 'en')
            || item.translations?.[0];
        const mainImg = item.main_image?.path || item.images?.[0]?.path || '/XT_content/khiva/Photos/hero_background.jpg';
        return {
            slug: item.slug,
            originRegion: (item.origin_region || '').toLowerCase(),
            image: mainImg,
            name: trans?.name || item.slug,
            origin: trans?.origin || item.origin_region || (locale === 'ru' ? 'Узбекистан' : locale === 'uz' ? "O'zbekiston" : 'Uzbekistan'),
            type: trans?.type || item.category || (locale === 'ru' ? 'Национальное блюдо' : locale === 'uz' ? 'Milliy taom' : 'Traditional Dish'),
            shortDesc: trans?.short_description || '',
        };
    });

    const filteredDishes = activeRegion === 'all'
        ? dishes
        : dishes.filter((dish) => dish.originRegion === activeRegion || dish.slug === activeRegion);

    const containerVariants = {
        hidden: { opacity: 0 },
        show: {
            opacity: 1,
            transition: {
                staggerChildren: 0.1
            }
        }
    };

    const cardVariants = {
        hidden: { opacity: 0, y: 30 },
        show: { opacity: 1, y: 0, transition: { type: 'spring' as const, stiffness: 80 } },
        exit: { opacity: 0, scale: 0.9, transition: { duration: 0.2 } }
    };

    return (
        <MainLayout>
            <Head>
                <title>{t('dishes.title')}</title>
                <meta name="description" content={t('dishes.subtitle')} />
            </Head>

            {/* Header Banner */}
            <section className="relative overflow-hidden bg-navy py-8 sm:py-10 lg:py-11">
                <div className="absolute inset-0 z-0">
                    <div className="absolute top-0 left-0 w-96 h-96 bg-gold/5 rounded-full blur-3xl" />
                    <div className="absolute bottom-0 right-0 w-96 h-96 bg-turquoise/5 rounded-full blur-3xl" />
                    {/* Pattern Overlay */}
                    <div className="absolute inset-0 opacity-[0.02] bg-[radial-gradient(#b8860b_1px,transparent_1px)] [background-size:16px_16px]" />
                </div>

                <div className="relative z-10 mx-auto max-w-5xl px-4 sm:px-6 lg:px-8 text-center">
                    <motion.div
                        initial={{ opacity: 0, y: -10 }}
                        animate={{ opacity: 1, y: 0 }}
                        transition={{ duration: 0.4 }}
                        className="inline-flex items-center gap-2 px-3 py-1 rounded-full border border-gold/30 bg-gold/5 text-gold text-[10px] font-semibold mb-3 tracking-wider uppercase"
                    >
                        <Utensils className="h-3 w-3" />
                        {t('dishes.heritage')}
                    </motion.div>

                    <motion.h1
                        initial={{ opacity: 0, y: 12 }}
                        animate={{ opacity: 1, y: 0 }}
                        transition={{ duration: 0.45 }}
                        className="font-serif text-3xl sm:text-5xl font-bold text-ivory mb-2.5 leading-tight"
                    >
                        {t('dishes.title')}
                    </motion.h1>

                    <motion.p
                        initial={{ opacity: 0, y: 12 }}
                        animate={{ opacity: 1, y: 0 }}
                        transition={{ duration: 0.45, delay: 0.1 }}
                        className="text-sm sm:text-base text-gold-muted max-w-3xl mx-auto leading-relaxed"
                    >
                        {t('dishes.subtitle')}
                    </motion.p>
                </div>
            </section>

            {/* Main Content & Filters */}
            <section className="py-8 sm:py-12 bg-ivory">
                <div className="mx-auto max-w-7xl px-3 sm:px-6 lg:px-8">

                    {/* Geographic Filter Bar (horizontal scroll with arrows on mobile, wrapped on desktop) */}
                    <div className="mb-7 sm:mb-10 border-b border-gold/10 pb-3">
                        <div className="flex items-center gap-1.5 md:block">
                            <button
                                type="button"
                                onClick={() => scrollRegions('left')}
                                aria-label="Scroll categories left"
                                className="md:hidden shrink-0 w-8 h-8 rounded-full bg-white border border-gold/25 text-navy hover:border-gold hover:bg-gold/10 flex items-center justify-center shadow-sm transition-colors"
                            >
                                <ChevronLeft className="w-4 h-4" />
                            </button>

                            <div
                                ref={regionScrollRef}
                                className="min-w-0 flex-1 flex items-center flex-nowrap md:flex-wrap md:justify-center gap-2 overflow-x-auto md:overflow-visible [scrollbar-width:none] [&::-webkit-scrollbar]:hidden py-1"
                            >
                                {regions.map((reg) => {
                                    const isActive = activeRegion === reg.code;
                                    return (
                                        <button
                                            key={reg.code}
                                            type="button"
                                            onClick={() => setActiveRegion(reg.code)}
                                            className={`shrink-0 whitespace-nowrap px-4 py-2 rounded-full text-xs font-medium tracking-wide transition-all duration-300 ${
                                                isActive
                                                    ? 'bg-gold text-navy shadow-md md:scale-105 border border-gold'
                                                    : 'bg-white text-navy/70 border border-gold/10 hover:border-gold/30 hover:bg-gold/5'
                                            }`}
                                        >
                                            {reg.label}
                                        </button>
                                    );
                                })}
                            </div>

                            <button
                                type="button"
                                onClick={() => scrollRegions('right')}
                                aria-label="Scroll categories right"
                                className="md:hidden shrink-0 w-8 h-8 rounded-full bg-white border border-gold/25 text-navy hover:border-gold hover:bg-gold/10 flex items-center justify-center shadow-sm transition-colors"
                            >
                                <ChevronRight className="w-4 h-4" />
                            </button>
                        </div>
                    </div>

                    {/* Compact Dishes Grid (2-col Mobile, 4-col Desktop) */}
                    <motion.div
                        variants={containerVariants}
                        initial="hidden"
                        animate="show"
                        className="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-5 lg:gap-6"
                    >
                        <AnimatePresence mode="popLayout">
                            {filteredDishes.map((dish) => {
                                return (
                                    <motion.article
                                        key={dish.slug}
                                        variants={cardVariants}
                                        initial="hidden"
                                        animate="show"
                                        exit="exit"
                                        layout
                                        className="group relative flex flex-col bg-white rounded-xl overflow-hidden shadow-sm border border-gold/25 hover:shadow-md hover:border-gold/40 transition-all duration-300 hover:-translate-y-1 min-w-0"
                                    >
                                        {/* Image Container */}
                                        <Link href={`/${locale}/dishes/${dish.slug}`} className="relative h-28 sm:h-36 overflow-hidden bg-navy-light block shrink-0">
                                            <img
                                                src={dish.image}
                                                alt={dish.name}
                                                className="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                                            />
                                            {/* Decorative soft overlay */}
                                            <div className="absolute inset-0 bg-gradient-to-t from-navy/35 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300" />
                                            {/* Region Badge */}
                                            <div className="absolute top-2 left-2 sm:top-2.5 sm:left-2.5 inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-navy/85 backdrop-blur-sm text-gold border border-gold/20 text-[9px] sm:text-[10px] font-semibold max-w-[calc(100%-1rem)]">
                                                <MapPin className="h-2.5 w-2.5 shrink-0" />
                                                <span className="truncate">{dish.origin.split(',')[0]}</span>
                                            </div>
                                        </Link>

                                        {/* Info Content */}
                                        <div className="flex flex-col flex-grow justify-between p-3 sm:p-4 gap-2 sm:gap-2.5 min-w-0">
                                            <div className="min-w-0">
                                                <div className="text-[0.54rem] sm:text-[0.58rem] uppercase tracking-wider text-turquoise font-semibold mb-1 truncate">
                                                    {dish.type}
                                                </div>

                                                <Link href={`/${locale}/dishes/${dish.slug}`}>
                                                    <h3 className="font-serif text-[0.82rem] sm:text-[0.95rem] lg:text-[1.02rem] font-bold text-navy group-hover:text-gold transition-colors leading-snug line-clamp-2 min-h-[2.3rem] sm:min-h-[2.6rem]">
                                                        {dish.name}
                                                    </h3>
                                                </Link>

                                                <p className="hidden sm:line-clamp-2 text-navy/70 text-[0.68rem] leading-relaxed mt-1.5">
                                                    {dish.shortDesc}
                                                </p>
                                            </div>

                                            <div className="pt-2 border-t border-gold/10 mt-auto">
                                                    <Link
                                                        href={`/${locale}/dishes/${dish.slug}`}
                                                        className="w-full inline-flex items-center justify-center gap-1.5 px-2 py-1.5 sm:py-2 bg-turquoise text-white text-[0.56rem] sm:text-[0.6rem] font-bold uppercase tracking-wider rounded hover:bg-turquoise-light hover:shadow-sm transition-all duration-300"
                                                    >
                                                        <span className="truncate">{t('dishes.view_details')}</span>
                                                        <ArrowRight className="h-3 w-3 shrink-0 group-hover:translate-x-0.5 transition-transform" />
                                                    </Link>
                                            </div>
                                        </div>
                                    </motion.article>
                                );
                            })}
                        </AnimatePresence>
                    </motion.div>
                </div>
            </section>
        </MainLayout>
    );
}
