import styled from 'styled-components/macro';
import tw from 'twin.macro';

const SubNavigation = styled.div`
    ${tw`w-full overflow-x-auto`};
    background-color: var(--obs-bg-secondary, #0E0F0F);
    border-bottom: 1px solid var(--obs-border, #262626);

    & > div {
        ${tw`flex items-center text-sm mx-auto px-2`};
        max-width: 1240px;

        & > a,
        & > div {
            ${tw`inline-block py-3 px-4 no-underline whitespace-nowrap transition-all duration-150`};
            color: var(--obs-text-muted, #71767D);

            &:not(:first-of-type) {
                ${tw`ml-2`};
            }

            &:hover {
                color: var(--obs-text-primary, #CBD5E1);
            }

            &:active,
            &.active {
                color: var(--obs-text-primary, #CBD5E1);
                box-shadow: inset 0 -2px var(--obs-accent-highlight, #BCC8DA);
            }
        }
    }
`;

export default SubNavigation;
