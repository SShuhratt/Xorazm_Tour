import React, { useState } from 'react';
import { Link, usePage } from '@inertiajs/react';
import { motion, AnimatePresence } from 'framer-motion';
import { PageProps } from '@/types';

const FlagIcon = ({ code }: { code: 'en' | 'ru' | 'uz' }) => {
    if (code === 'uz') {
        return (
            <svg viewBox="0 0 24 16" className="w-4 h-3 sm:w-5 sm:h-3.5 rounded-[2px] shrink-0 overflow-hidden shadow-xs" aria-hidden="true">
                <rect width="24" height="5.1" y="0" fill="#0099B5" />
                <rect width="24" height="0.5" y="5.1" fill="#CE1126" />
                <rect width="24" height="4.8" y="5.6" fill="#FFFFFF" />
                <rect width="24" height="0.5" y="10.4" fill="#CE1126" />
                <rect width="24" height="5.1" y="10.9" fill="#1EB53A" />
                <circle cx="4.2" cy="2.55" r="1.5" fill="#FFFFFF" />
                <circle cx="4.8" cy="2.55" r="1.25" fill="#0099B5" />
                <circle cx="7.4" cy="1.8" r="0.45" fill="#FFFFFF" />
                <circle cx="9.0" cy="1.8" r="0.45" fill="#FFFFFF" />
                <circle cx="10.6" cy="1.8" r="0.45" fill="#FFFFFF" />
                <circle cx="7.4" cy="3.3" r="0.45" fill="#FFFFFF" />
                <circle cx="9.0" cy="3.3" r="0.45" fill="#FFFFFF" />
                <circle cx="10.6" cy="3.3" r="0.45" fill="#FFFFFF" />
            </svg>
        );
    }

    if (code === 'ru') {
        return (
            <svg viewBox="0 0 24 16" className="w-4 h-3 sm:w-5 sm:h-3.5 rounded-[2px] shrink-0 overflow-hidden shadow-xs" aria-hidden="true">
                <rect width="24" height="5.34" y="0" fill="#FFFFFF" />
                <rect width="24" height="5.33" y="5.34" fill="#0039A6" />
                <rect width="24" height="5.33" y="10.67" fill="#D52B1E" />
            </svg>
        );
    }

    return (
        <svg viewBox="0 0 24 16" className="w-4 h-3 sm:w-5 sm:h-3.5 rounded-[2px] shrink-0 overflow-hidden shadow-xs" aria-hidden="true">
            <rect width="24" height="16" fill="#012169" />
            <path d="M0 0L24 16M24 0L0 16" stroke="#FFFFFF" strokeWidth="3.2" />
            <path d="M0 0L24 16M24 0L0 16" stroke="#C8102E" strokeWidth="1.6" />
            <path d="M12 0V16M0 8H24" stroke="#FFFFFF" strokeWidth="5.2" />
            <path d="M12 0V16M0 8H24" stroke="#C8102E" strokeWidth="3" />
        </svg>
    );
};

export default function LanguageSwitcher() {
    // Fixed "any" by using PageProps interface
    const { locale } = usePage<PageProps>().props;
    const [isOpen, setIsOpen] = useState(false);

    const languages = [
        { code: 'en', label: 'English' },
        { code: 'ru', label: 'Русский' },
        { code: 'uz', label: 'O‘zbekcha' },
    ] as const;

    const currentLang = languages.find(l => l.code === locale) || languages[0];

    return (
        <div className="relative z-[100] shrink-0">
            <button
                type="button"
                onClick={() => setIsOpen(!isOpen)}
                aria-expanded={isOpen}
                aria-label="Select language"
                className="flex items-center gap-1.5 sm:gap-2 px-2 sm:px-3.5 py-1 sm:py-1.5 bg-white/10 backdrop-blur-md border border-white/20 rounded-full text-white hover:bg-white/20 transition-all whitespace-nowrap cursor-pointer"
            >
                <FlagIcon code={currentLang.code} />
                <span className="uppercase text-[11px] sm:text-xs font-bold tracking-wider sm:tracking-widest">{currentLang.code}</span>
            </button>

            <AnimatePresence>
                {isOpen && (
                    <motion.div
                        initial={{ opacity: 0, y: 10 }}
                        animate={{ opacity: 1, y: 0 }}
                        exit={{ opacity: 0, y: 10 }}
                        className="absolute right-0 mt-2 w-40 bg-navy/95 backdrop-blur-md rounded-xl shadow-2xl border border-gold/20 overflow-hidden"
                    >
                        {languages.map((lang) => (
                            <Link
                                key={lang.code}
                                href={`/language/${lang.code}`}
                                method="get"
                                onClick={() => setIsOpen(false)}
                                className={`flex items-center gap-2.5 px-4 py-2.5 text-sm hover:bg-gold/10 transition-colors ${
                                    locale === lang.code ? 'text-gold font-bold' : 'text-white/80'
                                }`}
                            >
                                <FlagIcon code={lang.code} />
                                <span>{lang.label}</span>
                            </Link>
                        ))}
                    </motion.div>
                )}
            </AnimatePresence>
        </div>
    );
}
