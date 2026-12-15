import React, { useState } from 'react';
import { Link, usePage } from '@inertiajs/react';
import { useTranslations } from '@/hooks/use-translations';
import { PageProps } from '@/types';
import { Mail, MapPin, Phone, Send, Heart } from 'lucide-react';

const FacebookIcon = () => (
    <svg className="w-5 h-5 fill-current" viewBox="0 0 24 24">
        <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z" />
    </svg>
);

const InstagramIcon = () => (
    <svg className="w-5 h-5 fill-current" viewBox="0 0 24 24">
        <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
    </svg>
);

const TelegramIcon = () => (
    <svg className="w-5 h-5 fill-current" viewBox="0 0 24 24">
        <path d="M12 0C5.37 0 0 5.37 0 12s5.37 12 12 12 12-5.37 12-12S18.63 0 12 0zm5.56 8.16l-1.97 9.28c-.15.66-.54.82-1.09.51l-3.01-2.22-1.45 1.4c-.16.16-.3.3-.61.3l.21-3.04 5.54-5.01c.24-.21-.05-.33-.37-.12l-6.85 4.31-2.95-.92c-.64-.2-.65-.64.13-.95l11.53-4.44c.53-.2 1 .12.83.89z" />
    </svg>
);

export default function Footer() {
    const { locale } = usePage<PageProps>().props;
    const { t } = useTranslations();
    const [email, setEmail] = useState('');
    const [website, setWebsite] = useState('');
    const [isSubscribing, setIsSubscribing] = useState(false);
    const [newsletterFeedback, setNewsletterFeedback] = useState<{ type: 'success' | 'error'; text: string } | null>(null);

    const handleSubscribe = async (e: React.FormEvent) => {
        e.preventDefault();
        if (!email) return;

        setIsSubscribing(true);
        setNewsletterFeedback(null);
        try {
            const response = await fetch('/api/v1/newsletter/subscribe', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-Token': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
                },
                body: JSON.stringify({ email, website }),
            });

            const payload = await response.json().catch(() => ({}));

            if (response.ok) {
                setEmail('');
                setNewsletterFeedback({
                    type: 'success',
                    text: t('footer.newsletter_success') || 'Thank you for subscribing!',
                });
            } else if (response.status === 409) {
                setNewsletterFeedback({
                    type: 'error',
                    text: t('footer.newsletter_exists') || 'This email is already subscribed.',
                });
            } else if (response.status === 429) {
                setNewsletterFeedback({
                    type: 'error',
                    text: t('footer.newsletter_rate_limit') || 'Too many requests. Please wait a moment and try again.',
                });
            } else {
                setNewsletterFeedback({
                    type: 'error',
                    text: payload.message || payload.error || t('footer.newsletter_error') || 'Subscription failed. Please try again.',
                });
            }
        } catch (error) {
            console.error('Newsletter subscription error:', error);
            setNewsletterFeedback({
                type: 'error',
                text: t('footer.newsletter_error') || 'Network error. Please try again later.',
            });
        } finally {
            setIsSubscribing(false);
        }
    };

    const quickLinks = [
        { href: `/${locale}/tours`, label: t('nav.tours') },
        { href: `/${locale}/cities`, label: t('nav.cities') },
        { href: `/${locale}/festivals`, label: t('nav.festivals') },
        { href: `/${locale}/hotels`, label: t('nav.hotels') },
        { href: `/${locale}/transports`, label: t('nav.transports') },
        { href: `/${locale}/dishes`, label: t('nav.dishes') },
        { href: `/${locale}/about`, label: t('nav.about') },
        { href: `/${locale}/contact`, label: t('nav.contact') },
    ];

    const socialItems = [
        {
            href: 'https://www.facebook.com/xorazmtourandtravels',
            label: 'Facebook',
            icon: <FacebookIcon />,
        },
        {
            href: 'https://www.instagram.com/xorazmtour_and_travels?igsh=eGE0NTZ0d2EwZnpr',
            label: 'Instagram',
            icon: <InstagramIcon />,
        },
        {
            href: 'https://t.me/xorazmtourandtravels',
            label: 'Telegram',
            icon: <TelegramIcon />,
        },
    ];

    const renderSocialButtons = (sizeClass: string) => (
        <div className="flex gap-2 lg:gap-3">
            {socialItems.map((item) => (
                <a
                    key={item.label}
                    href={item.href}
                    target="_blank"
                    rel="noopener noreferrer"
                    className={`${sizeClass} rounded-full bg-gold/10 flex items-center justify-center text-gold hover:bg-gold hover:text-navy active:scale-95 transition-all duration-200 focus-visible:outline-2 focus-visible:outline-gold focus-visible:outline-offset-2`}
                    aria-label={item.label}
                >
                    {item.icon}
                </a>
            ))}
        </div>
    );

    return (
        <footer className="relative bg-navy text-ivory pt-6 pb-5 md:pt-14 md:pb-6 lg:pt-20 lg:pb-8 border-t border-gold/20">
            {/* Decorative top accent */}
            <div className="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-transparent via-gold to-transparent" />

            <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                {/* Main footer grid */}
                <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-8 lg:gap-10 mb-4 md:mb-10 lg:mb-12">
                    {/* Brand section */}
                    <div>
                        <div className="flex items-center justify-between gap-2 mb-1.5 lg:mb-5">
                            <Link href={`/${locale}`} className="inline-block min-w-0">
                                <div className="flex items-center gap-2 lg:gap-3">
                                    <img
                                        src="/images/logo_transparent.png"
                                        alt="XORAZM TOUR AND TRAVELS Logo"
                                        className="h-9 lg:h-14 w-auto object-contain shrink-0"
                                    />
                                    <div className="flex flex-col font-serif font-bold tracking-wider leading-tight">
                                        <span className="text-ivory text-[0.74rem] lg:text-base">XORAZM TOUR</span>
                                        <span className="text-gold text-[0.58rem] lg:text-xs">AND TRAVELS</span>
                                    </div>
                                </div>
                            </Link>
                            <div className="lg:hidden shrink-0">
                                {renderSocialButtons('h-8 w-8')}
                            </div>
                        </div>
                        <p className="text-ivory/70 text-[0.65rem] lg:text-sm leading-snug lg:leading-relaxed lg:mb-5">
                            {t('footer.description')}
                        </p>
                        {/* Social links (desktop) */}
                        <div className="hidden lg:block pt-1">
                            {renderSocialButtons('h-10 w-10')}
                        </div>
                    </div>

                    {/* Quick links */}
                    <div>
                        <h3 className="text-[0.78rem] lg:text-lg font-serif font-bold text-gold mb-1.5 lg:mb-5">
                            {t('footer.quick_links')}
                        </h3>
                        <ul className="grid grid-cols-2 gap-x-4 gap-y-0.5 lg:grid-cols-1 lg:gap-0 lg:space-y-2.5">
                            {quickLinks.map((link) => (
                                <li key={link.href}>
                                    <Link
                                        href={link.href}
                                        className="inline-block py-0.5 text-ivory/75 hover:text-gold transition-colors duration-200 text-[0.68rem] lg:text-sm"
                                    >
                                        {link.label}
                                    </Link>
                                </li>
                            ))}
                        </ul>
                    </div>

                    {/* Contact info */}
                    <div>
                        <h3 className="text-[0.78rem] lg:text-lg font-serif font-bold text-gold mb-1.5 lg:mb-5">
                            {t('footer.contact_us')}
                        </h3>
                        <div className="flex flex-wrap gap-x-3.5 gap-y-1.5 lg:flex-col lg:gap-3.5">
                            <div className="w-full flex gap-2 items-start">
                                <MapPin className="h-3.5 w-3.5 lg:h-5 lg:w-5 text-gold mt-0.5 shrink-0" />
                                <span className="text-ivory/75 text-[0.66rem] lg:text-sm leading-snug">
                                    {t('contact.address')}
                                </span>
                            </div>
                            <div className="flex gap-1.5 lg:gap-2 items-center">
                                <Phone className="h-3.5 w-3.5 lg:h-5 lg:w-5 text-gold shrink-0" />
                                <a
                                    href="tel:+998943157579"
                                    className="text-ivory/75 hover:text-gold transition-colors text-[0.66rem] lg:text-sm tabular-nums"
                                >
                                    +998 94 315 75 79
                                </a>
                            </div>
                            <div className="flex gap-1.5 lg:gap-2 items-center">
                                <Mail className="h-3.5 w-3.5 lg:h-5 lg:w-5 text-gold shrink-0" />
                                <a
                                    href="mailto:xorazmtour@gmail.com"
                                    className="text-ivory/75 hover:text-gold transition-colors text-[0.66rem] lg:text-sm"
                                >
                                    xorazmtour@gmail.com
                                </a>
                            </div>
                            <div className="flex gap-1.5 lg:gap-2 items-center">
                                <Send className="h-3.5 w-3.5 lg:h-5 lg:w-5 text-gold shrink-0" />
                                <a
                                    href="https://t.me/xorazmtourandtravels"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    className="text-ivory/75 hover:text-gold transition-colors text-[0.66rem] lg:text-sm"
                                >
                                    @xorazmtourandtravels
                                </a>
                            </div>
                        </div>
                    </div>

                    {/* Newsletter */}
                    <div>
                        <h3 className="text-[0.78rem] lg:text-lg font-serif font-bold text-gold mb-1 lg:mb-4">
                            {t('footer.newsletter')}
                        </h3>
                        <p className="text-ivory/70 text-[0.65rem] lg:text-sm mb-2 lg:mb-4 leading-snug">
                            {t('footer.newsletter_text')}
                        </p>
                        <form onSubmit={handleSubscribe} className="space-y-2">
                            <input
                                type="text"
                                name="website"
                                value={website}
                                onChange={(e) => setWebsite(e.target.value)}
                                tabIndex={-1}
                                autoComplete="off"
                                aria-hidden="true"
                                className="hidden"
                            />
                            <div className="flex flex-row lg:flex-col gap-2 lg:gap-2.5">
                                <input
                                    type="email"
                                    value={email}
                                    onChange={(e) => setEmail(e.target.value)}
                                    placeholder={t('footer.email_placeholder')}
                                    className="min-w-0 flex-1 px-3 py-1.5 lg:px-4 lg:py-2.5 bg-navy-light border border-gold/30 rounded-lg text-ivory placeholder-ivory/50 focus:outline-none focus:border-gold transition-colors text-[0.68rem] lg:text-sm"
                                    required
                                />
                                <button
                                    type="submit"
                                    disabled={isSubscribing}
                                    className="shrink-0 px-3 py-1.5 lg:w-full lg:px-4 lg:py-2.5 bg-gold text-navy font-semibold rounded-lg hover:bg-gold/90 active:scale-[0.98] disabled:opacity-50 disabled:cursor-not-allowed transition-all duration-200 text-[0.66rem] lg:text-sm whitespace-nowrap focus-visible:outline-2 focus-visible:outline-gold focus-visible:outline-offset-2"
                                >
                                    {isSubscribing ? t('footer.subscribing') : t('footer.subscribe')}
                                </button>
                            </div>
                            {newsletterFeedback && (
                                <p
                                    role="status"
                                    className={`text-xs rounded-lg px-3 py-2 border ${
                                        newsletterFeedback.type === 'success'
                                            ? 'text-emerald-300 bg-emerald-950/50 border-emerald-500/30'
                                            : 'text-red-300 bg-red-950/50 border-red-500/30'
                                    }`}
                                >
                                    {newsletterFeedback.text}
                                </p>
                            )}
                        </form>
                    </div>
                </div>

                {/* Divider */}
                <div className="h-px bg-gradient-to-r from-gold/0 via-gold/50 to-gold/0 my-3.5 lg:my-8" />

                {/* Bottom bar */}
                <div className="flex flex-col md:flex-row items-center justify-between gap-1.5 md:gap-4 text-center md:text-left">
                    <p className="text-ivory/50 text-[0.6rem] lg:text-xs">
                        &copy; {new Date().getFullYear()} XORAZM TOUR AND TRAVELS. {t('footer.rights')}
                    </p>
                    <div className="flex flex-wrap items-center justify-center gap-x-4 gap-y-1 text-ivory/60 text-[0.62rem] lg:text-xs">
                        <Link href={`/${locale}/privacy`} className="hover:text-gold transition-colors">
                            {t('footer.privacy_policy') || 'Privacy Policy'}
                        </Link>
                        <Link href={`/${locale}/terms`} className="hover:text-gold transition-colors">
                            {t('footer.terms_of_service') || 'Terms of Service'}
                        </Link>
                    </div>
                    <div className="flex items-center gap-1 text-ivory/50 text-[0.6rem] lg:text-xs">
                        {t('footer.made_in') || 'Crafted in Khiva, Xorazm'} <Heart className="h-3 w-3 text-gold" />
                    </div>
                </div>
            </div>
        </footer>
    );
}
