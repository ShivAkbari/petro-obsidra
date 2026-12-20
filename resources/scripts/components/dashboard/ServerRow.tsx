import React, { memo, useEffect, useRef, useState } from 'react';
import { FontAwesomeIcon } from '@fortawesome/react-fontawesome';
import { faEthernet, faHdd, faMemory, faMicrochip, faServer } from '@fortawesome/free-solid-svg-icons';
import { Link } from 'react-router-dom';
import { Server } from '@/api/server/getServer';
import getServerResourceUsage, { ServerPowerState, ServerStats } from '@/api/server/getServerResourceUsage';
import { bytesToString, ip, mbToBytes } from '@/lib/formatters';
import tw from 'twin.macro';
import Spinner from '@/components/elements/Spinner';
import styled from 'styled-components/macro';
import isEqual from 'react-fast-compare';

const isAlarmState = (current: number, limit: number): boolean => limit > 0 && current / (limit * 1024 * 1024) >= 0.9;

const Icon = memo(
    styled(FontAwesomeIcon)<{ $alarm: boolean }>`
        ${(props) => (props.$alarm ? tw`text-red-400` : tw`text-neutral-400`)};
    `,
    isEqual
);

const ServerCardLink = styled(Link)<{ $status: ServerPowerState | undefined }>`
    display: grid;
    grid-template-columns: repeat(12, minmax(0, 1fr));
    gap: 1rem;
    align-items: center;
    padding: 1.15rem 1.35rem;
    background-color: var(--obs-bg-card, #161616);
    border: 1px solid var(--obs-border, #262626);
    border-radius: var(--obs-card-radius, 18px);
    transition: border-color 0.18s ease, transform 0.18s ease, background-color 0.18s ease;
    position: relative;
    text-decoration: none;

    &:hover {
        border-color: #bcc8da;
        background-color: #1a1b1e;
        transform: translateY(-1px);
    }

    @media (prefers-reduced-motion: reduce) {
        transition: none;
        &:hover {
            transform: none;
        }
    }
`;

type Timer = ReturnType<typeof setInterval>;

