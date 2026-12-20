import styled from 'styled-components/macro';
import tw from 'twin.macro';

export default styled.div<{ $hoverable?: boolean }>`
    ${tw`flex no-underline items-center p-4 transition-colors duration-150 overflow-hidden`};
    color: var(--obs-text-primary, #CBD5E1);
    background-color: var(--obs-bg-card, #161616);
    border: 1px solid var(--obs-border, #262626);
    border-radius: var(--obs-card-radius, 16px);

    ${(props) =>
        props.$hoverable !== false &&
        `
        &:hover {
            border-color: var(--obs-accent-highlight, #BCC8DA);
        }
    `};

    & .icon {
        ${tw`rounded-xl w-12 h-12 flex items-center justify-center p-3`};
        background-color: var(--obs-bg-secondary, #0E0F0F);
        border: 1px solid var(--obs-border, #262626);
    }
`;
