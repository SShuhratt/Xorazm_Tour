import React, { useState } from 'react';
import { motion, AnimatePresence } from 'framer-motion';
import { ChevronLeft, ChevronRight } from 'lucide-react';

interface Props {
    images: { path: string }[];
    alt: string;
    heightClass?: string;
}

export default function CardCarousel({ images, alt, heightClass = 'h-48' }: Props) {
    const [currentIndex, setCurrentIndex] = useState(0);

    if (!images || images.length === 0) {
        return (
            <div className={`w-full ${heightClass} bg-navy/5 flex items-center justify-center`}>
                <span className="text-navy/20 text-xs font-serif italic">No image available</span>
            </div>
        );
    }

    const next = (e: React.MouseEvent) => {
        e.preventDefault();
        setCurrentIndex((prev) => (prev + 1) % images.length);
    };

    const prev = (e: React.MouseEvent) => {
        e.preventDefault();
        setCurrentIndex((prev) => (prev - 1 + images.length) % images.length);
    };

    return (
        <div className={`relative w-full ${heightClass} group/carousel overflow-hidden`}>
            <AnimatePresence mode="wait">
                <motion.img
                    key={currentIndex}
                    src={images[currentIndex].path}
                    alt={`${alt} - view ${currentIndex + 1}`}
                    initial={{ opacity: 0, scale: 1.05 }}
                    animate={{ opacity: 1, scale: 1 }}
                    exit={{ opacity: 0, scale: 0.98 }}
                    transition={{ duration: 0.4 }}
                    className={`w-full ${heightClass} object-cover`}
                />
            </AnimatePresence>

            {/* Navigation Arrows */}
            {images.length > 1 && (
                <>
                    <button
                        onClick={prev}
                        aria-label="Previous image"
                        className="absolute left-1.5 top-1/2 -translate-y-1/2 bg-white/25 backdrop-blur-sm text-white p-1 rounded-full opacity-0 group-hover/carousel:opacity-100 transition-opacity duration-300 hover:bg-white/40"
                    >
                        <ChevronLeft className="w-4 h-4" />
                    </button>
                    <button
                        onClick={next}
                        aria-label="Next image"
                        className="absolute right-1.5 top-1/2 -translate-y-1/2 bg-white/25 backdrop-blur-sm text-white p-1 rounded-full opacity-0 group-hover/carousel:opacity-100 transition-opacity duration-300 hover:bg-white/40"
                    >
                        <ChevronRight className="w-4 h-4" />
                    </button>

                    {/* Dots */}
                    <div className="absolute bottom-2 left-1/2 -translate-x-1/2 flex gap-1">
                        {images.map((_, i) => (
                            <div
                                key={i}
                                className={`w-1.5 h-1.5 rounded-full transition-all duration-300 ${
                                    i === currentIndex ? 'bg-gold w-4' : 'bg-white/40'
                                }`}
                            />
                        ))}
                    </div>
                </>
            )}
        </div>
    );
}
