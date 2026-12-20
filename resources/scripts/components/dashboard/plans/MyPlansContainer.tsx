import React, { useEffect, useState } from 'react';
import { Link } from 'react-router-dom';
import { FontAwesomeIcon } from '@fortawesome/react-fontawesome';
import { faLayerGroup, faTimes } from '@fortawesome/free-solid-svg-icons';
import PageContentBlock from '@/components/elements/PageContentBlock';
import Spinner from '@/components/elements/Spinner';
import { CustomerService, getMyPlans } from '@/api/plans/getPlans';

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
            <div className={'mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4'}>
                <div>
                    <h1 className={'text-2xl font-header font-semibold text-neutral-100'}>My Plans</h1>
                    <p className={'text-sm text-neutral-400 mt-1'}>
                        Active and historical service plans linked to your account.
                    </p>
                </div>
                <Link
                    to={'/plans'}
                    className={'inline-flex items-center px-4 py-2 rounded bg-emerald-700 hover:bg-emerald-600 text-xs font-semibold uppercase tracking-wider text-white transition-colors'}
                >
                    Browse Plans
                </Link>
            </div>

            {error && (
                <div className={'mb-6 p-4 rounded bg-red-950 border border-red-800 text-red-200 text-sm'}>
                    {error}
                </div>
            )}

            {loading ? (
                <Spinner centered />
            ) : services.length === 0 ? (
                <div className={'bg-neutral-900 border border-neutral-700 rounded p-10 text-center text-neutral-400'}>
                    <FontAwesomeIcon icon={faLayerGroup} className={'text-3xl mb-3 text-neutral-500'} />
                    <p className={'text-sm mb-4'}>You have not activated any plans yet.</p>
                    <Link
                        to={'/plans'}
                        className={'inline-block px-4 py-2 rounded bg-emerald-700 hover:bg-emerald-600 text-xs font-semibold text-white'}
                    >
                        Explore Available Plans
                    </Link>
                </div>
            ) : (
                <div className={'grid grid-cols-1 md:grid-cols-2 gap-4'}>
                    {services.map((svc) => (
                        <div
                            key={svc.service_uuid}
                            className={'bg-neutral-900 border border-neutral-700 rounded p-5 flex flex-col justify-between'}
                        >
                            <div>
                                <div className={'flex items-center justify-between gap-2 mb-2'}>
                                    <span className={'text-xs uppercase tracking-wider text-emerald-400 font-semibold'}>
                                        {svc.category?.name || 'Service'}
                                    </span>
                                    <span
                                        className={`text-xs px-2 py-0.5 rounded font-medium ${
                                            svc.status === 'active'
                                                ? 'bg-emerald-950 text-emerald-300 border border-emerald-700'
                                                : 'bg-neutral-800 text-neutral-400 border border-neutral-700'
                                        }`}
                                    >
                                        {svc.status.toUpperCase()}
                                    </span>
                                </div>

                                <h2 className={'text-lg font-header font-semibold text-neutral-100'}>{svc.plan_name}</h2>

                                <div className={'mt-3 grid grid-cols-2 gap-2 text-xs text-neutral-400'}>
                                    <div>
                                        Activated:{' '}
                                        <span className={'text-neutral-200'}>
                                            {new Date(svc.activated_at).toLocaleDateString()}
                                        </span>
                                    </div>
                                    <div>
                                        Expires:{' '}
                                        <span className={'text-neutral-200'}>
                                            {svc.expires_at
                                                ? new Date(svc.expires_at).toLocaleDateString()
                                                : 'Never (One-time)'}
                                        </span>
                                    </div>
                                    <div>
                                        Cycle: <span className={'text-neutral-200'}>{formatCycle(svc.billing_cycle)}</span>
                                    </div>
                                    <div>
                                        Provisioning: <span className={'text-neutral-200'}>{svc.provisioning_status}</span>
                                    </div>
                                </div>

                                <div className={'mt-4 pt-3 border-t border-neutral-800 grid grid-cols-3 gap-2 text-xs text-neutral-300'}>
                                    <div>CPU: {svc.resource_limits.cpu_limit}%</div>
                                    <div>RAM: {formatMb(svc.resource_limits.ram_limit_mb)}</div>
                                    <div>Disk: {formatMb(svc.resource_limits.storage_limit_mb)}</div>
                                </div>
                            </div>

                            <div className={'mt-4 flex justify-end'}>
                                <button
                                    type={'button'}
                                    onClick={() => setSelectedService(svc)}
                                    className={'px-3 py-1.5 rounded bg-neutral-800 border border-neutral-700 text-xs text-neutral-200 hover:border-emerald-500'}
                                >
                                    View Plan Details
                                </button>
                            </div>
                        </div>
                    ))}
                </div>
            )}

            {selectedService && (
                <div className={'fixed inset-0 z-50 bg-black bg-opacity-75 flex items-center justify-center p-4'}>
                    <div className={'bg-neutral-900 border border-neutral-700 rounded max-w-lg w-full p-6'}>
                        <div className={'flex items-center justify-between border-b border-neutral-800 pb-3 mb-4'}>
                            <h3 className={'text-lg font-header font-semibold text-neutral-100'}>
                                {selectedService.plan_name}
                            </h3>
                            <button
                                type={'button'}
                                onClick={() => setSelectedService(null)}
                                className={'text-neutral-400 hover:text-neutral-200'}
                            >
                                <FontAwesomeIcon icon={faTimes} />
                            </button>
                        </div>

                        <div className={'grid grid-cols-2 gap-3 text-xs bg-black p-4 rounded border border-neutral-800 mb-4'}>
                            <div>Service ID: <code className={'text-emerald-400'}>{selectedService.service_uuid}</code></div>
                            <div>Status: <strong>{selectedService.status.toUpperCase()}</strong></div>
                            <div>Category: <strong>{selectedService.category?.name}</strong></div>
                            <div>Billing Cycle: <strong>{formatCycle(selectedService.billing_cycle)}</strong></div>
                            <div>CPU: <strong>{selectedService.resource_limits.cpu_limit}%</strong></div>
                            <div>RAM: <strong>{formatMb(selectedService.resource_limits.ram_limit_mb)}</strong></div>
                            <div>Storage: <strong>{formatMb(selectedService.resource_limits.storage_limit_mb)}</strong></div>
                            <div>Bandwidth: <strong>{formatMb(selectedService.resource_limits.bandwidth_limit_mb)}</strong></div>
                            <div>Databases: <strong>{selectedService.resource_limits.database_limit}</strong></div>
                            <div>Backups: <strong>{selectedService.resource_limits.backup_limit}</strong></div>
                            <div>Servers: <strong>{selectedService.resource_limits.server_limit}</strong></div>
                            <div>Activation Mode: <strong>{selectedService.purchase?.payment_method || '-'}</strong></div>
                        </div>

                        <div className={'flex justify-end'}>
                            <button
                                type={'button'}
                                onClick={() => setSelectedService(null)}
                                className={'px-4 py-2 rounded bg-neutral-800 text-xs text-neutral-200'}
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
