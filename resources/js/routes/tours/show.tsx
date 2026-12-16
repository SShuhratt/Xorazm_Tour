import React from 'react';
import { Head, Link } from '@inertiajs/react';
import { motion, AnimatePresence } from 'framer-motion';
import { Tour, TourSchedule } from '@/types';
import MainLayout from '@/layouts/main-layout';
import BookingModal from '@/components/booking-modal';
import { useTranslations } from '@/hooks/use-translations';
import {
    Check,
    X,
    Sparkles,
    PlusCircle,
    ChevronDown,
    Users,
} from 'lucide-react';

interface Props {
    tour: Tour;
}

function Show({ tour }: Props) {
    const { t, locale } = useTranslations();
    const tourT = tour.translations.find(trans => trans.locale === locale)
        || tour.translations.find(trans => trans.locale === 'en')
        || tour.translations[0];
    const [expandedEventIds, setExpandedEventIds] = React.useState<number[]>([]);
    const [photoEventId, setPhotoEventId] = React.useState<number | null>(null);
    const [isModalOpen, setIsModalOpen] = React.useState(false);
    const [isBookingModalOpen, setIsBookingModalOpen] = React.useState(false);

    React.useEffect(() => {
        setExpandedEventIds([]);
        setPhotoEventId(tour.schedules?.[0]?.id ?? null);
    }, [tour.id, tour.schedules]);

    const toggleScheduleDropdown = (eventId: number) => {
        setPhotoEventId(eventId);
        setExpandedEventIds((prev) =>
            prev.includes(eventId) ? prev.filter((id) => id !== eventId) : [...prev, eventId]
        );
    };

    const getTimeIcon = (time: string | null) => {
        if (!time) return "📍";
        const hour = parseInt(time.split(':')[0]);
        if (hour < 12) return "🌅";
        if (hour < 17) return "☀️";
        return "🌙";
    };

    const groupedSchedules = tour.schedules?.reduce((acc: Record<number, TourSchedule[]>, item) => {
        if (!acc[item.day]) acc[item.day] = [];
        acc[item.day].push(item);
        return acc;
    }, {});

    const activeEvent = React.useMemo(() => {
        if (!tour.schedules || tour.schedules.length === 0) return null;
        if (photoEventId) {
            const found = tour.schedules.find(e => e.id === photoEventId);
            if (found) return found;
        }
        return tour.schedules[0];
    }, [photoEventId, tour.schedules]);

    const activeImage = React.useMemo(() => {
        if (!activeEvent) return tour.main_image;
        return activeEvent.main_image || activeEvent.images?.[0] || tour.main_image;
    }, [activeEvent, tour.main_image]);

    const pricingTiers = React.useMemo(() => {
        if (Array.isArray(tourT?.pricing_tiers) && tourT.pricing_tiers.length > 0) {
            return tourT.pricing_tiers;
        }
        return Array.isArray(tour.pricing_tiers) ? tour.pricing_tiers : [];
    }, [tourT, tour.pricing_tiers]);
    const hasIncluded = Array.isArray(tourT?.included) && tourT.included.length > 0;
    const hasNotIncluded = Array.isArray(tourT?.not_included) && tourT.not_included.length > 0;
    const hasOptionalAddons = Array.isArray(tourT?.optional_addons) && tourT.optional_addons.length > 0;

    return (
        <div className="bg-cream min-h-screen">
            <Head title={tourT?.title || tour.slug} />

            {/* Header / Hero */}
            <section className="page-hero relative min-h-[32vh] sm:min-h-[42vh] flex items-end overflow-hidden bg-navy">
                <div className="page-hero-bg absolute inset-0 z-0">
                    <img 
                        src={tour.main_image?.path} 
                        className="w-full h-full object-cover opacity-40" 
                        alt={tourT?.title || tour.slug} 
                    />
                    <div className="page-hero-gradient absolute inset-0 bg-gradient-to-t from-navy to-navy/40 z-1" />
                </div>
                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-6 sm:pb-10 pt-8 sm:pt-12 w-full relative z-10">
                    <span className="text-[0.65rem] sm:text-xs font-bold uppercase tracking-widest text-gold-light mb-2 block">
                        {locale === 'ru' ? 'Программа Тура' : locale === 'uz' ? 'Sayohat Dasturi' : 'Tour Itinerary'}
                    </span>
                    <h1 className="font-serif text-white mb-2 sm:mb-4 text-2xl sm:text-4xl md:text-5xl drop-shadow-md leading-tight">
                        {tourT?.title || tour.slug}
                    </h1>
                </div>
            </section>

            <div className="islamic-border" />

            <div className="max-w-7xl mx-auto py-6 sm:py-10 px-3.5 sm:px-6 lg:px-8">
                
                {/* Summary Dashboard Card */}
                <div className="summary-dashboard animate__animated animate__fadeIn">
                    <div className="summary-dashboard-item">
                        <span className="text-[0.58rem] sm:text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-0.5 sm:mb-1">
                            {locale === 'ru' ? 'Маршрут' : locale === 'uz' ? 'Yo\'nalish' : 'Route Path'}
                        </span>
                        <div className="mt-0.5 sm:mt-1 space-y-1.5">
                            <span className="text-navy font-serif font-bold text-xs sm:text-sm block leading-snug">
                                {tourT?.route || 'Silk Road'}
                            </span>
                            {tour.cities && tour.cities.length > 0 && (
                                <div className="flex flex-wrap items-center gap-1 sm:gap-1.5">
                                    {tour.cities.map((city, cIndex) => {
                                        const cityT = city.translations.find(ct => ct.locale === locale)
                                            || city.translations.find(ct => ct.locale === 'en')
                                            || city.translations[0];
                                        return (
                                            <React.Fragment key={city.id}>
                                                <Link href={`/${locale}/cities/${city.slug}`} className="text-turquoise font-sans font-semibold text-[0.65rem] sm:text-xs hover:text-gold transition-colors underline decoration-gold/30 underline-offset-2">
                                                    {cityT?.name || city.slug}
                                                </Link>
                                                {cIndex < (tour.cities?.length || 0) - 1 && <span className="text-gold-muted font-bold text-[10px]">→</span>}
                                            </React.Fragment>
                                        );
                                    })}
                                </div>
                            )}
                        </div>
                    </div>

                    <div className="summary-dashboard-item">
                        <span className="text-[0.58rem] sm:text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-0.5 sm:mb-1">
                            {locale === 'ru' ? 'Продолжительность' : locale === 'uz' ? 'Davomiyligi' : 'Duration'}
                        </span>
                        <span className="text-navy font-bold text-sm sm:text-base mt-0.5 sm:mt-1 tabular-nums">
                            {tourT?.duration ? (
                                typeof tourT.duration === 'string' && /[^\d\s]/.test(tourT.duration)
                                    ? tourT.duration
                                    : (() => {
                                        const days = Math.max(1, Number(tourT.duration) || 1);
                                        const nights = Math.max(0, days - 1);
                                        if (nights === 0) {
                                            return locale === 'ru' ? `${days} День` : locale === 'uz' ? `${days} Kun` : `${days} Day`;
                                        }
                                        return locale === 'ru'
                                            ? `${days} Дней / ${nights} Ночей`
                                            : locale === 'uz'
                                            ? `${days} Kun / ${nights} Tun`
                                            : `${days} Days / ${nights} Nights`;
                                    })()
                            ) : (locale === 'ru' ? 'Гибкий график' : locale === 'uz' ? 'Moslashuvchan' : 'Flexible')}
                        </span>
                    </div>

                    <div className="summary-dashboard-item">
                        <span className="text-[0.58rem] sm:text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-0.5 sm:mb-1">
                            {locale === 'ru' ? 'Передвижение' : t('tours.transportation')}
                        </span>
                        <span className="text-navy font-bold text-xs sm:text-sm mt-0.5 sm:mt-1 line-clamp-2">
                            {tourT?.custom_transport || (
                                tour.transports && tour.transports.length > 0 
                                    ? tour.transports.map(tr => tr.translations.find(tt => tt.locale === locale)?.name || tr.slug).join(', ')
                                    : 'Comfortable Bus / Transfers'
                            )}
                        </span>
                    </div>

                    <div className="summary-dashboard-item border-none pb-0 flex items-center justify-center">
                        <button 
                            type="button"
                            onClick={() => setIsBookingModalOpen(true)}
                            className="summary-dashboard-btn w-full py-2.5 sm:py-3.5 text-xs sm:text-sm font-bold uppercase tracking-wider shadow-md hover:shadow-lg transition-all cursor-pointer"
                        >
                            {locale === 'ru' ? 'Забронировать' : locale === 'uz' ? 'Joy Band Qilish' : 'Book Now'}
                        </button>
                    </div>
                </div>

                {/* Tour Description */}
                {tourT?.description && (
                    <div className="text-gray-600 max-w-none mb-7 sm:mb-12">
                        <p className="italic text-[0.78rem] sm:text-base lg:text-lg border-l-3 sm:border-l-4 border-gold pl-3.5 pr-3 py-2.5 sm:pl-6 sm:py-4 bg-gold/5 shadow-sm rounded-r-lg text-navy leading-relaxed font-serif whitespace-pre-line">
                            {tourT.description}
                        </p>
                    </div>
                )}

                {/* GROUP SIZE OPTIONS SECTION (prices intentionally omitted) */}
                {(pricingTiers.length > 0 || tour.max_group_size) && (
                    <div className="mb-8 sm:mb-12 bg-white rounded-xl sm:rounded-2xl border border-gold/30 shadow-md p-4 sm:p-6">
                        <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-3 mb-3.5 border-b border-gold/15">
                            <div>
                                <span className="text-[0.6rem] sm:text-xs font-bold uppercase tracking-widest text-gold block mb-0.5">
                                    {locale === 'ru' ? 'Групповой формат' : locale === 'uz' ? 'Guruh formati' : 'Group Format'}
                                </span>
                                <h3 className="font-serif text-lg sm:text-2xl text-navy font-bold">
                                    {locale === 'ru'
                                        ? 'Количество человек в группе'
                                        : locale === 'uz'
                                        ? 'Guruhdagi ishtirokchilar soni'
                                        : 'Group Size Options'}
                                </h3>
                            </div>
                        </div>
                        <div className="flex flex-wrap gap-2.5 sm:gap-3.5">
                            {pricingTiers.length > 0 ? (
                                pricingTiers.map((tier, tIdx) => (
                                    <div
                                        key={tIdx}
                                        className="inline-flex items-center gap-2 px-3.5 py-2 sm:px-4 sm:py-2.5 rounded-xl bg-navy/[0.04] border border-gold/25 text-navy font-semibold text-xs sm:text-sm tabular-nums"
                                    >
                                        <Users className="w-4 h-4 text-gold shrink-0" />
                                        <span>{tier.group_size}</span>
                                    </div>
                                ))
                            ) : (
                                <div className="inline-flex items-center gap-2 px-3.5 py-2 sm:px-4 sm:py-2.5 rounded-xl bg-navy/[0.04] border border-gold/25 text-navy font-semibold text-xs sm:text-sm tabular-nums">
                                    <Users className="w-4 h-4 text-gold shrink-0" />
                                    <span>
                                        {locale === 'ru'
                                            ? `${tour.max_group_size} чел`
                                            : locale === 'uz'
                                            ? `${tour.max_group_size} kishi`
                                            : `${tour.max_group_size} people`}
                                    </span>
                                </div>
                            )}
                        </div>
                    </div>
                )}

                {/* INCLUDED, NOT INCLUDED & OPTIONAL ADD-ONS */}
                {(hasIncluded || hasNotIncluded || hasOptionalAddons) && (
                    <div className="space-y-4 sm:space-y-7 mb-10 sm:mb-16">
                        {(hasIncluded || hasNotIncluded) && (
                            <div className="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-7">
                                {/* Included */}
                                {hasIncluded && (
                                    <div className="bg-white rounded-xl sm:rounded-2xl border border-emerald-900/20 shadow-md p-4 sm:p-6 flex flex-col justify-between">
                                        <div>
                                            <div className="flex items-center gap-2 pb-2.5 mb-3 sm:pb-4 sm:mb-5 border-b border-emerald-100">
                                                <div className="w-6 h-6 sm:w-8 sm:h-8 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-700 shrink-0">
                                                    <Check className="w-3.5 h-3.5 sm:w-4 sm:h-4 stroke-[3]" />
                                                </div>
                                                <h3 className="font-serif text-lg sm:text-2xl font-bold text-navy">
                                                    {t('tours.price_includes')}
                                                </h3>
                                            </div>
                                            <ul className="space-y-2 sm:space-y-3">
                                                {tourT.included!.map((item, idx) => (
                                                    <li key={idx} className="flex items-start gap-2 sm:gap-3 text-[0.72rem] sm:text-sm text-slate-700 leading-snug sm:leading-relaxed">
                                                        <span className="text-emerald-600 font-bold text-sm sm:text-base mt-0.5 shrink-0">✓</span>
                                                        <span>{item}</span>
                                                    </li>
                                                ))}
                                            </ul>
                                        </div>
                                    </div>
                                )}

                                {/* Not Included */}
                                {hasNotIncluded && (
                                    <div className="bg-white rounded-xl sm:rounded-2xl border border-rose-900/20 shadow-md p-4 sm:p-6 flex flex-col justify-between">
                                        <div>
                                            <div className="flex items-center gap-2 pb-2.5 mb-3 sm:pb-4 sm:mb-5 border-b border-rose-100">
                                                <div className="w-6 h-6 sm:w-8 sm:h-8 rounded-full bg-rose-100 flex items-center justify-center text-rose-700 shrink-0">
                                                    <X className="w-3.5 h-3.5 sm:w-4 sm:h-4 stroke-[3]" />
                                                </div>
                                                <h3 className="font-serif text-lg sm:text-2xl font-bold text-navy">
                                                    {t('tours.price_not_includes')}
                                                </h3>
                                            </div>
                                            <ul className="space-y-2 sm:space-y-3">
                                                {tourT.not_included!.map((item, idx) => (
                                                    <li key={idx} className="flex items-start gap-2 sm:gap-3 text-[0.72rem] sm:text-sm text-slate-700 leading-snug sm:leading-relaxed">
                                                        <span className="text-rose-500 font-bold text-sm sm:text-base mt-0.5 shrink-0">✕</span>
                                                        <span>{item}</span>
                                                    </li>
                                                ))}
                                            </ul>
                                        </div>
                                    </div>
                                )}
                            </div>
                        )}

                        {hasOptionalAddons && (
                            <div className="bg-white rounded-xl sm:rounded-2xl border border-gold/30 shadow-md p-4 sm:p-6">
                                <div className="flex items-center gap-2 pb-2.5 mb-3 sm:pb-4 sm:mb-5 border-b border-gold/15">
                                    <div className="w-6 h-6 sm:w-8 sm:h-8 rounded-full bg-gold/15 flex items-center justify-center text-gold shrink-0">
                                        <PlusCircle className="w-3.5 h-3.5 sm:w-4 sm:h-4" />
                                    </div>
                                    <h3 className="font-serif text-lg sm:text-2xl font-bold text-navy">
                                        {locale === 'ru'
                                            ? 'Дополнительно в программу тура можно включить (с доплатой):'
                                            : locale === 'uz'
                                            ? 'Tur dasturiga qo‘shimcha ravishda kiritish mumkin (qo‘shimcha to‘lov evaziga):'
                                            : 'Optional Additions to the Tour Program (with surcharge):'}
                                    </h3>
                                </div>
                                <ul className="space-y-2 sm:space-y-3">
                                    {tourT.optional_addons!.map((item, idx) => (
                                        <li key={idx} className="flex items-start gap-2 sm:gap-3 text-[0.72rem] sm:text-sm text-slate-700 leading-snug sm:leading-relaxed">
                                            <Sparkles className="w-3.5 h-3.5 sm:w-4 sm:h-4 text-gold mt-0.5 shrink-0" />
                                            <span>- {item}</span>
                                        </li>
                                    ))}
                                </ul>
                            </div>
                        )}
                    </div>
                )}

                {/* Timeline Itinerary */}
                <h3 className="font-serif text-2xl sm:text-4xl text-navy mb-6 sm:mb-10 border-b-2 border-gold/20 pb-2.5 sm:pb-4 inline-block">{t('tours.detailed_itinerary')}</h3>
                
                <div className="itinerary-layout-wrapper">
                    {/* Left Column: Scrollable list of day parts */}
                    <div className="itinerary-scroll-container">
                        <div className="timeline-container">
                            {groupedSchedules && Object.entries(groupedSchedules).map(([day, events]) => (
                                <div key={day} className="timeline-section">
                                    <div className="timeline-day-circle">
                                        {day}
                                    </div>

                                    <h4 className="timeline-day-header">{t('tours.day_exploration', { day })}</h4>

                                    <div className="space-y-3 w-full">
                                        {events.map((event) => {
                                            const et = event.translations.find(st => st.locale === locale) || event.translations[0];
                                            const isExpanded = expandedEventIds.includes(event.id);
                                            const eventImg = event.main_image || event.images?.[0];
                                            const panelId = `schedule-panel-${event.id}`;
                                            return (
                                                <div
                                                    key={event.id}
                                                    className={`w-full rounded-xl border transition-all duration-300 relative z-10 overflow-hidden ${
                                                        isExpanded
                                                            ? 'bg-navy border-gold text-white shadow-md'
                                                            : 'bg-white border-gold/20 text-navy hover:border-gold/60 hover:bg-gold/5 shadow-xs'
                                                    }`}
                                                >
                                                    <button
                                                        type="button"
                                                        aria-expanded={isExpanded}
                                                        aria-controls={panelId}
                                                        onClick={() => toggleScheduleDropdown(event.id)}
                                                        className="w-full text-left p-3 sm:p-4 cursor-pointer flex items-center justify-between gap-2.5 sm:gap-3 focus-visible:outline-2 focus-visible:outline-gold focus-visible:-outline-offset-2 rounded-xl"
                                                    >
                                                        <div className="flex items-center gap-2.5 sm:gap-3 min-w-0 flex-1">
                                                            {eventImg ? (
                                                                <div className={`w-10 h-10 sm:w-12 sm:h-12 rounded-lg overflow-hidden flex-shrink-0 border shadow-sm bg-navy/10 ${
                                                                    isExpanded ? 'border-gold ring-1 ring-gold/50' : 'border-gold/30'
                                                                }`}>
                                                                    <img
                                                                        src={eventImg.path}
                                                                        alt={et.title}
                                                                        className="w-full h-full object-contain"
                                                                    />
                                                                </div>
                                                            ) : (
                                                                <div className={`w-7 h-7 sm:w-8 sm:h-8 rounded-full flex items-center justify-center text-xs sm:text-sm flex-shrink-0 ${
                                                                    isExpanded ? 'bg-gold/25 text-gold' : 'bg-navy/5 text-navy'
                                                                }`}>
                                                                    {getTimeIcon(event.time)}
                                                                </div>
                                                            )}
                                                            <div className="flex-1 min-w-0">
                                                                {event.time && (
                                                                    <span className={`font-mono text-[10px] font-bold block ${
                                                                        isExpanded ? 'text-gold' : 'text-gold-muted'
                                                                    }`}>
                                                                        {event.time.substring(0, 5)}
                                                                    </span>
                                                                )}
                                                                <h5 className={`font-serif text-sm sm:text-base font-bold leading-tight ${
                                                                    isExpanded ? 'text-white' : 'text-navy'
                                                                }`}>
                                                                    {et.title}
                                                                </h5>
                                                            </div>
                                                        </div>
                                                        <span className={`w-7 h-7 rounded-full flex items-center justify-center shrink-0 transition-colors ${
                                                            isExpanded ? 'bg-gold/20 text-gold' : 'bg-navy/5 text-navy/60'
                                                        }`}>
                                                            <ChevronDown
                                                                className={`w-4 h-4 transition-transform duration-200 ${
                                                                    isExpanded ? 'rotate-180' : ''
                                                                }`}
                                                            />
                                                        </span>
                                                    </button>

                                                    {/* Expandable dropdown body showing full verbatim schedule data */}
                                                    <AnimatePresence initial={false}>
                                                        {isExpanded && (
                                                            <motion.div
                                                                id={panelId}
                                                                initial={{ opacity: 0, height: 0 }}
                                                                animate={{ opacity: 1, height: 'auto' }}
                                                                exit={{ opacity: 0, height: 0 }}
                                                                transition={{ duration: 0.22, ease: [0.22, 1, 0.36, 1] }}
                                                                className="overflow-hidden"
                                                            >
                                                                <div className="px-3 sm:px-4 sm:pl-16 pb-3.5 sm:pb-4">
                                                                    {eventImg && (
                                                                        <div
                                                                            className="lg:hidden mt-1 mb-3 h-52 sm:h-64 rounded-lg overflow-hidden border border-gold/30 bg-navy flex items-center justify-center shadow-sm cursor-pointer"
                                                                            onClick={(e) => {
                                                                                e.stopPropagation();
                                                                                setPhotoEventId(event.id);
                                                                                setIsModalOpen(true);
                                                                            }}
                                                                        >
                                                                            <img
                                                                                src={eventImg.path}
                                                                                alt={et.title}
                                                                                loading="lazy"
                                                                                decoding="async"
                                                                                className="w-full h-full object-contain"
                                                                            />
                                                                        </div>
                                                                    )}
                                                                    <p className="text-ivory/95 text-[0.72rem] sm:text-xs leading-relaxed border-t border-gold/20 pt-2.5 whitespace-pre-line">
                                                                        {et.description}
                                                                    </p>
                                                                </div>
                                                            </motion.div>
                                                        )}
                                                    </AnimatePresence>
                                                </div>
                                            );
                                        })}
                                    </div>
                                </div>
                            ))}
                        </div>
                    </div>

                    {/* Right Column: One constant sticky image frame (desktop only; mobile shows inline inside active step) */}
                    <div className="itinerary-image-container hidden lg:block">
                        <div className="itinerary-sticky-image-frame group cursor-pointer relative" onClick={() => activeImage && setIsModalOpen(true)}>
                            <AnimatePresence mode="wait">
                                {activeImage ? (
                                    <>
                                        <motion.img
                                            key={activeEvent?.id}
                                            initial={{ opacity: 0 }}
                                            animate={{ opacity: 1 }}
                                            exit={{ opacity: 0 }}
                                            transition={{ duration: 0.3 }}
                                            src={activeImage.path}
                                            alt={activeEvent ? (activeEvent.translations.find(st => st.locale === locale) || activeEvent.translations[0]).title : ''}
                                            className="w-full h-full object-contain"
                                        />
                                        <div className="absolute inset-0 bg-navy/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                            <span className="bg-navy/80 text-gold px-3 py-1.5 rounded-full text-xs font-bold border border-gold/30 flex items-center gap-1 shadow-lg">
                                                🔍 Click to View Full Size
                                            </span>
                                        </div>
                                    </>
                                ) : (
                                    <div className="w-full h-full flex items-center justify-center bg-navy/10 text-gold text-sm font-semibold">
                                        Xorazm Tour
                                    </div>
                                )}
                            </AnimatePresence>
                        </div>
                    </div>
                </div>

                {/* Lightbox Pop-up Modal for Original Size Image */}
                {isModalOpen && activeImage && (
                    <div
                        className="fixed inset-0 z-50 bg-navy/90 backdrop-blur-md flex items-center justify-center p-4"
                        onClick={() => setIsModalOpen(false)}
                    >
                        <div
                            className="relative max-w-5xl max-h-[90vh] bg-navy border border-gold/40 rounded-2xl p-4 shadow-2xl overflow-hidden flex flex-col items-center"
                            onClick={(e) => e.stopPropagation()}
                        >
                            <button
                                type="button"
                                onClick={() => setIsModalOpen(false)}
                                className="absolute top-4 right-4 p-2 text-ivory hover:text-gold bg-navy/80 rounded-full border border-gold/20 transition-colors z-10"
                            >
                                ✕
                            </button>
                            <img
                                src={activeImage.path}
                                alt="Full Size Preview"
                                className="max-w-full max-h-[80vh] object-contain rounded-xl shadow-2xl"
                            />
                        </div>
                    </div>
                )}

                {/* Transport Section */}
                <section className="mt-14 sm:mt-24 pt-8 sm:pt-12 border-t border-gold/20">
                    <h3 className="font-serif text-xl sm:text-3xl text-navy mb-5 sm:mb-8">{t('tours.transport_comfort')}</h3>
                    
                    {tourT?.custom_transport && (
                        <div className="mb-4 sm:mb-6 p-3.5 sm:p-5 bg-gold/10 border border-gold/30 rounded-xl sm:rounded-2xl flex items-center gap-3.5 sm:gap-4">
                            <div className="w-16 h-12 sm:w-20 sm:h-14 rounded-lg overflow-hidden border border-gold/30 bg-navy shrink-0 shadow-sm">
                                <img
                                    src={tour.transports?.[0]?.main_image?.path || '/XT_content/transports/afrosiyob_train.jpg'}
                                    alt={tourT.custom_transport}
                                    loading="lazy"
                                    decoding="async"
                                    className="w-full h-full object-contain"
                                />
                            </div>
                            <div className="min-w-0">
                                <span className="text-[0.58rem] sm:text-[10px] uppercase font-bold text-slate-500 tracking-wider block">
                                    {t('tours.custom_transport_info')}
                                </span>
                                <p className="font-serif font-bold text-navy text-sm sm:text-lg leading-snug">{tourT.custom_transport}</p>
                            </div>
                        </div>
                    )}

                    <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5 sm:gap-5">
                        {tour.transports?.map((transport) => {
                            const transT = transport.translations.find(tt => tt.locale === locale)
                                || transport.translations.find(tt => tt.locale === 'en')
                                || transport.translations[0];
                            const fallbackImg = `/XT_content/transports/${
                                transport.slug.includes('train') || transport.slug.includes('afrosiyob')
                                    ? 'afrosiyob_train.jpg'
                                    : transport.slug.includes('flight') || transport.slug.includes('plane')
                                    ? 'domestic_flight.jpg'
                                    : transport.slug.includes('bus') && !transport.slug.includes('mini')
                                    ? 'tourist_bus.jpg'
                                    : transport.slug.includes('minivan')
                                    ? 'minivan.jpg'
                                    : transport.slug.includes('sedan')
                                    ? 'sedan.jpg'
                                    : 'minibus.jpg'
                            }`;
                            const transportImg = transport.main_image?.path || fallbackImg;
                            return (
                                <Link
                                    key={transport.id}
                                    href={`/${locale}/transports/${transport.slug}`}
                                    className="group flex items-center gap-3.5 sm:gap-4 bg-white p-3.5 sm:p-4 rounded-xl border border-gold/20 shadow-sm hover:border-gold/50 hover:shadow-md transition-all duration-300"
                                >
                                    <div className="w-20 h-14 sm:w-24 sm:h-16 rounded-lg overflow-hidden border border-gold/25 bg-navy/5 shrink-0">
                                        <img
                                            src={transportImg}
                                            alt={transT?.name || transport.slug}
                                            loading="lazy"
                                            decoding="async"
                                            className="w-full h-full object-contain"
                                        />
                                    </div>
                                    <div className="min-w-0">
                                        <p className="text-[0.58rem] sm:text-[10px] uppercase tracking-widest text-gray-400 font-bold mb-0.5">{t('tours.included_transport')}</p>
                                        <p className="text-sm sm:text-base font-serif text-navy font-bold leading-snug group-hover:text-gold transition-colors truncate">
                                            {transT?.name || transport.slug}
                                        </p>
                                    </div>
                                </Link>
                            );
                        })}
                    </div>
                </section>
            </div>

            <BookingModal
                isOpen={isBookingModalOpen}
                onClose={() => setIsBookingModalOpen(false)}
                locale={locale as 'en' | 'ru' | 'uz'}
                inquiryType="tour"
                tourId={tour.id}
                subjectTitle={tourT?.title || tour.slug}
                hidePricing={true}
            />
        </div>
    );
}

Show.layout = (page: React.ReactNode) => <MainLayout children={page} />;
export default Show;
