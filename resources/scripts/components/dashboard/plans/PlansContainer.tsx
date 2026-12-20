import React, { useEffect, useMemo, useState } from 'react';
import { Link, useLocation } from 'react-router-dom';
import PageContentBlock from '@/components/elements/PageContentBlock';
import Spinner from '@/components/elements/Spinner';
import {
    ActiveGateway,
    createGatewayCheckout,
    getPlans,
    PlanCategory,
    purchasePlanDirect,
    ServicePlan,
} from '@/api/plans/getPlans';

const IconArrowRight = () => (
    <svg className={'w-3.5 h-3.5'} viewBox={'0 0 24 24'} fill={'none'} stroke={'currentColor'} strokeWidth={'2'}>
        <path strokeLinecap={'round'} strokeLinejoin={'round'} d={'M5 12h14m-7-7 7 7-7 7'} />
    </svg>
);
const IconSearch = () => (
    <svg className={'w-4 h-4'} viewBox={'0 0 24 24'} fill={'none'} stroke={'currentColor'} strokeWidth={'2'}>
        <circle cx={'11'} cy={'11'} r={'8'} />
        <path strokeLinecap={'round'} strokeLinejoin={'round'} d={'m21 21-4.3-4.3'} />
    </svg>
);
const IconCheck = () => (
    <svg
        className={'w-3.5 h-3.5 text-violet-400 shrink-0'}
        viewBox={'0 0 24 24'}
        fill={'none'}
        stroke={'currentColor'}
        strokeWidth={'2.5'}
    >
        <path strokeLinecap={'round'} strokeLinejoin={'round'} d={'M5 13l4 4L19 7'} />
    </svg>
);
const IconCube = () => (
    <svg
        className={'w-8 h-8 mx-auto mb-3 text-violet-400'}
        viewBox={'0 0 24 24'}
        fill={'none'}
        stroke={'currentColor'}
        strokeWidth={'1.8'}
    >
        <path
            strokeLinecap={'round'}
            strokeLinejoin={'round'}
            d={
                'M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z'
            }
        />
    </svg>
);
const IconTimes = () => (
    <svg className={'w-4 h-4'} viewBox={'0 0 24 24'} fill={'none'} stroke={'currentColor'} strokeWidth={'2'}>
        <path strokeLinecap={'round'} strokeLinejoin={'round'} d={'M18 6 6 18M6 6l12 12'} />
    </svg>
);

const loadRazorpayScript = (): Promise<boolean> => {
    return new Promise((resolve) => {
        if ((window as unknown as { Razorpay?: unknown }).Razorpay) {
            resolve(true);
            return;
        }
        const script = document.createElement('script');
        script.src = 'https://checkout.razorpay.com/v1/checkout.js';
        script.onload = () => resolve(true);
        script.onerror = () => resolve(false);
        document.body.appendChild(script);
    });
};

const formatMb = (mb: number) => (mb >= 1024 ? `${(mb / 1024).toFixed(1)} GB` : `${mb} MB`);

const formatCycle = (cycle: string) => cycle.replace('_', ' ').replace(/\b\w/g, (c) => c.toUpperCase());

