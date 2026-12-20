import React, { useEffect, useState } from 'react';
import { useObsidraTheme } from '@/state/ObsidraThemeContext';
import tw from 'twin.macro';

export default () => {
    const { theme, templates, switching, loadTemplates, switchTemplate } = useObsidraTheme();
    const [notice, setNotice] = useState<string | null>(null);

    useEffect(() => {
        if (!templates.length) {
            loadTemplates().catch(() => undefined);
        }
    }, []);

    const handleSelect = async (key: string, name: string) => {
        setNotice(null);
        await switchTemplate(key);
        setNotice(`Active platform & storefront template switched to ${name}.`);
    };

    return (
        <div
            css={tw`mt-8 p-6`}
            style={{
                backgroundColor: 'var(--obs-bg-card, #161616)',
                border: '1px solid var(--obs-border, #262626)',
                borderRadius: 'var(--obs-card-radius, 18px)',
            }}
        >
            <div css={tw`flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-5`}>
                <div>
                    <h2 css={tw`text-lg font-semibold`} style={{ color: 'var(--obs-text-primary, #CBD5E1)' }}>
                        Platform &amp; Storefront Template
                    </h2>
                    <p css={tw`text-xs mt-1`} style={{ color: 'var(--obs-text-muted, #71767D)' }}>
                        Choose a template to style your entire hosting panel, navigation, dashboard, and public storefront.
                    </p>
                </div>
                <span
                    css={tw`px-3 py-1 rounded-full text-xs font-mono`}
                    style={{
                        backgroundColor: 'var(--obs-bg-secondary, #0E0F0F)',
                        border: '1px solid var(--obs-border, #262626)',
                        color: 'var(--obs-accent-highlight, #BCC8DA)',
                    }}
                >
                    Active: {theme.name}
                </span>
            </div>

            {notice && (
                <div
                    css={tw`mb-4 px-4 py-2.5 rounded-xl text-xs`}
                    style={{
                        backgroundColor: 'var(--obs-bg-secondary, #0E0F0F)',
                        border: '1px solid #42D6A0',
                        color: '#42D6A0',
                    }}
                >
                    {notice}
                </div>
            )}

            <div css={tw`grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4`}>
                {templates.map((tpl) => {
                    const active = theme.key === tpl.key;
                    const dt = tpl.design_tokens || {};
                    return (
                        <div
                            key={tpl.key}
                            css={tw`p-4 flex flex-col justify-between gap-3 transition-all duration-150`}
                            style={{
                                backgroundColor: 'var(--obs-bg-secondary, #0E0F0F)',
                                border: active
                                    ? '1px solid var(--obs-accent-highlight, #BCC8DA)'
                                    : '1px solid var(--obs-border, #262626)',
                                borderRadius: 'var(--obs-card-radius, 16px)',
                            }}
                        >
                            <div>
                                <div
                                    css={tw`h-10 rounded-lg mb-3 px-3 flex items-center justify-between`}
                                    style={{
                                        backgroundColor: dt.bg_primary || '#020202',
                                        border: `1px solid ${dt.border_color || '#262626'}`,
                                    }}
                                >
                                    <span css={tw`text-xs font-semibold`} style={{ color: dt.text_primary || '#fff' }}>
                                        {tpl.category}
                                    </span>
                                    <span
                                        css={tw`w-3 h-3 rounded-full`}
                                        style={{ backgroundColor: dt.accent_highlight || dt.accent_primary || '#BCC8DA' }}
                                    />
                                </div>
                                <p css={tw`text-sm font-semibold`} style={{ color: 'var(--obs-text-primary, #CBD5E1)' }}>
                                    {tpl.name}
                                </p>
                                <p css={tw`text-xs mt-1`} style={{ color: 'var(--obs-text-muted, #71767D)' }}>
                                    {tpl.tagline}
                                </p>
                            </div>
                            <button
                                type={'button'}
                                disabled={switching || active}
                                onClick={() => handleSelect(tpl.key, tpl.name)}
                                css={tw`w-full py-2 px-3 text-xs font-semibold transition-opacity`}
                                style={{
                                    borderRadius: 'var(--obs-btn-radius, 14px)',
                                    backgroundColor: active
                                        ? 'var(--obs-bg-card, #161616)'
                                        : 'var(--obs-accent-highlight, #BCC8DA)',
                                    color: active ? '#42D6A0' : '#030305',
                                    border: active ? '1px solid #42D6A0' : 'none',
                                    opacity: switching ? 0.6 : 1,
                                    cursor: active ? 'default' : 'pointer',
                                }}
                            >
                                {active ? 'Active Template' : switching ? 'Applying...' : 'Apply Template'}
                            </button>
                        </div>
                    );
                })}
            </div>
        </div>
    );
};
