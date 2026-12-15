import React from 'react';
import { Head, Link, usePage } from '@inertiajs/react';
import MainLayout from '@/layouts/main-layout';
import { useTranslations } from '@/hooks/use-translations';
import { PageProps } from '@/types';
import { FileText } from 'lucide-react';

export default function TermsOfService() {
    const { locale } = usePage<PageProps>().props;
    const { t } = useTranslations();

    const sections = [
        {
            title: t('legal.terms_booking_title'),
            body: t('legal.terms_booking_body'),
        },
        {
            title: t('legal.terms_cancellation_title'),
            body: t('legal.terms_cancellation_body'),
        },
        {
            title: t('legal.terms_pricing_title'),
            body: t('legal.terms_pricing_body'),
        },
        {
            title: t('legal.terms_responsibility_title'),
            body: t('legal.terms_responsibility_body'),
        },
    ];

    return (
        <MainLayout>
            <Head title={t('legal.terms_title')} />

            <section className="bg-navy py-8 sm:py-12 border-b border-gold/20">
                <div className="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8 text-center">
                    <div className="inline-flex items-center gap-2 rounded-full border border-gold/30 bg-gold/10 px-4 py-1.5 text-xs font-bold uppercase tracking-widest text-gold mb-4">
                        <FileText className="w-4 h-4" />
                        <span>{t('legal.badge')}</span>
                    </div>
                    <h1 className="font-serif text-4xl sm:text-5xl font-bold text-ivory mb-4">
                        {t('legal.terms_title')}
                    </h1>
                    <p className="text-ivory/70 text-sm sm:text-base max-w-2xl mx-auto">
                        {t('legal.terms_intro')}
                    </p>
                </div>
            </section>

            <section className="py-8 sm:py-16 bg-ivory">
                <div className="mx-auto max-w-4xl px-3.5 sm:px-6 lg:px-8 space-y-4 sm:space-y-7">
                    {sections.map((section, idx) => (
                        <div
                            key={idx}
                            className="bg-white rounded-xl sm:rounded-2xl p-4 sm:p-7 border border-gold/20 shadow-sm"
                        >
                            <h2 className="font-serif text-lg sm:text-2xl font-bold text-navy mb-2 sm:mb-3">
                                {section.title}
                            </h2>
                            <p className="text-navy/75 leading-relaxed text-[0.74rem] sm:text-base">
                                {section.body}
                            </p>
                        </div>
                    ))}

                    <div className="bg-navy text-ivory rounded-xl sm:rounded-2xl p-4 sm:p-7 border border-gold/30 flex flex-col sm:flex-row sm:items-center justify-between gap-3 sm:gap-4">
                        <div>
                            <h3 className="font-serif text-base sm:text-xl font-bold text-gold mb-1">
                                {t('legal.questions_title')}
                            </h3>
                            <p className="text-xs sm:text-sm text-ivory/80">
                                {t('legal.questions_body')}
                            </p>
                        </div>
                        <Link
                            href={`/${locale}/contact`}
                            className="shrink-0 px-5 py-2.5 sm:px-6 sm:py-3 rounded-xl bg-gold text-navy font-bold text-xs sm:text-sm text-center hover:bg-gold/90 transition-colors"
                        >
                            {t('nav.contact')}
                        </Link>
                    </div>
                </div>
            </section>
        </MainLayout>
    );
}

