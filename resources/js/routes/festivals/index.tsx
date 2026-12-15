import React from 'react';
import { Head, Link } from '@inertiajs/react';
import { motion } from 'framer-motion';
import { Festival } from '@/types';
import MainLayout from '@/layouts/main-layout';
import CardCarousel from '@/components/card-carousel';
import { Sparkles } from 'lucide-react';

interface Props {
    festivals: Festival[];
    locale: 'en' | 'ru' | 'uz';
}

function Index({ festivals, locale }: Props) {
    const pageTitle = locale === 'ru' ? 'Культурные фестивали' : locale === 'uz' ? 'Madaniy festivallar' : 'Cultural Festivals';
    const subtitle = locale === 'ru' 
        ? 'Погрузитесь в яркие краски, музыку и вековые традиции Хорезма' 
        : locale === 'uz' 
        ? 'Xorazmning yorqin ranglari, musiqasi va asriy an’analari olamiga sho‘ng‘ing' 
        : 'Immerse yourself in the vibrant colors, music, and ancient traditions of Khorezm';

    return (
        <div className="min-h-screen bg-cream">
                <Head title={pageTitle} />

                {/* Festival Style Header */}
                <section className="relative bg-navy pt-24 sm:pt-28 pb-10 sm:pb-12 text-center overflow-hidden border-b-4 border-gold">
                    <div className="absolute inset-0 z-0 opacity-20 bg-[radial-gradient(#b8860b_1px,transparent_1px)] [background-size:24px_24px]" />
                    <div className="relative z-10 max-w-4xl mx-auto px-4">
                        <motion.div
                            initial={{ opacity: 0, y: -8 }}
                            animate={{ opacity: 1, y: 0 }}
                            className="inline-flex items-center gap-2 mb-3 bg-gold/10 px-3.5 py-1 rounded-full border border-gold/30"
                        >
                            <Sparkles className="w-3.5 h-3.5 text-gold animate-pulse" />
                            <span className="text-gold text-[10px] font-bold uppercase tracking-[0.2em] font-sans">
                                {locale === 'ru' ? 'Народные торжества' : locale === 'uz' ? 'Xalq bayramlari' : 'Living Heritage'}
                            </span>
                        </motion.div>
                        <motion.h1
                            initial={{ opacity: 0, y: 12 }}
                            animate={{ opacity: 1, y: 0 }}
                            transition={{ delay: 0.05 }}
                            className="font-serif text-3xl sm:text-5xl text-white mb-2.5 drop-shadow-md"
                        >
                            {pageTitle}
                        </motion.h1>
                        <motion.p
                            initial={{ opacity: 0, y: 12 }}
                            animate={{ opacity: 1, y: 0 }}
                            transition={{ delay: 0.1 }}
                            className="text-sm sm:text-base text-gold/85 max-w-2xl mx-auto italic font-serif"
                        >
                            {subtitle}
                        </motion.p>
                    </div>
                </section>

                <div className="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 py-8 sm:py-12">
                    <div className="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-5 lg:gap-6">
                        {festivals.map((festival, index) => {
                            const translation = festival.translations.find(t => t.locale === locale)
                                || festival.translations[0];

                            const carouselImages = festival.images
                                ? festival.images.slice(0, 3)
                                : (festival.main_image ? [festival.main_image] : []);

                            // Dynamic category helper based on slug
                            const getCategory = () => {
                                if (festival.slug.includes('qovun')) {
                                    return locale === 'ru' ? 'Урожай и Бахча' : locale === 'uz' ? 'Hosil bayrami' : 'Harvest & Tasting';
                                }
                                if (festival.slug.includes('lazgi') || festival.slug.includes('music') || festival.slug.includes('taronalari')) {
                                    return locale === 'ru' ? 'Песни и Танцы' : locale === 'uz' ? 'Musiqa va raqs' : 'Music & Dance';
                                }
                                return locale === 'ru' ? 'Ремесла и Культура' : locale === 'uz' ? 'Madaniyat va hunar' : 'Crafts & Culture';
                            };

                            return (
                                <motion.div
                                    key={festival.id}
                                    initial={{ opacity: 0, y: 12 }}
                                    animate={{ opacity: 1, y: 0 }}
                                    transition={{ delay: Math.min(index, 7) * 0.04, duration: 0.3 }}
                                    className="group bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-md border border-gold/25 flex flex-col justify-between transition-all duration-300 hover:-translate-y-1 h-full relative min-w-0"
                                >
                                    {/* Top decorative gold border */}
                                    <div className="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-gold via-yellow-500 to-gold z-20" />

                                    <div className="relative h-28 sm:h-36 overflow-hidden bg-navy/5 flex-shrink-0">
                                        <Link href={`/${locale}/festivals/${festival.slug}`} className="block w-full h-full">
                                            <CardCarousel images={carouselImages} alt={translation.title} heightClass="h-28 sm:h-36" />
                                        </Link>
                                        <span className="absolute top-2.5 left-2 sm:left-2.5 z-10 px-2 py-0.5 sm:px-2.5 sm:py-1 text-[9px] sm:text-[10px] font-bold tracking-wider uppercase rounded bg-navy/90 text-gold border border-gold/30 backdrop-blur-sm">
                                            {getCategory()}
                                        </span>
                                    </div>

                                    <div className="p-3 sm:p-4 flex flex-col flex-grow justify-between gap-2.5 sm:gap-3 min-w-0">
                                        <div className="min-w-0">
                                            <Link href={`/${locale}/festivals/${festival.slug}`}>
                                                <h2 className="font-serif text-[0.82rem] sm:text-[0.95rem] lg:text-[1.02rem] text-navy group-hover:text-gold transition-colors duration-300 font-bold leading-snug line-clamp-2 min-h-[2.3rem] sm:min-h-[2.6rem]">
                                                    {translation.title}
                                                </h2>
                                            </Link>

                                            <p className="hidden sm:line-clamp-2 text-gray-600 text-[0.68rem] leading-relaxed mt-1.5">
                                                {translation.description}
                                            </p>
                                        </div>

                                        <div className="pt-2 border-t border-gold/10">
                                            <Link
                                                href={`/${locale}/festivals/${festival.slug}`}
                                                className="w-full inline-flex items-center justify-center py-1.5 sm:py-2 bg-navy text-white text-[0.58rem] sm:text-[0.6rem] font-bold uppercase tracking-wider rounded border border-gold/30 hover:bg-gold hover:text-navy transition-all duration-300"
                                            >
                                                {locale === 'ru' ? 'Подробнее' : locale === 'uz' ? 'Batafsil' : 'Explore Festival'}
                                            </Link>
                                        </div>
                                    </div>
                                </motion.div>
                            );
                        })}
                    </div>
                </div>
            </div>
    );
}

Index.layout = (page: React.ReactNode) => <MainLayout children={page} />;
export default Index;
