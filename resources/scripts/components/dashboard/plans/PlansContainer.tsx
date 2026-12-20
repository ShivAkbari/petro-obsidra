import React, { useEffect, useMemo, useState } from 'react';
import { Link } from 'react-router-dom';
import { FontAwesomeIcon } from '@fortawesome/react-fontawesome';
import { faCheck, faCube, faSearch, faTimes } from '@fortawesome/free-solid-svg-icons';
import PageContentBlock from '@/components/elements/PageContentBlock';
import Spinner from '@/components/elements/Spinner';
import { getPlans, PlanCategory, purchasePlanDirect, ServicePlan } from '@/api/plans/getPlans';

const formatMb = (mb: number) => (mb >= 1024 ? `${(mb / 1024).toFixed(1)} GB` : `${mb} MB`);

const formatCycle = (cycle: string) => cycle.replace('_', ' ').replace(/\b\w/g, (c) => c.toUpperCase());

export default () => {
    const [categories, setCategories] = useState<PlanCategory[]>([]);
    const [plans, setPlans] = useState<ServicePlan[]>([]);
    const [selectedCategory, setSelectedCategory] = useState<string>('');
    const [search, setSearch] = useState<string>('');
    const [loading, setLoading] = useState<boolean>(true);
    const [error, setError] = useState<string | null>(null);
    const [activatingSlug, setActivatingSlug] = useState<string | null>(null);
    const [successMessage, setSuccessMessage] = useState<string | null>(null);
    const [detailPlan, setDetailPlan] = useState<ServicePlan | null>(null);

    const loadPlans = async (cat: string, q: string) => {
        setLoading(true);
        setError(null);
        try {
            const res = await getPlans({
                category: cat || undefined,
                q: q.trim() || undefined,
            });
            setCategories(res.categories);
            setPlans(res.plans);
        } catch (err) {
            setError('Failed to load available plans. Please try again.');
        } finally {
            setLoading(false);
        }
    };

    useEffect(() => {
        loadPlans(selectedCategory, search);
    }, [selectedCategory]);

    const handleSearchSubmit = (e: React.FormEvent) => {
        e.preventDefault();
        loadPlans(selectedCategory, search);
    };

    const handlePurchase = async (plan: ServicePlan) => {
        setActivatingSlug(plan.slug);
        setError(null);
        setSuccessMessage(null);
        try {
            const idempotencyKey = `web-${plan.slug}-${Date.now()}`;
            const res = await purchasePlanDirect(plan.slug, idempotencyKey);
            setSuccessMessage(
                `${res.message} "${plan.name}" is now active in My Plans.`
            );
            setDetailPlan(null);
        } catch (err) {
            setError(`Could not activate "${plan.name}". Please verify the plan is still active.`);
        } finally {
            setActivatingSlug(null);
        }
    };

    const maxSpecs = useMemo(() => {
        return {
            cpu: Math.max(...plans.map((p) => p.resources.cpu_limit), 1),
            ram: Math.max(...plans.map((p) => p.resources.ram_limit_mb), 1),
            disk: Math.max(...plans.map((p) => p.resources.storage_limit_mb), 1),
        };
    }, [plans]);

    return (
        <PageContentBlock title={'Plans'}>
            <div className={'mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4'}>
                <div>
                    <h1 className={'text-2xl font-header font-semibold text-neutral-100'}>
                        Infrastructure &amp; Service Plans
                    </h1>
                    <p className={'text-sm text-neutral-400 mt-1'}>
                        Select a plan to activate directly in your OBSIDRA account (development test activation).
                    </p>
                </div>
                <Link
                    to={'/my-plans'}
                    className={
                        'inline-flex items-center px-4 py-2 rounded bg-neutral-800 border border-neutral-600 text-sm text-neutral-200 hover:border-emerald-500 hover:text-emerald-400 transition-colors'
                    }
                >
                    View My Plans
                </Link>
            </div>

            {successMessage && (
                <div className={'mb-6 p-4 rounded bg-emerald-950 border border-emerald-700 text-emerald-200 flex items-center justify-between'}>
                    <span className={'text-sm'}>{successMessage}</span>
                    <Link to={'/my-plans'} className={'text-xs font-semibold uppercase tracking-wider text-emerald-400 underline ml-4'}>
                        Go to My Plans
                    </Link>
                </div>
            )}

            {error && (
                <div className={'mb-6 p-4 rounded bg-red-950 border border-red-800 text-red-200 text-sm'}>
                    {error}
                </div>
            )}

            <div className={'mb-6 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 bg-neutral-900 border border-neutral-700 rounded p-4'}>
                <div className={'flex flex-wrap gap-2'}>
                    <button
                        type={'button'}
                        onClick={() => setSelectedCategory('')}
                        className={`px-3 py-1.5 rounded text-xs font-medium transition-colors ${
                            selectedCategory === ''
                                ? 'bg-emerald-600 text-white'
                                : 'bg-neutral-800 text-neutral-300 hover:bg-neutral-700'
                        }`}
                    >
                        All Categories
                    </button>
                    {categories.map((cat) => (
                        <button
                            key={cat.id}
                            type={'button'}
                            onClick={() => setSelectedCategory(cat.slug)}
                            className={`px-3 py-1.5 rounded text-xs font-medium transition-colors ${
                                selectedCategory === cat.slug
                                    ? 'bg-emerald-600 text-white'
                                    : 'bg-neutral-800 text-neutral-300 hover:bg-neutral-700'
                            }`}
                        >
                            {cat.name}
                        </button>
                    ))}
                </div>

                <form onSubmit={handleSearchSubmit} className={'flex items-center gap-2'}>
                    <div className={'relative flex-1'}>
                        <input
                            type={'text'}
                            value={search}
                            onChange={(e) => setSearch(e.target.value)}
                            placeholder={'Search plans...'}
                            className={'w-full md:w-64 pl-3 pr-8 py-1.5 rounded bg-black border border-neutral-700 text-sm text-neutral-200 focus:border-emerald-500'}
                        />
                    </div>
                    <button
                        type={'submit'}
                        className={'px-3 py-1.5 rounded bg-neutral-800 border border-neutral-700 text-sm text-neutral-200 hover:border-emerald-500'}
                    >
                        <FontAwesomeIcon icon={faSearch} />
                    </button>
                </form>
            </div>

            {loading ? (
                <Spinner centered />
            ) : plans.length === 0 ? (
                <div className={'bg-neutral-900 border border-neutral-700 rounded p-10 text-center text-neutral-400'}>
                    <FontAwesomeIcon icon={faCube} className={'text-3xl mb-3 text-neutral-500'} />
                    <p className={'text-sm'}>No active public plans match your current filter.</p>
                </div>
            ) : (
                <div className={'grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6'}>
                    {plans.map((plan) => (
                        <div
                            key={plan.id}
                            className={'bg-neutral-900 border border-neutral-700 hover:border-emerald-600 transition-colors rounded flex flex-col justify-between p-6'}
                        >
                            <div>
                                <div className={'flex items-center justify-between gap-2 mb-2'}>
                                    <span className={'text-xs uppercase tracking-wider text-emerald-400 font-semibold'}>
                                        {plan.category?.name || 'Service'}
                                    </span>
                                    <span className={'text-xs px-2 py-0.5 rounded bg-neutral-800 text-neutral-300 border border-neutral-700'}>
                                        {formatCycle(plan.billing_cycle)}
                                    </span>
                                </div>
                                <h2 className={'text-xl font-header font-semibold text-neutral-100'}>{plan.name}</h2>
                                {plan.description && (
                                    <p className={'text-sm text-neutral-400 mt-2'}>{plan.description}</p>
                                )}

                                <div className={'mt-4 pb-4 border-b border-neutral-800 flex items-baseline gap-2'}>
                                    <span className={'text-2xl font-bold text-neutral-100'}>{plan.formatted_price}</span>
                                    <span className={'text-xs text-neutral-400'}>/ {formatCycle(plan.billing_cycle)}</span>
                                </div>

                                <div className={'mt-4 space-y-2 text-xs text-neutral-300'}>
                                    <div>
                                        <div className={'flex justify-between mb-1'}>
                                            <span>CPU</span>
                                            <span className={'font-mono'}>{plan.resources.cpu_limit}%</span>
                                        </div>
                                        <div className={'w-full h-1.5 bg-black rounded overflow-hidden'}>
                                            <div
                                                className={'h-full bg-emerald-600'}
                                                style={{ width: `${Math.min(100, (plan.resources.cpu_limit / maxSpecs.cpu) * 100)}%` }}
                                            />
                                        </div>
                                    </div>
                                    <div>
                                        <div className={'flex justify-between mb-1'}>
                                            <span>Memory</span>
                                            <span className={'font-mono'}>{formatMb(plan.resources.ram_limit_mb)}</span>
                                        </div>
                                        <div className={'w-full h-1.5 bg-black rounded overflow-hidden'}>
                                            <div
                                                className={'h-full bg-emerald-600'}
                                                style={{ width: `${Math.min(100, (plan.resources.ram_limit_mb / maxSpecs.ram) * 100)}%` }}
                                            />
                                        </div>
                                    </div>
                                    <div>
                                        <div className={'flex justify-between mb-1'}>
                                            <span>Storage</span>
                                            <span className={'font-mono'}>{formatMb(plan.resources.storage_limit_mb)}</span>
                                        </div>
                                        <div className={'w-full h-1.5 bg-black rounded overflow-hidden'}>
                                            <div
                                                className={'h-full bg-emerald-600'}
                                                style={{ width: `${Math.min(100, (plan.resources.storage_limit_mb / maxSpecs.disk) * 100)}%` }}
                                            />
                                        </div>
                                    </div>
                                    <div className={'pt-2 grid grid-cols-2 gap-2 text-neutral-400'}>
                                        <span>Bandwidth: {formatMb(plan.resources.bandwidth_limit_mb)}</span>
                                        <span>Servers: {plan.resources.server_limit}</span>
                                        <span>Databases: {plan.resources.database_limit}</span>
                                        <span>Backups: {plan.resources.backup_limit}</span>
                                    </div>
                                </div>

                                {plan.resources.features.length > 0 && (
                                    <ul className={'mt-4 pt-4 border-t border-neutral-800 space-y-1.5'}>
                                        {plan.resources.features.map((feat, idx) => (
                                            <li key={idx} className={'text-xs text-neutral-300 flex items-center gap-2'}>
                                                <FontAwesomeIcon icon={faCheck} className={'text-emerald-500'} />
                                                <span>{feat}</span>
                                            </li>
                                        ))}
                                    </ul>
                                )}
                            </div>

                            <div className={'mt-6 flex items-center gap-2'}>
                                <button
                                    type={'button'}
                                    onClick={() => setDetailPlan(plan)}
                                    className={'px-3 py-2 rounded bg-neutral-800 border border-neutral-700 text-xs text-neutral-200 hover:border-neutral-500'}
                                >
                                    Details
                                </button>
                                <button
                                    type={'button'}
                                    disabled={activatingSlug === plan.slug}
                                    onClick={() => handlePurchase(plan)}
                                    className={'flex-1 px-4 py-2 rounded bg-emerald-700 hover:bg-emerald-600 disabled:opacity-50 text-xs font-semibold uppercase tracking-wider text-white transition-colors'}
                                >
                                    {activatingSlug === plan.slug ? 'Activating...' : 'Purchase / Activate'}
                                </button>
                            </div>
                        </div>
                    ))}
                </div>
            )}

            {detailPlan && (
                <div className={'fixed inset-0 z-50 bg-black bg-opacity-75 flex items-center justify-center p-4'}>
                    <div className={'bg-neutral-900 border border-neutral-700 rounded max-w-lg w-full p-6'}>
                        <div className={'flex items-center justify-between border-b border-neutral-800 pb-3 mb-4'}>
                            <h3 className={'text-lg font-header font-semibold text-neutral-100'}>{detailPlan.name}</h3>
                            <button type={'button'} onClick={() => setDetailPlan(null)} className={'text-neutral-400 hover:text-neutral-200'}>
                                <FontAwesomeIcon icon={faTimes} />
                            </button>
                        </div>
                        <p className={'text-sm text-neutral-300 mb-4'}>{detailPlan.description || 'No description provided.'}</p>
                        <div className={'grid grid-cols-2 gap-3 text-xs bg-black p-4 rounded border border-neutral-800 mb-4'}>
                            <div>Category: <strong>{detailPlan.category?.name}</strong></div>
                            <div>Cycle: <strong>{formatCycle(detailPlan.billing_cycle)}</strong></div>
                            <div>Price: <strong>{detailPlan.formatted_price}</strong></div>
                            <div>CPU: <strong>{detailPlan.resources.cpu_limit}%</strong></div>
                            <div>RAM: <strong>{formatMb(detailPlan.resources.ram_limit_mb)}</strong></div>
                            <div>Storage: <strong>{formatMb(detailPlan.resources.storage_limit_mb)}</strong></div>
                            <div>Bandwidth: <strong>{formatMb(detailPlan.resources.bandwidth_limit_mb)}</strong></div>
                            <div>Allowed Servers: <strong>{detailPlan.resources.server_limit}</strong></div>
                            <div>Databases: <strong>{detailPlan.resources.database_limit}</strong></div>
                            <div>Backups: <strong>{detailPlan.resources.backup_limit}</strong></div>
                        </div>
                        <div className={'flex justify-end gap-2'}>
                            <button
                                type={'button'}
                                onClick={() => setDetailPlan(null)}
                                className={'px-4 py-2 rounded bg-neutral-800 text-xs text-neutral-300'}
                            >
                                Close
                            </button>
                            <button
                                type={'button'}
                                disabled={activatingSlug === detailPlan.slug}
                                onClick={() => handlePurchase(detailPlan)}
                                className={'px-4 py-2 rounded bg-emerald-700 hover:bg-emerald-600 text-xs font-semibold text-white'}
                            >
                                {activatingSlug === detailPlan.slug ? 'Activating...' : 'Confirm Activation'}
                            </button>
                        </div>
                    </div>
                </div>
            )}
        </PageContentBlock>
    );
};
