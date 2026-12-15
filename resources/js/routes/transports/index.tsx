import React from 'react';
import { Head, Link } from '@inertiajs/react';
import { motion } from 'framer-motion';
import { Transport } from '@/types';
import MainLayout from '@/layouts/main-layout';
import { useTranslations } from '@/hooks/use-translations';

interface Props {
    transports: Transport[];
    locale: 'en' | 'ru' | 'uz';
}

function Index({ transports, locale }: Props) {
    const { t } = useTranslations();

    return (
        <div className="min-h-screen bg-ivory">
            <Head title={t('transports.title')} />

            {/* Hero Section */}
            <section className="relative bg-navy pt-24 sm:pt-28 pb-10 sm:pb-12 overflow-hidden">
                <div className="absolute inset-0 z-0">
                    <div className="absolute top-0 left-0 w-96 h-96 bg-gold/5 rounded-full blur-3xl" />
                    <div className="absolute bottom-0 right-0 w-96 h-96 bg-gold/5 rounded-full blur-3xl" />
                </div>

                <div className="relative z-10 mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 text-center">
                    <motion.h1
                        initial={{ opacity: 0, y: 12 }}
                        animate={{ opacity: 1, y: 0 }}
                        transition={{ duration: 0.45 }}
                        className="font-serif text-3xl sm:text-5xl text-ivory font-bold mb-2.5"
                    >
                        {t('transports.title')}
                    </motion.h1>
                    <motion.p
                        initial={{ opacity: 0, y: 12 }}
                        animate={{ opacity: 1, y: 0 }}
                        transition={{ duration: 0.45, delay: 0.1 }}
                        className="text-sm sm:text-base text-gold max-w-2xl mx-auto"
                    >
                        {t('transports.subtitle')}
                    </motion.p>
                </div>
            </section>

            {/* Transport Cards Grid */}
            <section className="py-8 sm:py-12 bg-ivory">
                <div className="mx-auto max-w-7xl px-3 sm:px-6 lg:px-8">
                    <div className="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-5 lg:gap-6">
                        {transports.map((item, index) => {
                            const translation = item.translations.find(t => t.locale === locale) || item.translations[0];
                            return (
                                <motion.div
                                    key={item.id}
                                    initial={{ opacity: 0, y: 12 }}
                                    animate={{ opacity: 1, y: 0 }}
                                    transition={{ delay: Math.min(index, 7) * 0.04, duration: 0.3 }}
                                    className="min-w-0"
                                >
                                    <Link href={`/${locale}/transports/${item.slug}`} className="block h-full">
                                        <div className="group bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-md border border-gold/25 flex flex-col justify-between transition-all duration-300 hover:-translate-y-1 h-full">
                                            {/* Image Section */}
                                            <div className="relative h-28 sm:h-36 overflow-hidden bg-navy/5 flex-shrink-0">
                                                <img
                                                    src={item.main_image?.path}
                                                    alt={translation.name}
                                                    className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                                />
                                                <span className="absolute top-2 left-2 sm:top-2.5 sm:left-2.5 z-10 px-2 py-0.5 sm:px-2.5 sm:py-1 text-[9px] sm:text-[10px] font-bold tracking-wider uppercase rounded bg-gold text-white tabular-nums">
                                                    {t('transports.seats', { count: item.capacity })}
                                                </span>
                                            </div>

                                            {/* Content Section */}
                                            <div className="p-3 sm:p-4 flex flex-col flex-grow justify-between gap-2.5 sm:gap-3 min-w-0">
                                                <div className="min-w-0">
                                                    <h2 className="font-serif text-[0.82rem] sm:text-[0.95rem] lg:text-[1.02rem] text-navy group-hover:text-gold transition-colors duration-300 font-bold leading-snug line-clamp-1">
                                                        {translation.name}
                                                    </h2>

                                                    <p className="hidden sm:line-clamp-2 text-gray-600 text-[0.68rem] leading-relaxed mt-1.5">
                                                        {translation.description}
                                                    </p>
                                                </div>

                                                <div className="space-y-2 min-w-0">
                                                    {/* Specs Preview */}
                                                    <div className="grid grid-cols-[minmax(0,1.45fr)_minmax(0,1fr)_minmax(0,1fr)] gap-1 sm:gap-1.5 pb-2 border-b border-gold/10 text-center tabular-nums">
                                                        {item.capacity && (
                                                            <div className="min-w-0">
                                                                <p className="text-[0.5rem] sm:text-[0.58rem] text-gray-500 font-semibold mb-0.5 truncate">
                                                                    {t('transports.capacity')}
                                                                </p>
                                                                <p className="font-semibold text-navy text-[0.64rem] sm:text-[0.72rem]">
                                                                    {item.capacity}
                                                                </p>
                                                            </div>
                                                        )}
                                                        {item.height && (
                                                            <div className="min-w-0">
                                                                <p className="text-[0.52rem] sm:text-[0.58rem] text-gray-500 font-semibold mb-0.5 truncate">
                                                                    {t('transports.height')}
                                                                </p>
                                                                <p className="font-semibold text-navy text-[0.64rem] sm:text-[0.72rem]">
                                                                    {item.height}m
                                                                </p>
                                                            </div>
                                                        )}
                                                        {item.length && (
                                                            <div className="min-w-0">
                                                                <p className="text-[0.52rem] sm:text-[0.58rem] text-gray-500 font-semibold mb-0.5 truncate">
                                                                    {t('transports.length')}
                                                                </p>
                                                                <p className="font-semibold text-navy text-[0.64rem] sm:text-[0.72rem]">
                                                                    {item.length}m
                                                                </p>
                                                            </div>
                                                        )}
                                                    </div>

                                                    <div className="w-full inline-flex items-center justify-center px-2 py-1.5 sm:py-2 bg-turquoise text-white text-[0.54rem] sm:text-[0.6rem] font-bold uppercase tracking-normal sm:tracking-wider rounded hover:bg-turquoise-light hover:shadow-sm transition-all duration-300 truncate">
                                                        {t('transports.view_specs')}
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
        </div>
    );
}

Index.layout = (page: React.ReactNode) => <MainLayout children={page} />;
export default Index;
