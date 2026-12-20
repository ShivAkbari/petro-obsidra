import React, { createContext, useContext, useEffect, useState } from 'react';
import http from '@/api/http';

export interface ObsidraThemeTokens {
    bg_primary?: string;
    bg_secondary?: string;
    bg_card?: string;
    border_color?: string;
    text_primary?: string;
    text_muted?: string;
    accent_primary?: string;
    accent_highlight?: string;
    button_radius?: string;
    card_radius?: string;
    font_family?: string;
    heading_font?: string;
    bg_treatment?: string;
}

export interface ObsidraThemePayload {
    key: string;
    name: string;
    design_tokens: ObsidraThemeTokens;
    header_config: {
        nav_style?: 'pill' | 'classic' | string;
        region_badge?: string;
        [key: string]: unknown;
    };
    footer_config?: Record<string, unknown>;
    branding?: {
        brand_name?: string;
        logo_url?: string | null;
        [key: string]: unknown;
    };
}

export interface CustomerTemplateOption {
    key: string;
    name: string;
    category: string;
    tagline: string;
    description: string;
    highlights: string[];
    design_tokens: ObsidraThemeTokens;
    header_config: ObsidraThemePayload['header_config'];
}

interface ThemeContextValue {
    theme: ObsidraThemePayload;
    templates: CustomerTemplateOption[];
    switching: boolean;
    loadTemplates: () => Promise<void>;
    switchTemplate: (key: string) => Promise<void>;
}

const DEFAULT_THEME: ObsidraThemePayload = {
    key: 'cloud-hosting',
    name: 'Cloud Hosting',
    design_tokens: {
        bg_primary: '#020202',
        bg_secondary: '#0E0F0F',
        bg_card: '#161616',
        border_color: '#262626',
        text_primary: '#CBD5E1',
        text_muted: '#71767D',
        accent_primary: '#7950D8',
        accent_highlight: '#BCC8DA',
        button_radius: '14px',
        card_radius: '18px',
        font_family: 'Inter, system-ui, sans-serif',
        heading_font: 'Inter, system-ui, sans-serif',
    },
    header_config: { nav_style: 'pill' },
};

export const applyCssVariables = (theme: ObsidraThemePayload): void => {
    if (typeof document === 'undefined') return;
    const t = theme.design_tokens || {};
    const root = document.documentElement;
    root.style.setProperty('--obs-bg-primary', t.bg_primary || '#020202');
    root.style.setProperty('--obs-bg-secondary', t.bg_secondary || '#0E0F0F');
    root.style.setProperty('--obs-bg-card', t.bg_card || '#161616');
    root.style.setProperty('--obs-border', t.border_color || '#262626');
    root.style.setProperty('--obs-text-primary', t.text_primary || '#CBD5E1');
    root.style.setProperty('--obs-text-muted', t.text_muted || '#71767D');
    root.style.setProperty('--obs-accent-primary', t.accent_primary || '#7950D8');
    root.style.setProperty('--obs-accent-highlight', t.accent_highlight || '#BCC8DA');
    root.style.setProperty('--obs-btn-radius', t.button_radius || '14px');
    root.style.setProperty('--obs-card-radius', t.card_radius || '18px');
    root.style.setProperty('--obs-font-family', t.font_family || 'Inter, system-ui, sans-serif');
    root.style.setProperty('--obs-heading-font', t.heading_font || t.font_family || 'Inter, system-ui, sans-serif');
    (window as unknown as { ObsidraTheme?: ObsidraThemePayload }).ObsidraTheme = theme;
};

const ObsidraThemeContext = createContext<ThemeContextValue>({
    theme: DEFAULT_THEME,
    templates: [],
    switching: false,
    loadTemplates: async () => undefined,
    switchTemplate: async () => undefined,
});

export const ObsidraThemeProvider: React.FC<{ children: React.ReactNode }> = ({ children }) => {
    const initial =
        (typeof window !== 'undefined' &&
            (window as unknown as { ObsidraTheme?: ObsidraThemePayload }).ObsidraTheme) ||
        DEFAULT_THEME;

    const [theme, setTheme] = useState<ObsidraThemePayload>(initial);
    const [templates, setTemplates] = useState<CustomerTemplateOption[]>([]);
    const [switching, setSwitching] = useState(false);

    useEffect(() => {
        applyCssVariables(theme);
    }, [theme]);

    const loadTemplates = async () => {
        const { data } = await http.get('/api/client/theme');
        if (data?.active_theme) {
            setTheme(data.active_theme);
        }
        if (Array.isArray(data?.templates)) {
            setTemplates(data.templates);
        }
    };

    const switchTemplate = async (key: string) => {
        setSwitching(true);
        try {
            const { data } = await http.put('/api/client/theme', { template_key: key });
            if (data?.active_theme) {
                setTheme(data.active_theme);
            }
        } finally {
            setSwitching(false);
        }
    };

    return (
        <ObsidraThemeContext.Provider value={{ theme, templates, switching, loadTemplates, switchTemplate }}>
            {children}
        </ObsidraThemeContext.Provider>
    );
};

export const useObsidraTheme = () => useContext(ObsidraThemeContext);