export default ({ server, className }: { server: Server; className?: string }) => {
    const interval = useRef<Timer>(null) as React.MutableRefObject<Timer>;
    const [isSuspended, setIsSuspended] = useState(server.status === 'suspended');
    const [stats, setStats] = useState<ServerStats | null>(null);

    const getStats = () =>
        getServerResourceUsage(server.uuid)
            .then((data) => setStats(data))
            .catch((error) => console.error(error));

    useEffect(() => {
        setIsSuspended(stats?.isSuspended || server.status === 'suspended');
    }, [stats?.isSuspended, server.status]);

    useEffect(() => {
        if (isSuspended) return;

        getStats().then(() => {
            interval.current = setInterval(() => getStats(), 30000);
        });

        return () => {
            interval.current && clearInterval(interval.current);
        };
    }, [isSuspended]);

    const alarms = { cpu: false, memory: false, disk: false };
    if (stats) {
        alarms.cpu = server.limits.cpu === 0 ? false : stats.cpuUsagePercent >= server.limits.cpu * 0.9;
        alarms.memory = isAlarmState(stats.memoryUsageInBytes, server.limits.memory);
        alarms.disk = server.limits.disk === 0 ? false : isAlarmState(stats.diskUsageInBytes, server.limits.disk);
    }

    const diskLimit = server.limits.disk !== 0 ? bytesToString(mbToBytes(server.limits.disk)) : 'Unlimited';
    const memoryLimit = server.limits.memory !== 0 ? bytesToString(mbToBytes(server.limits.memory)) : 'Unlimited';
    const cpuLimit = server.limits.cpu !== 0 ? `${server.limits.cpu}%` : 'Unlimited';

    const statusColor =
        isSuspended
            ? '#EF4444'
            : stats?.status === 'running'
            ? '#42D6A0'
            : stats?.status === 'starting' || stats?.status === 'stopping'
            ? '#E9B96E'
            : '#71767D';

    const statusLabel = isSuspended
        ? 'Suspended'
        : stats?.status
        ? stats.status.charAt(0).toUpperCase() + stats.status.slice(1)
        : 'Checking';

    return (
        <ServerCardLink to={`/server/${server.id}`} className={className} $status={stats?.status}>
            <div css={tw`flex items-center col-span-12 sm:col-span-5 lg:col-span-5 min-w-0`}>
                <div
                    css={tw`w-10 h-10 rounded-xl flex items-center justify-center mr-3.5 flex-shrink-0`}
                    style={{ backgroundColor: 'var(--obs-bg-secondary, #0E0F0F)', border: '1px solid var(--obs-border, #262626)' }}
                >
                    <FontAwesomeIcon icon={faServer} style={{ color: 'var(--obs-accent-highlight, #BCC8DA)' }} />
                </div>
                <div css={tw`min-w-0`}>
                    <div css={tw`flex items-center gap-2`}>
                        <p css={tw`text-base font-semibold text-gray-100 truncate`}>{server.name}</p>
                        <span
                            css={tw`inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full text-[11px] font-medium`}
                            style={{
                                backgroundColor: 'var(--obs-bg-secondary, #0E0F0F)',
                                border: '1px solid var(--obs-border, #262626)',
                                color: statusColor,
                            }}
                        >
                            <span
                                css={tw`w-1.5 h-1.5 rounded-full`}
                                style={{ backgroundColor: statusColor }}
                            />
                            {statusLabel}
                        </span>
                    </div>
                    {!!server.description && (
                        <p css={tw`text-xs text-neutral-400 truncate mt-0.5`}>{server.description}</p>
                    )}
                </div>
            </div>

            <div css={tw`hidden lg:flex lg:col-span-3 items-center`}>
                <div
                    css={tw`inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-mono text-neutral-300`}
                    style={{ backgroundColor: 'var(--obs-bg-secondary, #0E0F0F)', border: '1px solid var(--obs-border, #262626)' }}
                >
                    <FontAwesomeIcon icon={faEthernet} css={tw`text-neutral-500`} />
                    <span>
                        {server.allocations
                            .filter((alloc) => alloc.isDefault)
                            .map((allocation) => (
                                <React.Fragment key={allocation.ip + allocation.port.toString()}>
                                    {allocation.alias || ip(allocation.ip)}:{allocation.port}
                                </React.Fragment>
                            ))}
                    </span>
                </div>
            </div>

            <div css={tw`hidden col-span-7 lg:col-span-4 sm:flex items-center justify-end gap-5`}>
                {!stats || isSuspended ? (
                    isSuspended ? (
                        <span css={tw`bg-red-500/20 border border-red-500/40 rounded-full px-3 py-1 text-red-300 text-xs`}>
                            {server.status === 'suspended' ? 'Suspended' : 'Connection Error'}
                        </span>
                    ) : server.isTransferring || server.status ? (
                        <span css={tw`bg-neutral-800 rounded-full px-3 py-1 text-neutral-300 text-xs`}>
                            {server.isTransferring
                                ? 'Transferring'
                                : server.status === 'installing'
                                ? 'Installing'
                                : 'Restoring'}
                        </span>
                    ) : (
                        <Spinner size={'small'} />
                    )
                ) : (
                    <>
                        <div css={tw`text-right`}>
                            <div css={tw`flex items-center justify-end gap-1.5 text-xs text-neutral-200 font-mono`}>
                                <Icon icon={faMicrochip} $alarm={alarms.cpu} />
                                <span>{stats.cpuUsagePercent.toFixed(1)}%</span>
                            </div>
                            <p css={tw`text-[11px] text-neutral-500 mt-0.5`}>of {cpuLimit}</p>
                        </div>
                        <div css={tw`text-right`}>
                            <div css={tw`flex items-center justify-end gap-1.5 text-xs text-neutral-200 font-mono`}>
                                <Icon icon={faMemory} $alarm={alarms.memory} />
                                <span>{bytesToString(stats.memoryUsageInBytes)}</span>
                            </div>
                            <p css={tw`text-[11px] text-neutral-500 mt-0.5`}>of {memoryLimit}</p>
                        </div>
                        <div css={tw`text-right`}>
                            <div css={tw`flex items-center justify-end gap-1.5 text-xs text-neutral-200 font-mono`}>
                                <Icon icon={faHdd} $alarm={alarms.disk} />
                                <span>{bytesToString(stats.diskUsageInBytes)}</span>
                            </div>
                            <p css={tw`text-[11px] text-neutral-500 mt-0.5`}>of {diskLimit}</p>
                        </div>
                    </>
                )}
            </div>
        </ServerCardLink>
    );
};
