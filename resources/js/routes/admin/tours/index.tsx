import React, { useEffect, useState } from 'react';
import { Head, Link, router } from '@inertiajs/react';
import AdminLayout from '@/layouts/admin-layout';
import {
    Map,
    Plus,
    Edit,
    Trash2,
    Search,
    CheckCircle,
    XCircle,
    ArrowUp,
    ArrowDown,
    ArrowUpToLine,
    GripVertical,
    RotateCcw,
} from 'lucide-react';
import { Tour } from '@/types';

interface ToursIndexProps {
    tours: Tour[];
}

export default function ToursIndex({ tours = [] }: ToursIndexProps) {
    const [search, setSearch] = useState('');
    const [orderedTours, setOrderedTours] = useState<Tour[]>(tours);
    const [draggedId, setDraggedId] = useState<number | null>(null);
    const [dragOverId, setDragOverId] = useState<number | null>(null);
    const [isReordering, setIsReordering] = useState(false);

    useEffect(() => {
        setOrderedTours(tours);
    }, [tours]);

    const hasSearch = search.trim().length > 0;

    const filtered = orderedTours.filter((tour) => {
        const enTitle = tour.translations?.find((t) => t.locale === 'en')?.title || tour.slug || '';
        return enTitle.toLowerCase().includes(search.toLowerCase()) || tour.slug.toLowerCase().includes(search.toLowerCase());
    });

    const commitOrder = (nextList: Tour[]) => {
        setOrderedTours(nextList);
        setIsReordering(true);
        router.post(
            '/admin/tours/reorder',
            { tour_ids: nextList.map((t) => t.id) },
            {
                preserveScroll: true,
                onError: () => setOrderedTours(tours),
                onFinish: () => setIsReordering(false),
            },
        );
    };

    const moveTour = (index: number, targetIndex: number) => {
        if (hasSearch || isReordering || targetIndex < 0 || targetIndex >= orderedTours.length || index === targetIndex) {
            return;
        }
        const nextList = [...orderedTours];
        const [moved] = nextList.splice(index, 1);
        nextList.splice(targetIndex, 0, moved);
        commitOrder(nextList);
    };

    const handleResetLatest = () => {
        if (isReordering || orderedTours.length < 2) return;
        setIsReordering(true);
        router.post(
            '/admin/tours/reorder',
            { reset_latest: true },
            {
                preserveScroll: true,
                onFinish: () => setIsReordering(false),
            },
        );
    };

    const handleDrop = (targetId: number) => {
        if (hasSearch || isReordering || draggedId === null || draggedId === targetId) {
            setDraggedId(null);
            setDragOverId(null);
            return;
        }
        const fromIdx = orderedTours.findIndex((t) => t.id === draggedId);
        const toIdx = orderedTours.findIndex((t) => t.id === targetId);
        setDraggedId(null);
        setDragOverId(null);
        moveTour(fromIdx, toIdx);
    };

    const handleDelete = (id: number) => {
        if (confirm('Are you sure you want to delete this tour? All linked schedules and images will be permanently deleted.')) {
            router.delete(`/admin/tours/${id}`);
        }
    };

    return (
        <AdminLayout title="Tours & Excursions">
            <Head title="Tours - Admin Dashboard" />

            <div className="space-y-6">
                {/* Action Bar */}
                <div className="flex flex-col sm:flex-row items-center justify-between gap-4 bg-slate-900 border border-slate-800 p-4 rounded-2xl">
                    <div className="relative w-full sm:w-80">
                        <Search className="w-4 h-4 text-slate-400 absolute left-3 top-3" />
                        <input
                            type="text"
                            value={search}
                            onChange={(e) => setSearch(e.target.value)}
                            placeholder="Search tours..."
                            className="w-full bg-slate-950 border border-slate-800 rounded-xl pl-9 pr-4 py-2 text-xs text-white focus:outline-none focus:border-gold"
                        />
                    </div>
                    <div className="flex w-full sm:w-auto items-center gap-2.5">
                        {orderedTours.length > 1 && (
                            <button
                                type="button"
                                onClick={handleResetLatest}
                                disabled={isReordering}
                                title="Sort all tours so newly added ones appear first"
                                className="flex-1 sm:flex-none px-3.5 py-2 bg-slate-800 text-slate-200 hover:bg-slate-700 hover:text-white font-semibold text-xs rounded-xl transition-all flex items-center justify-center gap-1.5 border border-slate-700 disabled:opacity-50 disabled:cursor-not-allowed"
                            >
                                <RotateCcw className="w-3.5 h-3.5 text-gold" /> Newest First
                            </button>
                        )}
                        <Link
                            href="/admin/tours/create"
                            className="flex-1 sm:flex-none px-4 py-2 bg-gold text-slate-950 font-bold text-xs rounded-xl hover:bg-gold-light transition-all flex items-center justify-center gap-2 shadow-lg shadow-gold/10"
                        >
                            <Plus className="w-4 h-4" /> Add New Tour
                        </Link>
                    </div>
                </div>

                {/* Tours Table */}
                <div className="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden shadow-xl">
                    <div className="px-6 py-3 bg-slate-950/60 border-b border-slate-800 flex items-center justify-between text-[11px] text-slate-400">
                        <span>
                            Visitor order follows this list top-to-bottom (<strong className="text-gold">#1 appears first</strong>). Drag rows or use arrows to reorder.
                        </span>
                        {hasSearch && (
                            <span className="text-amber-400 font-medium">Clear search filter to reorder</span>
                        )}
                    </div>
                    <div className="overflow-x-auto">
                        <table className="w-full text-left text-xs text-slate-300">
                            <thead className="bg-slate-950 border-b border-slate-800 uppercase tracking-wider text-gold font-semibold">
                                <tr>
                                    <th className="px-4 py-4">Order</th>
                                    <th className="px-6 py-4">Cover Image</th>
                                    <th className="px-6 py-4">Tour Title (EN)</th>
                                    <th className="px-6 py-4">Pricing</th>
                                    <th className="px-6 py-4">Schedules</th>
                                    <th className="px-6 py-4">Status</th>
                                    <th className="px-6 py-4 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-slate-800">
                                {filtered.length > 0 ? (
                                    filtered.map((tour) => {
                                        const enTrans = tour.translations?.find((t) => t.locale === 'en');
                                        const image = tour.main_image?.path || tour.images?.[0]?.path;
                                        const orderIdx = orderedTours.findIndex((t) => t.id === tour.id);
                                        const isFirst = orderIdx === 0;
                                        const isLast = orderIdx === orderedTours.length - 1;
                                        const isDragTarget = dragOverId === tour.id && draggedId !== tour.id;

                                        return (
                                            <tr
                                                key={tour.id}
                                                draggable={!hasSearch && !isReordering}
                                                onDragStart={() => setDraggedId(tour.id)}
                                                onDragOver={(e) => {
                                                    if (hasSearch || isReordering) return;
                                                    e.preventDefault();
                                                    if (dragOverId !== tour.id) setDragOverId(tour.id);
                                                }}
                                                onDragLeave={() => {
                                                    if (dragOverId === tour.id) setDragOverId(null);
                                                }}
                                                onDrop={(e) => {
                                                    e.preventDefault();
                                                    handleDrop(tour.id);
                                                }}
                                                onDragEnd={() => {
                                                    setDraggedId(null);
                                                    setDragOverId(null);
                                                }}
                                                className={`transition-colors ${
                                                    isDragTarget
                                                        ? 'bg-gold/15 ring-1 ring-inset ring-gold/60'
                                                        : draggedId === tour.id
                                                          ? 'opacity-50 bg-slate-800/60'
                                                          : 'hover:bg-slate-800/40'
                                                }`}
                                            >
                                                <td className="px-4 py-4">
                                                    <div className="flex items-center gap-1.5">
                                                        <span
                                                            className={`p-1 text-slate-500 ${
                                                                hasSearch || isReordering ? 'opacity-30 cursor-not-allowed' : 'cursor-grab active:cursor-grabbing hover:text-gold'
                                                            }`}
                                                            title={hasSearch ? 'Clear search to drag' : 'Drag to reorder'}
                                                        >
                                                            <GripVertical className="w-4 h-4" />
                                                        </span>
                                                        <span className="min-w-[2rem] text-center font-mono font-bold text-gold bg-slate-950 border border-slate-800 rounded-md px-1.5 py-0.5 tabular-nums">
                                                            #{orderIdx + 1}
                                                        </span>
                                                        <div className="flex items-center gap-0.5">
                                                            <button
                                                                type="button"
                                                                onClick={() => moveTour(orderIdx, 0)}
                                                                disabled={hasSearch || isReordering || isFirst}
                                                                title="Move to top (#1)"
                                                                aria-label={`Move ${enTrans?.title || tour.slug} to top`}
                                                                className="p-1 rounded bg-slate-800 text-slate-300 hover:bg-gold hover:text-slate-950 transition-colors disabled:opacity-30 disabled:cursor-not-allowed"
                                                            >
                                                                <ArrowUpToLine className="w-3.5 h-3.5" />
                                                            </button>
                                                            <button
                                                                type="button"
                                                                onClick={() => moveTour(orderIdx, orderIdx - 1)}
                                                                disabled={hasSearch || isReordering || isFirst}
                                                                title="Move up"
                                                                aria-label={`Move ${enTrans?.title || tour.slug} up`}
                                                                className="p-1 rounded bg-slate-800 text-slate-300 hover:bg-slate-700 hover:text-white transition-colors disabled:opacity-30 disabled:cursor-not-allowed"
                                                            >
                                                                <ArrowUp className="w-3.5 h-3.5" />
                                                            </button>
                                                            <button
                                                                type="button"
                                                                onClick={() => moveTour(orderIdx, orderIdx + 1)}
                                                                disabled={hasSearch || isReordering || isLast}
                                                                title="Move down"
                                                                aria-label={`Move ${enTrans?.title || tour.slug} down`}
                                                                className="p-1 rounded bg-slate-800 text-slate-300 hover:bg-slate-700 hover:text-white transition-colors disabled:opacity-30 disabled:cursor-not-allowed"
                                                            >
                                                                <ArrowDown className="w-3.5 h-3.5" />
                                                            </button>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td className="px-6 py-4">
                                                    {image ? (
                                                        <img src={image} alt="Tour" className="w-12 h-12 object-cover rounded-xl border border-slate-700" />
                                                    ) : (
                                                        <div className="w-12 h-12 rounded-xl bg-slate-800 flex items-center justify-center text-slate-500">
                                                            <Map className="w-5 h-5 text-slate-600" />
                                                        </div>
                                                    )}
                                                </td>
                                                <td className="px-6 py-4 font-bold text-white text-sm">
                                                    <div>{enTrans?.title || 'Untitled Tour'}</div>
                                                    <div className="text-[10px] text-slate-400 font-mono mt-0.5">{tour.slug}</div>
                                                </td>
                                                <td className="px-6 py-4 font-bold text-gold">
                                                    {tour.cost ? `from $${tour.cost}` : 'Tiered'}
                                                </td>
                                                <td className="px-6 py-4 text-slate-300 font-medium">
                                                    {(() => {
                                                        const daysCount = tour.schedules && tour.schedules.length > 0
                                                            ? Math.max(...tour.schedules.map((s) => Number(s.day) || 1))
                                                            : (enTrans?.duration || 0);
                                                        return (
                                                            <div>
                                                                <div className="font-bold text-slate-200">{daysCount} Days</div>
                                                                <div className="text-[10px] text-slate-500">{tour.schedules?.length || 0} Activities</div>
                                                            </div>
                                                        );
                                                    })()}
                                                </td>
                                                <td className="px-6 py-4">
                                                    {tour.status === 'active' ? (
                                                        <span className="inline-flex items-center gap-1 text-emerald-400 font-semibold bg-emerald-950/60 px-2.5 py-1 rounded-full border border-emerald-800/50">
                                                            <CheckCircle className="w-3.5 h-3.5" /> Active
                                                        </span>
                                                    ) : (
                                                        <span className="inline-flex items-center gap-1 text-slate-400 bg-slate-800 px-2.5 py-1 rounded-full border border-slate-700">
                                                            <XCircle className="w-3.5 h-3.5" /> Inactive
                                                        </span>
                                                    )}
                                                </td>
                                                <td className="px-6 py-4 text-right space-x-2">
                                                    <Link
                                                        href={`/admin/tours/${tour.id}/edit`}
                                                        className="inline-flex items-center gap-1 px-3 py-1.5 bg-slate-800 text-slate-200 hover:text-white hover:bg-slate-700 rounded-lg transition-colors font-semibold"
                                                    >
                                                        <Edit className="w-3.5 h-3.5" /> Edit
                                                    </Link>
                                                    <button
                                                        onClick={() => handleDelete(tour.id)}
                                                        className="inline-flex items-center gap-1 px-3 py-1.5 bg-red-950/60 text-red-400 hover:bg-red-900/80 rounded-lg transition-colors font-semibold border border-red-800/50"
                                                    >
                                                        <Trash2 className="w-3.5 h-3.5" /> Delete
                                                    </button>
                                                </td>
                                            </tr>
                                        );
                                    })
                                ) : (
                                    <tr>
                                        <td colSpan={7} className="px-6 py-8 text-center text-slate-500">
                                            No tours found. Click "Add New Tour" to create one.
                                        </td>
                                    </tr>
                                )}
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </AdminLayout>
    );
}
