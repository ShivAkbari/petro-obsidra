import React, { forwardRef } from 'react';
import { Form } from 'formik';
import styled from 'styled-components/macro';
import { breakpoint } from '@/theme';
import FlashMessageRender from '@/components/FlashMessageRender';
import tw from 'twin.macro';

type Props = React.DetailedHTMLProps<React.FormHTMLAttributes<HTMLFormElement>, HTMLFormElement> & {
    title?: string;
};

const Container = styled.div`
    ${breakpoint('sm')`
        ${tw`w-4/5 mx-auto`}
    `};

    ${breakpoint('md')`
        ${tw`p-8`}
    `};

    ${breakpoint('xl')`
        ${tw`w-full`}
        max-width: 460px;
    `};
`;

export default forwardRef<HTMLFormElement, Props>(({ title, ...props }, ref) => (
    <Container>
        <div css={tw`text-center mb-6`}>
            <div css={tw`inline-flex items-center gap-2.5 px-3.5 py-1.5 rounded-full bg-obsidian-card border border-obsidian-border mb-4`}>
                <span
                    css={tw`inline-block w-2 h-2 rounded-full bg-violet-400`}
                    style={{ boxShadow: '0 0 12px rgba(168, 121, 255, 0.9)' }}
                />
                <span css={tw`font-mono text-2xs uppercase tracking-widest text-neutral-200`}>
                    Petro-OBSIDRA
                </span>
            </div>
            {title && (
                <h2 css={tw`text-2xl md:text-3xl text-center text-neutral-100 font-semibold tracking-tight`}>
                    {title}
                </h2>
            )}
            <p css={tw`text-xs text-neutral-300 mt-1.5`}>
                Sign in to manage your OBSIDRA infrastructure &amp; plans.
            </p>
        </div>

        <FlashMessageRender css={tw`mb-3 px-1`} />

        <Form {...props} ref={ref}>
            <div className={'obsidian-card rounded-xl p-6 md:p-7 mx-1'}>
                <div css={tw`w-full`}>{props.children}</div>
            </div>
        </Form>

        <p css={tw`text-center text-neutral-400 text-xs mt-6 font-mono`}>
            &copy; {new Date().getFullYear()} PETRO-OBSIDRA &middot; OBSIDRA Ecosystem
        </p>
    </Container>
));
