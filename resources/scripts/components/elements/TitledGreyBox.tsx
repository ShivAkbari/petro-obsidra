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
        style={{ backgroundColor: '#161616', border: '1px solid #262626', borderRadius: '18px' }}
    >
        <div
            css={tw`px-4 py-3`}
            style={{ backgroundColor: '#0E0F0F', borderBottom: '1px solid #262626' }}
        >
            {typeof title === 'string' ? (
                <p css={tw`text-xs font-semibold uppercase tracking-wider text-neutral-200`}>
                    {icon && <FontAwesomeIcon icon={icon} css={tw`mr-2 text-neutral-400`} />}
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
