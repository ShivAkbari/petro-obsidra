import * as React from 'react';
import { useState } from 'react';
import { Link, NavLink } from 'react-router-dom';
import { FontAwesomeIcon } from '@fortawesome/react-fontawesome';
import { faCogs, faCube, faGlobe, faLayerGroup, faPalette, faReceipt, faSignOutAlt } from '@fortawesome/free-solid-svg-icons';
import { useStoreState } from 'easy-peasy';
import { ApplicationStore } from '@/state';
import { useObsidraTheme } from '@/state/ObsidraThemeContext';
import SearchContainer from '@/components/dashboard/search/SearchContainer';
import tw from 'twin.macro';
import styled from 'styled-components/macro';
import http from '@/api/http';
import SpinnerOverlay from '@/components/elements/SpinnerOverlay';
import Tooltip from '@/components/elements/tooltip/Tooltip';
import Avatar from '@/components/Avatar';

const RightNavigation = styled.div<{ $pill?: boolean }>`
    gap: ${(props) => (props.$pill ? '4px' : '0')};
    ${(props) =>
        props.$pill
            ? `
        background-color: var(--obs-bg-card, #161616);
        border: 1px solid var(--obs-border, #262626);
        border-radius: 999px;
        padding: 4px 6px;
        height: 44px;
    `
            : `height: 100%;`}

    & > a,
    & > button,
    & > .navigation-link {
        ${tw`flex items-center no-underline cursor-pointer transition-all duration-150`};
        color: var(--obs-text-muted, #71767D);
        padding: ${(props) => (props.$pill ? '0 14px' : '0 20px')};
        height: ${(props) => (props.$pill ? '34px' : '100%')};
        border-radius: ${(props) => (props.$pill ? '999px' : '0')};

        &:active,
        &:hover {
            color: var(--obs-text-primary, #CBD5E1);
            background-color: var(--obs-bg-secondary, #0E0F0F);
        }

        &:active,
        &:hover,
        &.active {
            color: var(--obs-text-primary, #CBD5E1);
            ${(props) =>
                props.$pill
                    ? 'border: 1px solid var(--obs-accent-highlight, #BCC8DA);'
                    : 'box-shadow: inset 0 -2px var(--obs-accent-highlight, #BCC8DA);'}
        }
    }
`;

export default () => {
    const name = useStoreState((state: ApplicationStore) => state.settings.data!.name);
    const rootAdmin = useStoreState((state: ApplicationStore) => state.user.data!.rootAdmin);
    const { theme } = useObsidraTheme();
    const [isLoggingOut, setIsLoggingOut] = useState(false);

    const isPill = theme?.header_config?.nav_style === 'pill';
    const brandName = theme?.branding?.brand_name || name || 'PETRO-OBSIDRA';

    const onTriggerLogout = () => {
        setIsLoggingOut(true);
        http.post('/auth/logout').finally(() => {
            // @ts-expect-error this is valid
            window.location = '/';
        });
    };

    return (
        <div
            className={'w-full overflow-x-auto'}
            style={{
                backgroundColor: isPill ? 'var(--obs-bg-primary, #020202)' : 'var(--obs-bg-secondary, #0E0F0F)',
                borderBottom: '1px solid var(--obs-border, #262626)',
            }}
        >
            <SpinnerOverlay visible={isLoggingOut} />
            <div className={'mx-auto w-full flex items-center h-[4.25rem] max-w-[1240px] px-3'}>
                <div id={'logo'} className={'flex-1 flex items-center gap-3'}>
                    <Link
                        to={'/'}
                        className={
                            'inline-flex items-center gap-2.5 text-base font-semibold tracking-wider uppercase px-2 no-underline transition-colors duration-150'
                        }
                        style={{ color: 'var(--obs-text-primary, #CBD5E1)' }}
                    >
                        <span
                            className={'inline-block w-2.5 h-2.5 rounded-full'}
                            style={{
                                backgroundColor: 'var(--obs-accent-highlight, #BCC8DA)',
                                boxShadow: '0 0 12px var(--obs-accent-highlight, #BCC8DA)',
                            }}
                        />
                        <span>{brandName}</span>
                    </Link>
                    {theme?.header_config?.region_badge && (
                        <span
                            className={'hidden md:inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-mono'}
                            style={{
                                backgroundColor: 'var(--obs-bg-card, #161616)',
                                border: '1px solid var(--obs-border, #262626)',
                                color: 'var(--obs-text-muted, #71767D)',
                            }}
                        >
                            <span className={'w-1.5 h-1.5 rounded-full'} style={{ backgroundColor: '#42D6A0' }} />
                            {theme.header_config.region_badge}
                        </span>
                    )}
                </div>
                <RightNavigation $pill={isPill} className={'flex items-center justify-center'}>
                    <SearchContainer />
                    <Tooltip placement={'bottom'} content={'Dashboard'}>
                        <NavLink to={'/'} exact>
                            <FontAwesomeIcon icon={faLayerGroup} />
                        </NavLink>
                    </Tooltip>
                    <Tooltip placement={'bottom'} content={'Plans'}>
                        <NavLink to={'/plans'}>
                            <FontAwesomeIcon icon={faCube} />
                        </NavLink>
                    </Tooltip>
                    <Tooltip placement={'bottom'} content={'My Plans'}>
                        <NavLink to={'/my-plans'}>
                            <FontAwesomeIcon icon={faReceipt} />
                        </NavLink>
                    </Tooltip>
                    <Tooltip placement={'bottom'} content={'Storefront'}>
                        <a href={'/store'} rel={'noreferrer'}>
                            <FontAwesomeIcon icon={faGlobe} />
                        </a>
                    </Tooltip>
                    <Tooltip placement={'bottom'} content={'Appearance & Templates'}>
                        <NavLink to={'/account'}>
                            <FontAwesomeIcon icon={faPalette} />
                        </NavLink>
                    </Tooltip>
                    {rootAdmin && (
                        <Tooltip placement={'bottom'} content={'Admin'}>
                            <a href={'/admin'} rel={'noreferrer'}>
                                <FontAwesomeIcon icon={faCogs} />
                            </a>
                        </Tooltip>
                    )}
                    <Tooltip placement={'bottom'} content={'Account Settings'}>
                        <NavLink to={'/account'}>
                            <span className={'flex items-center w-5 h-5'}>
                                <Avatar.User />
                            </span>
                        </NavLink>
                    </Tooltip>
                    <Tooltip placement={'bottom'} content={'Sign Out'}>
                        <button onClick={onTriggerLogout}>
                            <FontAwesomeIcon icon={faSignOutAlt} />
                        </button>
                    </Tooltip>
                </RightNavigation>
            </div>
        </div>
    );
};
