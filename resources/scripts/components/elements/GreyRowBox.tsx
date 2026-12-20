import styled from 'styled-components/macro';
import tw from 'twin.macro';

export default styled.div<{ $hoverable?: boolean }>`
    ${tw`flex no-underline text-neutral-200 items-center p-4 transition-colors duration-150 overflow-hidden`};
    background-color: #161616;
    border: 1px solid #262626;
    border-radius: 16px;

    ${(props) =>
        props.$hoverable !== false &&
        `
        &:hover {
            border-color: #BCC8DA;
            background-color: #1A1B1E;
        }
    `};

    & .icon {
        ${tw`rounded-xl w-12 h-12 flex items-center justify-center p-3`};
        background-color: #0E0F0F;
        border: 1px solid #262626;
    }
`;
