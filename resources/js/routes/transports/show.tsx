import React from 'react';
import { Head } from '@inertiajs/react';
import { motion } from 'framer-motion';
import { Transport } from '@/types';
import MainLayout from '@/layouts/main-layout';
import { useTranslations } from '@/hooks/use-translations';

interface Props {
    transport: Transport;
    locale: 'en' | 'ru' | 'uz';
}

function Show({ transport, locale }: Props) {
    const { t } = useTranslations();
    const translation = transport.translations.find(t => t.locale === locale) || transport.translations[0];

    return (
        <div className="bg-white min-h-screen pb-12 sm:pb-20">
            <Head title={`${translation.name} - ${t('transports.title')}`} />

            {/* Simple Clean Hero */}
            <div className="bg-slate-900 h-[32vh] sm:h-[44vh] flex items-center justify-center p-4 sm:p-8 overflow-hidden">
                <motion.img
                    initial={{ y: 24, opacity: 0 }}
                    animate={{ y: 0, opacity: 1 }}
                    src={transport.main_image?.path}
                    className="max-h-full object-contain drop-shadow-2xl"
                    alt={translation.name}
                />
            </div>

            <div className="max-w-6xl mx-auto -mt-8 sm:-mt-12 relative z-10 px-3.5 sm:px-4">
                <div className="bg-white shadow-xl rounded-xl sm:rounded-2xl p-4 sm:p-8 md:p-10 border border-slate-100">
                    <div className="flex flex-col md:flex-row gap-6 md:gap-10">

                        {/* Info Section */}
                        <div className="md:w-2/3">
                            <h1 className="text-2xl sm:text-4xl font-bold text-slate-900 mb-3 sm:mb-5">{translation.name}</h1>
                            <div className="max-w-none mb-6 sm:mb-10">
                                <p className="leading-relaxed text-slate-600 text-[0.78rem] sm:text-base">
                                    {translation.description}
                                </p>
                            </div>

                            {/* Technical Specs Grid */}
                            <div className="grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-5 p-3.5 sm:p-5 bg-slate-50 rounded-xl border border-slate-200 tabular-nums">
                                <div className="text-center">
                                    <span className="block text-[0.6rem] sm:text-[10px] uppercase tracking-widest text-slate-400 mb-0.5 sm:mb-1">{t('transports.capacity')}</span>
                                    <span className="text-base sm:text-xl font-bold text-slate-800">{transport.capacity}</span>
                                </div>
                                <div className="text-center">
                                    <span className="block text-[0.6rem] sm:text-[10px] uppercase tracking-widest text-slate-400 mb-0.5 sm:mb-1">{t('transports.height')}</span>
                                    <span className="text-base sm:text-xl font-bold text-slate-800">{transport.height || 'N/A'}</span>
                                </div>
                                <div className="text-center">
                                    <span className="block text-[0.6rem] sm:text-[10px] uppercase tracking-widest text-slate-400 mb-0.5 sm:mb-1">{t('transports.width')}</span>
                                    <span className="text-base sm:text-xl font-bold text-slate-800">{transport.width || 'N/A'}</span>
                                </div>
                                <div className="text-center">
                                    <span className="block text-[0.6rem] sm:text-[10px] uppercase tracking-widest text-slate-400 mb-0.5 sm:mb-1">{t('transports.length')}</span>
                                    <span className="text-base sm:text-xl font-bold text-slate-800">{transport.length || 'N/A'}</span>
                                </div>
                            </div>
                        </div>

                        {/* Gallery Sidebar */}
                        <div className="md:w-1/3">
                            <h4 className="font-bold text-slate-900 mb-3 sm:mb-4 uppercase tracking-tighter text-xs sm:text-sm">{t('transports.gallery')}</h4>
                            <div className="grid grid-cols-2 gap-2">
                                {transport.images?.map((img) => (
                                    <motion.div
                                        key={img.id}
                                        whileHover={{ scale: 1.02 }}
                                        className="h-28 rounded-lg overflow-hidden bg-navy/5 border border-gold/20"
                                    >
                                        <img src={img.path} className="w-full h-full object-contain" alt="Interior" />
                                    </motion.div>
                                ))}
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    );
}

Show.layout = (page: React.ReactNode) => <MainLayout children={page} />;
export default Show;
