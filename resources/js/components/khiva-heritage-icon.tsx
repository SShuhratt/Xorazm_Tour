import React from 'react';

interface KhivaHeritageIconProps {
    className?: string;
}

/**
 * Stylized silhouette of Khiva's Kalta Minor minaret alongside an Ichan-Qala
 * pishtaq portal with a pointed Central Asian iwan arch.
 */
export function KhivaHeritageIcon({ className = 'w-4 h-4' }: KhivaHeritageIconProps) {
    return (
        <svg
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            strokeWidth={1.65}
            strokeLinecap="round"
            strokeLinejoin="round"
            aria-hidden="true"
            className={className}
        >
            {/* Ground baseline */}
            <path d="M2.5 21h19" />

            {/* Kalta Minor wide tapered minaret with horizontal glazed tile bands */}
            <path d="M4 21l.85-13.5h3.8L9.5 21" />
            <path d="M4.45 7.5h4.6V5.6h-4.6z" />
            <path d="M4.65 11.4h4.2" />
            <path d="M4.4 15.2h4.7" />
            <path d="M4.15 18.4h5.2" />

            {/* Khorezmian / Ichan-Qala pishtaq portal & pointed iwan arch */}
            <path d="M10.75 21V9.25h9.5V21" />
            <path d="M10.75 9.25V7.5h1.8v1.75" />
            <path d="M18.45 9.25V7.5h1.8v1.75" />
            <path d="M13 21v-5.2c0-1.95 1.15-3.45 2.5-4.3 1.35.85 2.5 2.35 2.5 4.3V21" />
        </svg>
    );
}

