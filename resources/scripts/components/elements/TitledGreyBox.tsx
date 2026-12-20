import React, { memo } from 'react';
import { FontAwesomeIcon } from '@fortawesome/react-fontawesome';
import { IconProp } from '@fortawesome/fontawesome-svg-core';
import tw from 'twin.macro';
import isEqual from 'react-fast-compare';

interface Props {
    icon?: IconProp;
    title: string | React.ReactNode;
    className?: string;
    children: React.ReactNode;
}

const TitledGreyBox = ({ icon, title, children, className }: Props) => (
    <div
        css={tw`overflow-hidden`}
        className={className}
        style={{
            backgroundColor: 'var(--obs-bg-card, #161616)',
            border: '1px solid var(--obs-border, #262626)',
            borderRadius: 'var(--obs-card-radius, 18px)',
        }}
    >
        <div
            css={tw`px-4 py-3`}
            style={{
                backgroundColor: 'var(--obs-bg-secondary, #0E0F0F)',
                borderBottom: '1px solid var(--obs-border, #262626)',
            }}
        >
            {typeof title === 'string' ? (
                <p css={tw`text-xs font-semibold uppercase tracking-wider`} style={{ color: 'var(--obs-text-primary, #CBD5E1)' }}>
                    {icon && <FontAwesomeIcon icon={icon} css={tw`mr-2`} style={{ color: 'var(--obs-text-muted, #71767D)' }} />}
                    {title}
                </p>
            ) : (
                title
            )}
        </div>
        <div css={tw`p-4`}>{children}</div>
    </div>
);

export default memo(TitledGreyBox, isEqual);
