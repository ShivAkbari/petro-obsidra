import React, { useEffect, useMemo, useState } from 'react';
import { Server } from '@/api/server/getServer';
import getServers from '@/api/getServers';
import { CustomerService, getMyPlans } from '@/api/plans/getPlans';
import ServerRow from '@/components/dashboard/ServerRow';
import PageContentBlock from '@/components/elements/PageContentBlock';
import { ObsidraCard, ObsidraPageTransition, ObsidraSkeleton } from '@/components/elements/Motion';
import useFlash from '@/plugins/useFlash';
import { useStoreState } from 'easy-peasy';
import { usePersistedState } from '@/plugins/usePersistedState';
import Switch from '@/components/elements/Switch';
import tw from 'twin.macro';
import useSWR from 'swr';
import { PaginatedResult } from '@/api/http';
import Pagination from '@/components/elements/Pagination';
import { Link, useLocation } from 'react-router-dom';
import { bytesToString, mbToBytes } from '@/lib/formatters';

export default () => {
    const { search } = useLocation();
    const defaultPage = Number(new URLSearchParams(search).get('page') || '1');

    const [page, setPage] = useState(!isNaN(defaultPage) && defaultPage > 0 ? defaultPage : 1);
    const { clearFlashes, clearAndAddHttpError } = useFlash();
    const user = useStoreState((state) => state.user.data!);
    const [showOnlyAdmin, setShowOnlyAdmin] = usePersistedState(`${user.uuid}:show_all_servers`, false);

    const { data: servers, error } = useSWR<PaginatedResult<Server>>(
        ['/api/client/servers', showOnlyAdmin && user.rootAdmin, page],
        () => getServers({ page, type: showOnlyAdmin && user.rootAdmin ? 'admin' : undefined })
    );

    const { data: services } = useSWR<CustomerService[]>('/api/client/my-plans', () => getMyPlans());

    useEffect(() => {
        if (!servers) return;
        if (servers.pagination.currentPage > 1 && !servers.items.length) {
            setPage(1);
        }
    }, [servers?.pagination.currentPage]);

    useEffect(() => {
        window.history.replaceState(null, document.title, `/${page <= 1 ? '' : `?page=${page}`}`);
    }, [page]);

    useEffect(() => {
        if (error) clearAndAddHttpError({ key: 'dashboard', error });
        if (!error) clearFlashes('dashboard');
    }, [error]);

    const summary = useMemo(() => {
        const items = servers?.items || [];
        const totalRamMb = items.reduce((acc, s) => acc + (s.limits.memory || 0), 0);
        const totalDiskMb = items.reduce((acc, s) => acc + (s.limits.disk || 0), 0);
        const activeServices = (services || []).filter((s) => s.status === 'active');
        const attentionNeeded = (services || []).filter((s) => s.provisioning_status === 'failed');

        return {
            serverCount: servers?.pagination.total ?? items.length,
            activeServiceCount: activeServices.length,
            ramAllocated: totalRamMb > 0 ? bytesToString(mbToBytes(totalRamMb)) : '0 MB',
            diskAllocated: totalDiskMb > 0 ? bytesToString(mbToBytes(totalDiskMb)) : '0 MB',
            recentServices: (services || []).slice(0, 4),
            attentionNeeded,
        };
    }, [servers, services]);

    return (
        <PageContentBlock title={'Dashboard'} showFlashKey={'dashboard'}>
            <ObsidraPageTransition>
                {/* Welcome & Quick Actions Header */}
                <div
                    css={tw`rounded-2xl p-6 mb-6 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4`}
                    style={{ backgroundColor: 'var(--obs-bg-card, #161616)', border: '1px solid var(--obs-border, #262626)' }}
                >
                    <div>
                        <div css={tw`flex items-center gap-2 mb-2`}>
                            <span
                                css={tw`inline-flex items-center gap-2 px-3 py-1 rounded-full text-[11px] font-mono text-neutral-300`}
                                style={{ backgroundColor: 'var(--obs-bg-secondary, #0E0F0F)', border: '1px solid var(--obs-border, #262626)' }}
                            >
                                <span css={tw`w-1.5 h-1.5 rounded-full`} style={{ backgroundColor: '#42D6A0' }} />
                                OBSIDRA CONTROL PLANE
                            </span>
                            {user.rootAdmin && (
                                <span
                                    css={tw`px-2.5 py-1 rounded-full text-[11px] font-mono`}
                                    style={{ backgroundColor: 'var(--obs-bg-secondary, #0E0F0F)', border: '1px solid var(--obs-border, #262626)', color: 'var(--obs-accent-highlight, #BCC8DA)' }}
                                >
                                    ADMIN
                                </span>
                            )}
                        </div>
                        <h1 css={tw`text-2xl font-bold text-gray-100 tracking-tight`}>
                            Welcome back, {user.username}
                        </h1>
                        <p css={tw`text-sm text-neutral-400 mt-1`}>
                            Manage your active servers, compute allocations, and billing plans from one workspace.
                        </p>
                    </div>
                    <div css={tw`flex flex-wrap gap-2.5`}>
                        <Link
                            to={'/plans'}
                            css={tw`px-4 py-2 rounded-full text-xs font-semibold text-black transition-opacity hover:opacity-90`}
                            style={{ backgroundColor: 'var(--obs-accent-highlight, #BCC8DA)' }}
                        >
                            + Deploy Plan
                        </Link>
                        <Link
                            to={'/my-plans'}
                            css={tw`px-4 py-2 rounded-full text-xs font-medium text-neutral-200`}
                            style={{ backgroundColor: 'var(--obs-bg-secondary, #0E0F0F)', border: '1px solid var(--obs-border, #262626)' }}
                        >
                            My Plans &amp; Billing
                        </Link>
                        <Link
                            to={'/account/api'}
                            css={tw`px-4 py-2 rounded-full text-xs font-medium text-neutral-200`}
                            style={{ backgroundColor: 'var(--obs-bg-secondary, #0E0F0F)', border: '1px solid var(--obs-border, #262626)' }}
                        >
                            API Credentials
                        </Link>
                    </div>
                </div>

                {/* Account & Resource Overview Cards */}
                <div css={tw`grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6`}>
                    <ObsidraCard css={tw`p-5`}>
                        <p css={tw`text-[11px] uppercase tracking-wider text-neutral-400`}>Active Servers</p>
                        <p css={tw`text-2xl font-bold text-gray-100 mt-1.5 font-mono`}>{summary.serverCount}</p>
                        <p css={tw`text-xs text-neutral-500 mt-1`}>Connected via Wings</p>
                    </ObsidraCard>
                    <ObsidraCard css={tw`p-5`}>
                        <p css={tw`text-[11px] uppercase tracking-wider text-neutral-400`}>Active Plans</p>
                        <p css={tw`text-2xl font-bold mt-1.5 font-mono`} style={{ color: '#42D6A0' }}>
                            {summary.activeServiceCount}
                        </p>
                        <p css={tw`text-xs text-neutral-500 mt-1`}>Verified subscriptions</p>
                    </ObsidraCard>
                    <ObsidraCard css={tw`p-5`}>
                        <p css={tw`text-[11px] uppercase tracking-wider text-neutral-400`}>Allocated RAM</p>
                        <p css={tw`text-2xl font-bold text-gray-100 mt-1.5 font-mono`}>{summary.ramAllocated}</p>
                        <p css={tw`text-xs text-neutral-500 mt-1`}>Across listed instances</p>
                    </ObsidraCard>
                    <ObsidraCard css={tw`p-5`}>
                        <p css={tw`text-[11px] uppercase tracking-wider text-neutral-400`}>Allocated Storage</p>
                        <p css={tw`text-2xl font-bold text-gray-100 mt-1.5 font-mono`}>{summary.diskAllocated}</p>
                        <p css={tw`text-xs text-neutral-500 mt-1`}>NVMe block capacity</p>
                    </ObsidraCard>
                </div>

                {/* Notifications / Provisioning Alerts */}
                {summary.attentionNeeded.length > 0 && (
                    <div
                        css={tw`rounded-2xl p-4 mb-6 text-xs text-yellow-200 flex items-center justify-between gap-4`}
                        style={{ backgroundColor: '#1C160C', border: '1px solid #4A3716' }}
                    >
                        <span>
                            {summary.attentionNeeded.length} service(s) reported a provisioning warning. Check My Plans for details.
                        </span>
                        <Link to={'/my-plans'} css={tw`underline font-semibold`}>
                            View Services
                        </Link>
                    </div>
                )}

                {/* Main Grid: Servers + Recent Orders & Quick Actions */}
                <div css={tw`grid grid-cols-1 xl:grid-cols-12 gap-6`}>
                    <div css={tw`xl:col-span-8`}>
                        <div css={tw`flex items-center justify-between mb-3`}>
                            <h2 css={tw`text-sm font-semibold uppercase tracking-wider text-neutral-300`}>
                                Your Infrastructure
                            </h2>
                            {user.rootAdmin && (
                                <div css={tw`flex items-center`}>
                                    <p css={tw`uppercase text-[11px] text-neutral-400 mr-2`}>
                                        {showOnlyAdmin ? "Others' servers" : 'Your servers'}
                                    </p>
                                    <Switch
                                        name={'show_all_servers'}
                                        defaultChecked={showOnlyAdmin}
                                        onChange={() => setShowOnlyAdmin((s) => !s)}
                                    />
                                </div>
                            )}
                        </div>

                        {!servers ? (
                            <div css={tw`space-y-3`}>
                                <ObsidraSkeleton height={'h-20'} />
                                <ObsidraSkeleton height={'h-20'} />
                                <ObsidraSkeleton height={'h-20'} />
                            </div>
                        ) : (
                            <Pagination data={servers} onPageSelect={setPage}>
                                {({ items }) =>
                                    items.length > 0 ? (
                                        <div css={tw`space-y-3`}>
                                            {items.map((server) => (
                                                <ServerRow key={server.uuid} server={server} />
                                            ))}
                                        </div>
                                    ) : (
                                        <div
                                            css={tw`rounded-2xl p-10 text-center`}
                                            style={{ backgroundColor: 'var(--obs-bg-card, #161616)', border: '1px solid var(--obs-border, #262626)' }}
                                        >
                                            <p css={tw`text-sm text-neutral-200 font-medium`}>
                                                {showOnlyAdmin
                                                    ? 'There are no other servers to display.'
                                                    : 'No servers are provisioned on your account yet.'}
                                            </p>
                                            <p css={tw`text-xs text-neutral-500 mt-1 mb-4`}>
                                                Deploy a hosting plan to spin up an instance automatically.
                                            </p>
                                            <Link
                                                to={'/plans'}
                                                css={tw`inline-block px-4 py-2 rounded-full text-xs font-semibold text-black`}
                                                style={{ backgroundColor: 'var(--obs-accent-highlight, #BCC8DA)' }}
                                            >
                                                Browse Plans
                                            </Link>
                                        </div>
                                    )
                                }
                            </Pagination>
                        )}
                    </div>

                    <div css={tw`xl:col-span-4 space-y-5`}>
                        {/* Recent Orders / Services */}
                        <div
                            css={tw`rounded-2xl p-5`}
                            style={{ backgroundColor: 'var(--obs-bg-card, #161616)', border: '1px solid var(--obs-border, #262626)' }}
                        >
                            <div css={tw`flex items-center justify-between mb-4`}>
                                <h2 css={tw`text-sm font-semibold uppercase tracking-wider text-neutral-300`}>
                                    Recent Orders &amp; Plans
                                </h2>
                                <Link to={'/my-plans'} css={tw`text-xs text-neutral-400 hover:text-neutral-200`}>
                                    All &rarr;
                                </Link>
                            </div>
                            {!services ? (
                                <div css={tw`space-y-2`}>
                                    <ObsidraSkeleton height={'h-14'} />
                                    <ObsidraSkeleton height={'h-14'} />
                                </div>
                            ) : summary.recentServices.length === 0 ? (
                                <p css={tw`text-xs text-neutral-500`}>No active orders yet.</p>
                            ) : (
                                <div css={tw`space-y-2.5`}>
                                    {summary.recentServices.map((svc) => (
                                        <div
                                            key={svc.service_uuid}
                                            css={tw`rounded-xl p-3 flex items-center justify-between gap-2`}
                                            style={{ backgroundColor: 'var(--obs-bg-secondary, #0E0F0F)', border: '1px solid var(--obs-border, #262626)' }}
                                        >
                                            <div css={tw`min-w-0`}>
                                                <p css={tw`text-xs font-semibold text-neutral-200 truncate`}>{svc.plan_name}</p>
                                                <p css={tw`text-[11px] text-neutral-500 font-mono`}>
                                                    {svc.billing_cycle} &middot; {svc.purchase?.payment_method || 'direct'}
                                                </p>
                                            </div>
                                            <span
                                                css={tw`px-2 py-0.5 rounded-full text-[10px] font-mono uppercase`}
                                                style={{
                                                    backgroundColor: 'var(--obs-bg-card, #161616)',
                                                    border: '1px solid var(--obs-border, #262626)',
                                                    color: svc.status === 'active' ? '#42D6A0' : 'var(--obs-accent-highlight, #BCC8DA)',
                                                }}
                                            >
                                                {svc.status}
                                            </span>
                                        </div>
                                    ))}
                                </div>
                            )}
                        </div>

                        {/* Account Summary */}
                        <div
                            css={tw`rounded-2xl p-5`}
                            style={{ backgroundColor: 'var(--obs-bg-card, #161616)', border: '1px solid var(--obs-border, #262626)' }}
                        >
                            <h2 css={tw`text-sm font-semibold uppercase tracking-wider text-neutral-300 mb-3`}>
                                Account Overview
                            </h2>
                            <div css={tw`space-y-2 text-xs`}>
                                <div css={tw`flex justify-between`}>
                                    <span css={tw`text-neutral-500`}>Email</span>
                                    <span css={tw`text-neutral-200 font-mono`}>{user.email}</span>
                                </div>
                                <div css={tw`flex justify-between`}>
                                    <span css={tw`text-neutral-500`}>2FA Protection</span>
                                    <span css={tw`font-mono`} style={{ color: user.useTotp ? '#42D6A0' : '#E9B96E' }}>
                                        {user.useTotp ? 'Enabled' : 'Disabled'}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </ObsidraPageTransition>
        </PageContentBlock>
    );
};
