import tw from 'twin.macro';
import { createGlobalStyle } from 'styled-components/macro';

export default createGlobalStyle`
    body {
        ${tw`font-sans antialiased`};
        background-color: var(--obs-bg-primary, #020202);
        color: var(--obs-text-primary, #CBD5E1);
        font-family: var(--obs-font-family, Inter, system-ui, sans-serif);
        letter-spacing: 0.01em;
    }

    .obsidian-card {
        background-color: var(--obs-bg-card, #161616);
        border: 1px solid var(--obs-border, #262626);
        border-radius: var(--obs-card-radius, 18px);
        box-shadow: 0 12px 32px rgba(0, 0, 0, 0.25);
    }

    .obsidian-card:hover {
        border-color: var(--obs-accent-highlight, #BCC8DA);
    }

    h1, h2, h3, h4, h5, h6 {
        ${tw`font-medium tracking-normal`};
        font-family: var(--obs-heading-font, var(--obs-font-family, Inter, system-ui, sans-serif));
    }

    p {
        color: var(--obs-text-primary, #CBD5E1);
        ${tw`leading-snug font-sans`};
    }

    form {
        ${tw`m-0`};
    }

    textarea, select, input, button, button:focus, button:focus-visible {
        ${tw`outline-none`};
    }

    input[type=number]::-webkit-outer-spin-button,
    input[type=number]::-webkit-inner-spin-button {
        -webkit-appearance: none !important;
        margin: 0;
    }

    input[type=number] {
        -moz-appearance: textfield !important;
    }

    /* Scroll Bar Style */
    ::-webkit-scrollbar {
        background: none;
        width: 16px;
        height: 16px;
    }

    ::-webkit-scrollbar-thumb {
        border: solid 0 rgb(0 0 0 / 0%);
        border-right-width: 4px;
        border-left-width: 4px;
        -webkit-border-radius: 9px 4px;
        -webkit-box-shadow: inset 0 0 0 1px hsl(211, 10%, 53%), inset 0 0 0 4px hsl(209deg 18% 30%);
    }

    ::-webkit-scrollbar-track-piece {
        margin: 4px 0;
    }

    ::-webkit-scrollbar-thumb:horizontal {
        border-right-width: 0;
        border-left-width: 0;
        border-top-width: 4px;
        border-bottom-width: 4px;
        -webkit-border-radius: 4px 9px;
    }

    ::-webkit-scrollbar-corner {
        background: transparent;
    }
`;
