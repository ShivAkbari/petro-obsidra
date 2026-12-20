import React, { useEffect, useState } from 'react';
import { Link } from 'react-router-dom';
import PageContentBlock from '@/components/elements/PageContentBlock';
import Spinner from '@/components/elements/Spinner';
import { CustomerService, getMyPlans } from '@/api/plans/getPlans';

const IconLayers = () => (
    <svg
        className={'w-8 h-8 mx-auto mb-3 text-violet-400'}
        viewBox={'0 0 24 24'}
        fill={'none'}
        stroke={'currentColor'}
        strokeWidth={'1.8'}
    >
        <path strokeLinecap={'round'} strokeLinejoin={'round'} d={'m12 2 10 5-10 5L2 7l10-5z'} />
        <path strokeLinecap={'round'} strokeLinejoin={'round'} d={'m2 17 10 5 10-5M2 12l10 5 10-5'} />
    </svg>
);
const IconTimes = () => (
    <svg className={'w-4 h-4'} viewBox={'0 0 24 24'} fill={'none'} stroke={'currentColor'} strokeWidth={'2'}>
        <path strokeLinecap={'round'} strokeLinejoin={'round'} d={'M18 6 6 18M6 6l12 12'} />
    </svg>
);

const formatMb = (mb: number) => (mb >= 1024 ? `${(mb / 1024).toFixed(1)} GB` : `${mb} MB`);

const formatCycle = (cycle: string) => cycle.replace('_', ' ').replace(/\b\w/g, (c) => c.toUpperCase());

