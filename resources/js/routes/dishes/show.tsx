import React, { useState } from 'react';
import { Head, Link, usePage } from '@inertiajs/react';
import { motion } from 'framer-motion';
import MainLayout from '@/layouts/main-layout';
import BookingModal from '@/components/booking-modal';
import { useTranslations } from '@/hooks/use-translations';
import { Dish, PageProps } from '@/types';
import { ArrowLeft, MapPin, ChefHat, Bookmark, Utensils } from 'lucide-react';

interface Props {
    slug: string;
    dbDish?: Dish | null;
}

export default function DishesShow({ slug, dbDish }: Props) {
    const { locale } = usePage<PageProps>().props;
    const { t } = useTranslations();
    const [isInquiryOpen, setIsInquiryOpen] = useState(false);

    if (!dbDish) {
        return (
            <MainLayout>
                <div className="py-24 text-center">
                    <h2 className="text-2xl font-serif font-bold text-navy mb-4">Dish not found</h2>
                    <Link href={`/${locale}/dishes`} className="text-gold hover:underline">
                        {t('common.back')}
                    </Link>
                </div>
            </MainLayout>
        );
    }

    const details = dbDish.translations?.find((tr) => tr.locale === locale)
        || dbDish.translations?.find((tr) => tr.locale === 'en')
        || dbDish.translations?.[0];

    const name = details?.name || slug;
    const origin = details?.origin || dbDish.origin_region || (locale === 'ru' ? 'Узбекистан' : locale === 'uz' ? "O'zbekiston" : 'Uzbekistan');
    const type = details?.type || dbDish.category || (locale === 'ru' ? 'Национальное блюдо' : locale === 'uz' ? 'Milliy taom' : 'Traditional Dish');
    const shortDesc = details?.short_description || '';
    const desc = details?.description || '';
    const history = details?.history || '';
    const ingredients = Array.isArray(details?.ingredients) ? details.ingredients : [];
    const mainImage = dbDish.main_image?.path || dbDish.images?.[0]?.path || '/XT_content/khiva/Photos/hero_background.jpg';

    return (
        <MainLayout>
            <Head>
                <title>{`${name} - ${t('dishes.title')}`}</title>
                <meta name="description" content={shortDesc || desc} />
            </Head>

            {/* Back & Breadcrumb navigation */}
            <div className="bg-ivory pt-6 pb-2">
                <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <Link
                        href={`/${locale}/dishes`}
                        className="inline-flex items-center gap-2 text-xs font-semibold text-gold hover:text-navy uppercase tracking-wider transition-colors duration-300"
                    >
                        <ArrowLeft className="h-4 w-4" />
                        {t('common.back')}
                    </Link>
                </div>
            </div>

            {/* Dish Hero Section */}
            <section className="relative h-[34vh] min-h-[240px] sm:h-[46vh] sm:min-h-[320px] overflow-hidden bg-navy">
                <div className="absolute inset-0 z-0">
                    <img
                        src={mainImage}
                        alt={name}
                        className="w-full h-full object-cover opacity-60"
                    />
                    <div className="absolute inset-0 bg-gradient-to-t from-navy via-navy/50 to-transparent" />
                </div>

                <div className="absolute bottom-0 left-0 right-0 z-10 py-6 sm:py-10">
                    <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                        <motion.div
                            initial={{ opacity: 0, y: 12 }}
                            animate={{ opacity: 1, y: 0 }}
                            transition={{ duration: 0.45 }}
                            className="inline-flex items-center gap-1.5 px-2.5 py-0.5 sm:px-3 sm:py-1 rounded-full bg-gold/20 backdrop-blur-sm text-gold border border-gold/30 text-[0.62rem] sm:text-xs font-medium mb-2 sm:mb-3"
                        >
                            <MapPin className="h-3 w-3 shrink-0" />
                            {origin}
                        </motion.div>

                        <motion.h1
                            initial={{ opacity: 0, y: 12 }}
                            animate={{ opacity: 1, y: 0 }}
                            transition={{ duration: 0.5, delay: 0.05 }}
                            className="font-serif text-2xl sm:text-4xl lg:text-5xl font-bold text-ivory mb-1 sm:mb-2 leading-tight"
                        >
                            {name}
                        </motion.h1>

                        <motion.div
                            initial={{ opacity: 0 }}
                            animate={{ opacity: 1 }}
                            transition={{ duration: 0.5, delay: 0.15 }}
                            className="text-gold-light text-[0.68rem] sm:text-sm lg:text-base font-medium tracking-wide uppercase"
                        >
                            {type}
                        </motion.div>
                    </div>
                </div>
            </section>

            {/* Dish Details Content */}
            <section className="py-7 sm:py-12 bg-ivory">
                <div className="mx-auto max-w-7xl px-3.5 sm:px-6 lg:px-8">
                    <div className="grid grid-cols-1 lg:grid-cols-3 gap-6 lg:gap-10">

                        {/* Main Info Column */}
                        <div className="lg:col-span-2 space-y-6 sm:space-y-10">
                            {/* Short Description Card */}
                            {shortDesc && (
                                <motion.div
                                    initial={{ opacity: 0, y: 12 }}
                                    animate={{ opacity: 1, y: 0 }}
                                    className="p-4 sm:p-6 rounded-xl bg-white border border-gold/15 shadow-sm"
                                >
                                    <p className="text-[0.78rem] sm:text-base text-navy/85 italic leading-relaxed font-serif">
                                        &ldquo;{shortDesc}&rdquo;
                                    </p>
                                </motion.div>
                            )}

                            {/* History & Culinary Excellence */}
                            <motion.div
                                initial={{ opacity: 0, y: 12 }}
                                animate={{ opacity: 1, y: 0 }}
                                className="space-y-3.5 sm:space-y-5"
                            >
                                <h2 className="font-serif text-xl sm:text-3xl font-bold text-navy pb-2 sm:pb-3 border-b border-gold/20 flex items-center gap-2 sm:gap-3">
                                    <ChefHat className="h-5 w-5 sm:h-6 sm:w-6 text-gold shrink-0" />
                                    <span>{t('dishes.history_title')}</span>
                                </h2>

                                <p className="text-navy/80 leading-relaxed text-[0.76rem] sm:text-base">
                                    {desc}
                                </p>

                                {history && (
                                    <div className="p-3.5 sm:p-5 rounded-lg bg-gold/5 border-l-4 border-gold text-navy/80 text-[0.72rem] sm:text-sm leading-relaxed mt-3 sm:mt-5">
                                        <h4 className="font-bold text-gold uppercase tracking-wider mb-1 text-[0.62rem] sm:text-xs">
                                            {t('dishes.heritage')}
                                        </h4>
                                        {history}
                                    </div>
                                )}
                            </motion.div>

                            {/* Key Ingredients */}
                            {ingredients.length > 0 && (
                                <motion.div
                                    initial={{ opacity: 0, y: 12 }}
                                    animate={{ opacity: 1, y: 0 }}
                                    className="space-y-3.5 sm:space-y-5"
                                >
                                    <h3 className="font-serif text-lg sm:text-2xl font-bold text-navy pb-2 sm:pb-3 border-b border-gold/20">
                                        {t('dishes.ingredients')}
                                    </h3>

                                    <ul className="grid grid-cols-2 gap-2.5 sm:gap-3.5">
                                        {ingredients.map((ingredient, index) => (
                                            <li
                                                key={index}
                                                className="flex items-center gap-2 sm:gap-3 p-2.5 sm:p-3.5 bg-white rounded-lg border border-gold/15 shadow-sm text-navy/85 text-[0.68rem] sm:text-sm leading-snug"
                                            >
                                                <span className="h-1.5 w-1.5 sm:h-2 sm:w-2 rounded-full bg-turquoise flex-shrink-0" />
                                                <span>{ingredient}</span>
                                            </li>
                                        ))}
                                    </ul>
                                </motion.div>
                            )}
                        </div>

                        {/* Sidebar Column */}
                        <div className="lg:col-span-1">
                            <motion.div
                                initial={{ opacity: 0, scale: 0.98 }}
                                animate={{ opacity: 1, scale: 1 }}
                                transition={{ duration: 0.35 }}
                                className="sticky top-24 p-4 sm:p-6 rounded-xl bg-white border border-gold/20 shadow-md space-y-4 sm:space-y-5 text-navy"
                            >
                                <h3 className="font-serif text-base sm:text-xl font-bold text-navy flex items-center gap-2 pb-2.5 sm:pb-3.5 border-b border-gold/10">
                                    <Bookmark className="h-4 w-4 sm:h-5 sm:w-5 text-gold shrink-0" />
                                    <span>{t('dishes.heritage')}</span>
                                </h3>

                                <div className="space-y-2.5 sm:space-y-3.5 text-xs sm:text-sm">
                                    <div>
                                        <span className="text-[0.58rem] sm:text-xs font-semibold uppercase tracking-wider text-navy/45 block mb-0.5">
                                            {t('dishes.origin')}
                                        </span>
                                        <span className="font-medium text-navy/85">{origin}</span>
                                    </div>

                                    <div>
                                        <span className="text-[0.58rem] sm:text-xs font-semibold uppercase tracking-wider text-navy/45 block mb-0.5">
                                            {t('dishes.category')}
                                        </span>
                                        <span className="font-medium text-navy/85">{type}</span>
                                    </div>
                                </div>

                                <button
                                    type="button"
                                    onClick={() => setIsInquiryOpen(true)}
                                    className="w-full py-2.5 sm:py-3 px-4 rounded-lg bg-gold text-navy font-semibold hover:bg-gold/90 transition-all duration-300 flex items-center justify-center gap-2 cursor-pointer shadow-sm hover:shadow text-xs sm:text-sm"
                                >
                                    <Utensils className="h-3.5 w-3.5 sm:h-4 sm:w-4" />
                                    {t('dishes.add_to_tour')}
                                </button>
                            </motion.div>
                        </div>

                    </div>
                </div>
            </section>

            <BookingModal
                isOpen={isInquiryOpen}
                onClose={() => setIsInquiryOpen(false)}
                locale={locale}
                inquiryType="gastro"
                dishId={dbDish.id}
                subjectTitle={name}
            />
        </MainLayout>
    );
}