export default () => {
    const location = useLocation();
    const [categories, setCategories] = useState<PlanCategory[]>([]);
    const [plans, setPlans] = useState<ServicePlan[]>([]);
    const [activeGateway, setActiveGateway] = useState<ActiveGateway | null>(null);
    const [selectedCategory, setSelectedCategory] = useState<string>('');
    const [search, setSearch] = useState<string>('');
    const [loading, setLoading] = useState<boolean>(true);
    const [error, setError] = useState<string | null>(null);
    const [activatingSlug, setActivatingSlug] = useState<string | null>(null);
    const [successMessage, setSuccessMessage] = useState<string | null>(null);
    const [provisionedServerUrl, setProvisionedServerUrl] = useState<string | null>(null);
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
            setActiveGateway(res.active_gateway);

            const selectSlug = new URLSearchParams(location.search).get('select');
            if (selectSlug) {
                const match = res.plans.find((p) => p.slug === selectSlug);
                if (match) {
                    setDetailPlan(match);
                }
            }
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

    const resolveGatewayForPlan = (plan: ServicePlan): string | null => {
        const list = plan.available_gateways || [];
        if (activeGateway && (list.length === 0 || list.includes(activeGateway.key))) {
            return activeGateway.key;
        }
        if (list.length > 0) {
            return list[0];
        }
        return activeGateway?.key || null;
    };

    const handlePurchase = async (plan: ServicePlan) => {
        const gateway = resolveGatewayForPlan(plan);
        if (!gateway) {
            setError('No payment gateway is configured by the administrator.');
            return;
        }

        setActivatingSlug(plan.slug);
        setError(null);
        setSuccessMessage(null);
        setProvisionedServerUrl(null);
        try {
            if (gateway === 'razorpay') {
                const checkout = await createGatewayCheckout(plan.slug, 'razorpay');
                const loaded = await loadRazorpayScript();
                if (!loaded || !checkout.key_id || !checkout.order_id) {
                    setError('Unable to load Razorpay checkout. Please verify Razorpay API keys.');
                    return;
                }

                const RazorpayCtor = (
                    window as unknown as {
                        Razorpay: new (opts: Record<string, unknown>) => { open: () => void };
                    }
                ).Razorpay;

                const rzp = new RazorpayCtor({
                    key: checkout.key_id,
                    amount: checkout.amount_minor,
                    currency: checkout.currency,
                    name: 'Petro-OBSIDRA',
                    description: plan.name,
                    order_id: checkout.order_id,
                    theme: { color: '#7950D8' },
                    handler: async (paymentResp: {
                        razorpay_order_id: string;
                        razorpay_payment_id: string;
                        razorpay_signature: string;
                    }) => {
                        try {
                            const res = await purchasePlanDirect(plan.slug, {
                                gateway: 'razorpay',
                                idempotency_key: `rzp-${paymentResp.razorpay_payment_id}`,
                                razorpay_order_id: paymentResp.razorpay_order_id,
                                razorpay_payment_id: paymentResp.razorpay_payment_id,
                                razorpay_signature: paymentResp.razorpay_signature,
                            });
                            if (res.service?.server?.uuid_short) {
                                setSuccessMessage(
                                    `${res.message} Server "${res.service.server.name}" has been created in your panel.`
                                );
                                setProvisionedServerUrl(`/server/${res.service.server.uuid_short}`);
                            } else {
                                setSuccessMessage(`${res.message} "${plan.name}" is now active in My Plans.`);
                            }
                            setDetailPlan(null);
                        } catch {
                            setError('Payment verification failed. Please contact support.');
                        }
                    },
                });
                rzp.open();
                return;
            }

            if (gateway === 'cashfree') {
                const checkout = await createGatewayCheckout(plan.slug, 'cashfree');
                setSuccessMessage(
                    `Cashfree order created (${checkout.order_id}). Complete payment in Cashfree checkout to activate.`
                );
                setDetailPlan(null);
                return;
            }

            const res = await purchasePlanDirect(plan.slug, {
                gateway,
                idempotency_key: `web-${plan.slug}-${Date.now()}`,
            });
            if (res.service?.server?.uuid_short) {
                setSuccessMessage(`${res.message} Server "${res.service.server.name}" has been created in your panel.`);
                setProvisionedServerUrl(`/server/${res.service.server.uuid_short}`);
            } else {
                setSuccessMessage(`${res.message} "${plan.name}" is now active in My Plans.`);
            }
            setDetailPlan(null);
        } catch (err) {
            const apiMsg = (err as { response?: { data?: { error?: string } } })?.response?.data?.error;
            setError(apiMsg || `Could not open ${gateway.toUpperCase()} checkout for "${plan.name}".`);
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
            <div className={'mb-8 flex flex-col md:flex-row md:items-end md:justify-between gap-6'}>
                <div>
                    <span className={'font-mono text-xs uppercase tracking-widest text-violet-400'}>
                        Pricing &amp; Infrastructure
                    </span>
                    <h1 className={'text-3xl font-header font-semibold text-neutral-100 mt-1.5 tracking-tight'}>
                        Simple plans. <span className={'text-violet-400'}>Powerful infrastructure.</span>
                    </h1>
                    <p className={'text-sm text-neutral-300 mt-2 max-w-2xl'}>
                        {activeGateway
                            ? `Select a plan to purchase directly via ${activeGateway.name}.`
                            : 'Select a plan to activate directly in your OBSIDRA account.'}
                    </p>
                </div>
                <Link
                    to={'/my-plans'}
                    className={
                        'inline-flex items-center gap-2 self-start px-4 py-2 rounded-full bg-obsidian-card border border-obsidian-border text-xs font-medium text-neutral-100 hover:border-violet-500 hover:text-violet-300 transition-colors'
                    }
                >
                    <span>View My Plans</span>
                    <IconArrowRight />
                </Link>
            </div>

            {successMessage && (
                <div
                    className={
                        'mb-6 p-4 rounded-xl bg-emerald-950 border border-emerald-500/40 text-emerald-400 flex items-center justify-between'
                    }
                >
                    <span className={'text-sm'}>{successMessage}</span>
                    <div className={'flex items-center gap-4 ml-4'}>
                        {provisionedServerUrl && (
                            <Link
                                to={provisionedServerUrl}
                                className={'text-xs font-semibold uppercase tracking-wider text-violet-300 underline'}
                            >
                                Open Server
                            </Link>
                        )}
                        <Link
                            to={'/my-plans'}
                            className={'text-xs font-semibold uppercase tracking-wider text-neutral-100 underline'}
                        >
                            Go to My Plans
                        </Link>
                    </div>
                </div>
            )}

            {error && (
                <div className={'mb-6 p-4 rounded-xl bg-red-950/60 border border-red-700/60 text-red-200 text-sm'}>
                    {error}
                </div>
            )}

            <div className={'mb-8 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4'}>
                <div
                    className={
                        'inline-flex flex-wrap items-center gap-1 self-start rounded-full border border-obsidian-border bg-obsidian-card p-1'
                    }
                >
                    <button
                        type={'button'}
                        onClick={() => setSelectedCategory('')}
                        className={`rounded-full px-4 py-1.5 text-xs font-medium transition-all ${
                            selectedCategory === ''
                                ? 'bg-violet-900 text-neutral-100 shadow-[0_0_14px_rgba(168,121,255,0.25)]'
                                : 'text-neutral-300 hover:text-neutral-100'
                        }`}
                    >
                        All Categories
                    </button>
                    {categories.map((cat) => (
                        <button
                            key={cat.id}
                            type={'button'}
                            onClick={() => setSelectedCategory(cat.slug)}
                            className={`rounded-full px-4 py-1.5 text-xs font-medium transition-all ${
                                selectedCategory === cat.slug
                                    ? 'bg-violet-900 text-neutral-100 shadow-[0_0_14px_rgba(168,121,255,0.25)]'
                                    : 'text-neutral-300 hover:text-neutral-100'
                            }`}
                        >
                            {cat.name}
                        </button>
                    ))}
                </div>

                <form onSubmit={handleSearchSubmit} className={'flex items-center gap-2'}>
                    <input
                        type={'text'}
                        value={search}
                        onChange={(e) => setSearch(e.target.value)}
                        placeholder={'Search plans...'}
                        className={
                            'w-full md:w-64 px-4 py-2 rounded-full bg-obsidian-card border border-obsidian-border text-xs text-neutral-100 placeholder-neutral-400 focus:border-violet-500'
                        }
                    />
                    <button
                        type={'submit'}
                        className={
                            'px-3.5 py-2 rounded-full bg-obsidian-card border border-obsidian-border text-xs text-neutral-300 hover:border-violet-500 hover:text-violet-400 transition-colors'
                        }
                    >
                        <IconSearch />
                    </button>
                </form>
            </div>

            {loading ? (
                <Spinner centered />
            ) : plans.length === 0 ? (
                <div className={'obsidian-card rounded-xl p-12 text-center text-neutral-300'}>
                    <IconCube />
                    <p className={'text-sm'}>No active public plans match your current filter.</p>
                </div>
            ) : (
                <div className={'grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 items-stretch'}>
                    {plans.map((plan) => {
                        const gw = resolveGatewayForPlan(plan);
                        return (
                            <article
                                key={plan.id}
                                className={
                                    'obsidian-card rounded-xl p-7 flex flex-col justify-between gap-7 hover:border-violet-500/60 transition-all'
                                }
                            >
                                <div>
                                    <div className={'flex items-center justify-between gap-2 mb-3'}>
                                        <span
                                            className={'font-mono text-2xs uppercase tracking-widest text-neutral-300'}
                                        >
                                            {plan.category?.name || 'Service'}
                                        </span>
                                        <span
                                            className={
                                                'rounded-full px-2.5 py-0.5 text-2xs font-medium bg-violet-900 text-neutral-200 border border-obsidian-outline'
                                            }
                                        >
                                            {formatCycle(plan.billing_cycle)}
                                        </span>
                                    </div>

                                    <h2 className={'text-xl font-header font-semibold text-neutral-100'}>
                                        {plan.name}
                                    </h2>
                                    {plan.description && (
                                        <p className={'text-xs text-neutral-300 mt-2 leading-relaxed'}>
                                            {plan.description}
                                        </p>
                                    )}

                                    <div
                                        className={
                                            'mt-5 pb-5 border-b border-obsidian-border flex items-baseline gap-2'
                                        }
                                    >
                                        <span className={'font-mono text-3xl font-medium text-neutral-100'}>
                                            {plan.formatted_price}
                                        </span>
                                        <span className={'text-xs text-neutral-300'}>
                                            / {formatCycle(plan.billing_cycle)}
                                        </span>
                                    </div>

                                    <div className={'mt-5 space-y-2.5 text-xs text-neutral-300'}>
                                        <div>
                                            <div className={'flex justify-between mb-1'}>
                                                <span>CPU Allocation</span>
                                                <span className={'font-mono text-neutral-100'}>
                                                    {plan.resources.cpu_limit}%
                                                </span>
                                            </div>
                                            <div className={'w-full h-1.5 bg-black rounded-full overflow-hidden'}>
                                                <div
                                                    className={'h-full bg-violet-500 rounded-full'}
                                                    style={{
                                                        width: `${Math.min(
                                                            100,
                                                            (plan.resources.cpu_limit / maxSpecs.cpu) * 100
                                                        )}%`,
                                                    }}
                                                />
                                            </div>
                                        </div>
                                        <div>
                                            <div className={'flex justify-between mb-1'}>
                                                <span>Memory</span>
                                                <span className={'font-mono text-neutral-100'}>
                                                    {formatMb(plan.resources.ram_limit_mb)}
                                                </span>
                                            </div>
                                            <div className={'w-full h-1.5 bg-black rounded-full overflow-hidden'}>
                                                <div
                                                    className={'h-full bg-violet-500 rounded-full'}
                                                    style={{
                                                        width: `${Math.min(
                                                            100,
                                                            (plan.resources.ram_limit_mb / maxSpecs.ram) * 100
                                                        )}%`,
                                                    }}
                                                />
                                            </div>
                                        </div>
                                        <div>
                                            <div className={'flex justify-between mb-1'}>
                                                <span>Storage</span>
                                                <span className={'font-mono text-neutral-100'}>
                                                    {formatMb(plan.resources.storage_limit_mb)}
                                                </span>
                                            </div>
                                            <div className={'w-full h-1.5 bg-black rounded-full overflow-hidden'}>
                                                <div
                                                    className={'h-full bg-violet-500 rounded-full'}
                                                    style={{
                                                        width: `${Math.min(
                                                            100,
                                                            (plan.resources.storage_limit_mb / maxSpecs.disk) * 100
                                                        )}%`,
                                                    }}
                                                />
                                            </div>
                                        </div>
                                        <div
                                            className={
                                                'pt-2 grid grid-cols-2 gap-2 text-2xs text-neutral-300 font-mono'
                                            }
                                        >
                                            <span>BW: {formatMb(plan.resources.bandwidth_limit_mb)}</span>
                                            <span>Servers: {plan.resources.server_limit}</span>
                                            <span>DBs: {plan.resources.database_limit}</span>
                                            <span>Backups: {plan.resources.backup_limit}</span>
                                        </div>
                                    </div>

                                    {(plan.resources.features || []).length > 0 && (
                                        <ul className={'mt-5 pt-5 border-t border-obsidian-border space-y-2.5'}>
                                            {(plan.resources.features || []).map((feat, idx) => (
                                                <li
                                                    key={idx}
                                                    className={'text-xs text-neutral-300 flex items-center gap-2.5'}
                                                >
                                                    <IconCheck />
                                                    <span>{feat}</span>
                                                </li>
                                            ))}
                                        </ul>
                                    )}
                                </div>

                                <div className={'flex items-center gap-2.5'}>
                                    <button
                                        type={'button'}
                                        onClick={() => setDetailPlan(plan)}
                                        className={
                                            'px-4 py-2.5 rounded-lg bg-obsidian-high border border-obsidian-outline text-xs font-medium text-neutral-200 hover:border-violet-400 transition-colors'
                                        }
                                    >
                                        Details
                                    </button>
                                    <button
                                        type={'button'}
                                        disabled={activatingSlug === plan.slug || !gw}
                                        onClick={() => handlePurchase(plan)}
                                        className={
                                            'flex-1 px-4 py-2.5 rounded-lg bg-violet-500 hover:bg-violet-400 disabled:opacity-40 disabled:cursor-not-allowed text-xs font-semibold text-black transition-all shadow-[0_0_20px_rgba(168,121,255,0.28)]'
                                        }
                                    >
                                        {!gw
                                            ? 'No Gateway Configured'
                                            : activatingSlug === plan.slug
                                            ? 'Opening Checkout...'
                                            : gw === 'razorpay'
                                            ? 'Pay with Razorpay'
                                            : gw === 'cashfree'
                                            ? 'Pay with Cashfree'
                                            : 'Activate Plan'}
                                    </button>
                                </div>
                            </article>
                        );
                    })}
                </div>
            )}

            {detailPlan && (
                <div className={'fixed inset-0 z-50 bg-black bg-opacity-80 flex items-center justify-center p-4'}>
                    <div className={'obsidian-card rounded-xl max-w-lg w-full p-6'}>
                        <div className={'flex items-center justify-between border-b border-obsidian-border pb-3 mb-4'}>
                            <h3 className={'text-lg font-header font-semibold text-neutral-100'}>{detailPlan.name}</h3>
                            <button
                                type={'button'}
                                onClick={() => setDetailPlan(null)}
                                className={'text-neutral-300 hover:text-neutral-100'}
                            >
                                <IconTimes />
                            </button>
                        </div>
                        <p className={'text-sm text-neutral-300 mb-4'}>
                            {detailPlan.description || 'No description provided.'}
                        </p>
                        <div
                            className={
                                'grid grid-cols-2 gap-3 text-xs bg-black p-4 rounded-lg border border-obsidian-border mb-5 font-mono'
                            }
                        >
                            <div>
                                Category: <strong className={'text-neutral-100'}>{detailPlan.category?.name}</strong>
                            </div>
                            <div>
                                Cycle:{' '}
                                <strong className={'text-neutral-100'}>{formatCycle(detailPlan.billing_cycle)}</strong>
                            </div>
                            <div>
                                Price: <strong className={'text-violet-400'}>{detailPlan.formatted_price}</strong>
                            </div>
                            <div>
                                CPU: <strong className={'text-neutral-100'}>{detailPlan.resources.cpu_limit}%</strong>
                            </div>
                            <div>
                                RAM:{' '}
                                <strong className={'text-neutral-100'}>
                                    {formatMb(detailPlan.resources.ram_limit_mb)}
                                </strong>
                            </div>
                            <div>
                                Storage:{' '}
                                <strong className={'text-neutral-100'}>
                                    {formatMb(detailPlan.resources.storage_limit_mb)}
                                </strong>
                            </div>
                            <div>
                                Bandwidth:{' '}
                                <strong className={'text-neutral-100'}>
                                    {formatMb(detailPlan.resources.bandwidth_limit_mb)}
                                </strong>
                            </div>
                            <div>
                                Servers:{' '}
                                <strong className={'text-neutral-100'}>{detailPlan.resources.server_limit}</strong>
                            </div>
                            <div>
                                Databases:{' '}
                                <strong className={'text-neutral-100'}>{detailPlan.resources.database_limit}</strong>
                            </div>
                            <div>
                                Backups:{' '}
                                <strong className={'text-neutral-100'}>{detailPlan.resources.backup_limit}</strong>
                            </div>
                        </div>
                        <div className={'flex justify-end gap-2.5'}>
                            <button
                                type={'button'}
                                onClick={() => setDetailPlan(null)}
                                className={
                                    'px-4 py-2 rounded-lg bg-obsidian-high border border-obsidian-outline text-xs text-neutral-200'
                                }
                            >
                                Close
                            </button>
                            <button
                                type={'button'}
                                disabled={activatingSlug === detailPlan.slug || !resolveGatewayForPlan(detailPlan)}
                                onClick={() => handlePurchase(detailPlan)}
                                className={
                                    'px-4 py-2 rounded-lg bg-violet-500 hover:bg-violet-400 disabled:opacity-40 text-xs font-semibold text-black'
                                }
                            >
                                {activatingSlug === detailPlan.slug ? 'Opening Checkout...' : 'Proceed to Payment'}
                            </button>
                        </div>
                    </div>
                </div>
            )}
        </PageContentBlock>
    );
};