export default () => {
    const [services, setServices] = useState<CustomerService[]>([]);
    const [loading, setLoading] = useState<boolean>(true);
    const [error, setError] = useState<string | null>(null);
    const [selectedService, setSelectedService] = useState<CustomerService | null>(null);

    useEffect(() => {
        let mounted = true;
        getMyPlans()
            .then((data) => {
                if (mounted) setServices(data);
            })
            .catch(() => {
                if (mounted) setError('Unable to load your activated plans.');
            })
            .finally(() => {
                if (mounted) setLoading(false);
            });

        return () => {
            mounted = false;
        };
    }, []);

    return (
        <PageContentBlock title={'My Plans'}>
            <div className={'mb-8 flex flex-col md:flex-row md:items-end md:justify-between gap-4'}>
                <div>
                    <span className={'font-mono text-xs uppercase tracking-widest text-violet-400'}>
                        Customer Subscriptions
                    </span>
                    <h1 className={'text-3xl font-header font-semibold text-neutral-100 mt-1.5 tracking-tight'}>
                        My <span className={'text-violet-400'}>Plans</span>
                    </h1>
                    <p className={'text-sm text-neutral-300 mt-2'}>
                        Active and historical service plans linked to your OBSIDRA account.
                    </p>
                </div>
                <Link
                    to={'/plans'}
                    className={
                        'inline-flex items-center self-start px-5 py-2.5 rounded-lg bg-violet-500 hover:bg-violet-400 text-xs font-semibold text-black transition-all shadow-[0_0_20px_rgba(168,121,255,0.28)]'
                    }
                >
                    Browse Plans
                </Link>
            </div>

            {error && (
                <div className={'mb-6 p-4 rounded-xl bg-red-950/60 border border-red-700/60 text-red-200 text-sm'}>
                    {error}
                </div>
            )}

            {loading ? (
                <Spinner centered />
            ) : services.length === 0 ? (
                <div className={'obsidian-card rounded-xl p-12 text-center text-neutral-300'}>
                    <IconLayers />
                    <p className={'text-sm mb-5'}>You have not activated any plans yet.</p>
                    <Link
                        to={'/plans'}
                        className={
                            'inline-block px-5 py-2.5 rounded-lg bg-violet-500 hover:bg-violet-400 text-xs font-semibold text-black'
                        }
                    >
                        Explore Available Plans
                    </Link>
                </div>
            ) : (
                <div className={'grid grid-cols-1 md:grid-cols-2 gap-5'}>
                    {services.map((svc) => (
                        <article
                            key={svc.service_uuid}
                            className={
                                'obsidian-card rounded-xl p-6 flex flex-col justify-between hover:border-violet-500/60 transition-all'
                            }
                        >
                            <div>
                                <div className={'flex items-center justify-between gap-2 mb-3'}>
                                    <span className={'font-mono text-2xs uppercase tracking-widest text-violet-400'}>
                                        {svc.category?.name || 'Service'}
                                    </span>
                                    <span
                                        className={`rounded-full text-2xs px-2.5 py-0.5 font-mono font-medium ${
                                            svc.status === 'active'
                                                ? 'bg-emerald-950 text-emerald-400 border border-emerald-500/40'
                                                : 'bg-obsidian-high text-neutral-300 border border-obsidian-border'
                                        }`}
                                    >
                                        {svc.status.toUpperCase()}
                                    </span>
                                </div>

                                <h2 className={'text-xl font-header font-semibold text-neutral-100'}>
                                    {svc.plan_name}
                                </h2>

                                <div className={'mt-4 grid grid-cols-2 gap-2.5 text-xs text-neutral-300'}>
                                    <div>
                                        Activated:{' '}
                                        <span className={'font-mono text-neutral-100'}>
                                            {new Date(svc.activated_at).toLocaleDateString()}
                                        </span>
                                    </div>
                                    <div>
                                        Expires:{' '}
                                        <span className={'font-mono text-neutral-100'}>
                                            {svc.expires_at
                                                ? new Date(svc.expires_at).toLocaleDateString()
                                                : 'Never (One-time)'}
                                        </span>
                                    </div>
                                    <div>
                                        Cycle:{' '}
                                        <span className={'text-neutral-100'}>{formatCycle(svc.billing_cycle)}</span>
                                    </div>
                                    <div>
                                        Provisioning:{' '}
                                        <span className={'font-mono text-neutral-100'}>{svc.provisioning_status}</span>
                                    </div>
                                </div>

                                <div
                                    className={
                                        'mt-4 pt-4 border-t border-obsidian-border grid grid-cols-3 gap-2 text-xs font-mono text-neutral-300'
                                    }
                                >
                                    <div>
                                        CPU:{' '}
                                        <span className={'text-neutral-100'}>{svc.resource_limits.cpu_limit}%</span>
                                    </div>
                                    <div>
                                        RAM:{' '}
                                        <span className={'text-neutral-100'}>
                                            {formatMb(svc.resource_limits.ram_limit_mb)}
                                        </span>
                                    </div>
                                    <div>
                                        Disk:{' '}
                                        <span className={'text-neutral-100'}>
                                            {formatMb(svc.resource_limits.storage_limit_mb)}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div className={'mt-5 flex items-center justify-end gap-2.5'}>
                                {svc.server?.uuid_short && (
                                    <Link
                                        to={`/server/${svc.server.uuid_short}`}
                                        className={
                                            'px-4 py-2 rounded-lg bg-violet-500 hover:bg-violet-400 text-xs font-semibold text-black transition-all'
                                        }
                                    >
                                        Open Server
                                    </Link>
                                )}
                                <button
                                    type={'button'}
                                    onClick={() => setSelectedService(svc)}
                                    className={
                                        'px-4 py-2 rounded-lg bg-obsidian-high border border-obsidian-outline text-xs font-medium text-neutral-200 hover:border-violet-400 transition-colors'
                                    }
                                >
                                    View Plan Details
                                </button>
                            </div>
                        </article>
                    ))}
                </div>
            )}

            {selectedService && (
                <div className={'fixed inset-0 z-50 bg-black bg-opacity-80 flex items-center justify-center p-4'}>
                    <div className={'obsidian-card rounded-xl max-w-lg w-full p-6'}>
                        <div className={'flex items-center justify-between border-b border-obsidian-border pb-3 mb-4'}>
                            <h3 className={'text-lg font-header font-semibold text-neutral-100'}>
                                {selectedService.plan_name}
                            </h3>
                            <button
                                type={'button'}
                                onClick={() => setSelectedService(null)}
                                className={'text-neutral-300 hover:text-neutral-100'}
                            >
                                <IconTimes />
                            </button>
                        </div>

                        <div
                            className={
                                'grid grid-cols-2 gap-3 text-xs bg-black p-4 rounded-lg border border-obsidian-border mb-5 font-mono'
                            }
                        >
                            <div>
                                Service ID: <code className={'text-violet-400'}>{selectedService.service_uuid}</code>
                            </div>
                            <div>
                                Status:{' '}
                                <strong className={'text-neutral-100'}>{selectedService.status.toUpperCase()}</strong>
                            </div>
                            <div>
                                Category:{' '}
                                <strong className={'text-neutral-100'}>{selectedService.category?.name}</strong>
                            </div>
                            <div>
                                Cycle:{' '}
                                <strong className={'text-neutral-100'}>
                                    {formatCycle(selectedService.billing_cycle)}
                                </strong>
                            </div>
                            <div>
                                CPU:{' '}
                                <strong className={'text-neutral-100'}>
                                    {selectedService.resource_limits.cpu_limit}%
                                </strong>
                            </div>
                            <div>
                                RAM:{' '}
                                <strong className={'text-neutral-100'}>
                                    {formatMb(selectedService.resource_limits.ram_limit_mb)}
                                </strong>
                            </div>
                            <div>
                                Storage:{' '}
                                <strong className={'text-neutral-100'}>
                                    {formatMb(selectedService.resource_limits.storage_limit_mb)}
                                </strong>
                            </div>
                            <div>
                                Bandwidth:{' '}
                                <strong className={'text-neutral-100'}>
                                    {formatMb(selectedService.resource_limits.bandwidth_limit_mb)}
                                </strong>
                            </div>
                            <div>
                                Databases:{' '}
                                <strong className={'text-neutral-100'}>
                                    {selectedService.resource_limits.database_limit}
                                </strong>
                            </div>
                            <div>
                                Backups:{' '}
                                <strong className={'text-neutral-100'}>
                                    {selectedService.resource_limits.backup_limit}
                                </strong>
                            </div>
                            <div>
                                Servers:{' '}
                                <strong className={'text-neutral-100'}>
                                    {selectedService.resource_limits.server_limit}
                                </strong>
                            </div>
                            <div>
                                Mode:{' '}
                                <strong className={'text-neutral-100'}>
                                    {selectedService.purchase?.payment_method || '-'}
                                </strong>
                            </div>
                        </div>

                        <div className={'flex justify-end'}>
                            <button
                                type={'button'}
                                onClick={() => setSelectedService(null)}
                                className={
                                    'px-4 py-2 rounded-lg bg-obsidian-high border border-obsidian-outline text-xs text-neutral-200'
                                }
                            >
                                Close
                            </button>
                        </div>
                    </div>
                </div>
            )}
        </PageContentBlock>
    );
};
