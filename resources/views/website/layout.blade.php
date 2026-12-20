<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $page->seo_title ?: $page->title }} | {{ $theme->branding['brand_name'] ?? 'OBSIDRA' }}</title>
    @if(!empty($page->seo_description))
        <meta name="description" content="{{ $page->seo_description }}">
    @endif
    <link rel="icon" href="{{ $theme->branding['favicon_url'] ?? '/favicons/favicon.ico' }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&family=Space+Grotesk:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @php
        $t = $theme->design_tokens ?? [];
        $h = $theme->header_config ?? [];
        $f = $theme->footer_config ?? [];
        $b = $theme->branding ?? [];
        $navStyle = $h['nav_style'] ?? 'classic';
        $bgTreatment = $t['bg_treatment'] ?? 'none';
    @endphp
    <style>
        :root {
            --bg-primary: {{ $t['bg_primary'] ?? '#030305' }};
            --bg-secondary: {{ $t['bg_secondary'] ?? '#08080D' }};
            --bg-card: {{ $t['bg_card'] ?? '#0B0B12' }};
            --border-color: {{ $t['border_color'] ?? '#242333' }};
            --text-primary: {{ $t['text_primary'] ?? '#F5F3FA' }};
            --text-muted: {{ $t['text_muted'] ?? '#92909F' }};
            --accent-primary: {{ $t['accent_primary'] ?? '#7950D8' }};
            --accent-highlight: {{ $t['accent_highlight'] ?? '#A879FF' }};
            --btn-radius: {{ $t['button_radius'] ?? '10px' }};
            --card-radius: {{ $t['card_radius'] ?? '14px' }};
            --font-family: {{ $t['font_family'] ?? 'Inter, system-ui, sans-serif' }};
            --heading-font: {{ $t['heading_font'] ?? ($t['font_family'] ?? 'Inter, system-ui, sans-serif') }};
            --font-mono: 'JetBrains Mono', ui-monospace, monospace;
        }
        * { box-sizing: border-box; }
        html, body {
            margin: 0;
            padding: 0;
            background: var(--bg-primary);
            color: var(--text-primary);
            font-family: var(--font-family);
            -webkit-font-smoothing: antialiased;
            @if($bgTreatment === 'grid')
                background-image: linear-gradient(to right, rgba(255,255,255,0.03) 1px, transparent 1px), linear-gradient(to bottom, rgba(255,255,255,0.03) 1px, transparent 1px);
                background-size: 44px 44px;
            @elseif($bgTreatment === 'radial')
                background-image: radial-gradient(circle at 50% 0%, rgba(168,121,255,0.14), transparent 55%);
            @elseif($bgTreatment === 'mesh')
                background-image: radial-gradient(at 20% 10%, rgba(59,130,246,0.12), transparent 45%), radial-gradient(at 80% 0%, rgba(168,121,255,0.12), transparent 45%);
            @endif
        }
        h1, h2, h3, .ws-h1 { font-family: var(--heading-font); }
        a { color: inherit; text-decoration: none; }
        .wrap { max-width: 1240px; margin: 0 auto; padding: 0 24px; }
        .ws-pill-badge {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 5px 12px; border-radius: 999px;
            border: 1px solid var(--border-color); background: var(--bg-secondary);
            font-size: 11px; font-weight: 600; color: var(--text-muted); letter-spacing: 0.04em;
        }
        .ws-dot-pulse {
            width: 7px; height: 7px; border-radius: 999px; background: #42D6A0;
            box-shadow: 0 0 8px #42D6A0;
        }
        .ws-mono-chip {
            display: inline-flex; align-items: center;
            padding: 3px 9px; border-radius: 8px;
            border: 1px solid var(--border-color); background: var(--bg-secondary);
            font-family: var(--font-mono); font-size: 11px; color: var(--accent-highlight);
        }
        .nav-pill-ul {
            display: flex; align-items: center; gap: 4px; list-style: none; margin: 0; padding: 4px;
            border-radius: 999px; border: 1px solid var(--border-color); background: var(--bg-card);
        }
        .nav-pill-ul a {
            display: inline-flex; align-items: center; padding: 7px 14px; border-radius: 999px;
            font-size: 13px; color: var(--text-muted); transition: color 0.15s, background 0.15s;
        }
        .nav-pill-ul a:hover { color: var(--text-primary); background: var(--bg-secondary); }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation: none !important; transition: none !important; }
        }
        .site-header {
            background: var(--bg-secondary);
            border-bottom: 1px solid var(--border-color);
            {{ !empty($h['sticky']) ? 'position: sticky; top: 0; z-index: 40;' : '' }}
        }
        .header-inner {
            display: flex; align-items: center; justify-content: space-between;
            height: 68px; gap: 20px;
        }
        .brand {
            display: inline-flex; align-items: center; gap: 10px;
            font-weight: 700; font-size: 16px; letter-spacing: 0.08em; text-transform: uppercase;
        }
        .brand-dot {
            width: 10px; height: 10px; border-radius: 999px;
            background: var(--accent-highlight);
            box-shadow: 0 0 12px var(--accent-highlight);
        }
        .nav-links { display: flex; align-items: center; gap: 24px; font-size: 14px; color: var(--text-muted); }
        .nav-links a:hover { color: var(--text-primary); }
        .header-actions { display: flex; align-items: center; gap: 12px; }
        .btn-outline {
            padding: 8px 16px; border-radius: var(--btn-radius);
            border: 1px solid var(--border-color); background: var(--bg-card);
            font-size: 13px; font-weight: 500; color: var(--text-primary);
        }
        .btn-outline:hover { border-color: var(--accent-highlight); }
        .btn-primary {
            position: relative; overflow: hidden;
            padding: 9px 18px; border-radius: var(--btn-radius);
            background: var(--accent-primary); color: #FFFFFF;
            font-size: 13px; font-weight: 600; border: none; cursor: pointer;
            box-shadow: 0 0 18px rgba(168, 121, 255, 0.28), 0 0 36px rgba(121, 80, 216, 0.14);
            animation: obsidraButtonGlow 2.8s ease-in-out infinite;
        }
        .btn-primary::after {
            content: ""; position: absolute; inset: 0; width: 45%;
            background: linear-gradient(90deg, transparent 0%, rgba(255, 255, 255, 0.35) 50%, transparent 100%);
            animation: obsidraButtonShine 3.2s ease-in-out infinite;
            pointer-events: none;
        }
        .btn-primary:hover { background: var(--accent-highlight); }
        @keyframes obsidraButtonGlow {
            0%, 100% { box-shadow: 0 0 18px rgba(168, 121, 255, 0.28), 0 0 36px rgba(121, 80, 216, 0.14); }
            50% { box-shadow: 0 0 28px rgba(168, 121, 255, 0.58), 0 0 54px rgba(121, 80, 216, 0.28); }
        }
        @keyframes obsidraButtonShine {
            0% { transform: translateX(-140%) skewX(-20deg); }
            45%, 100% { transform: translateX(220%) skewX(-20deg); }
        }
        .card {
            background: var(--bg-card); border: 1px solid var(--border-color);
            border-radius: var(--card-radius); padding: 28px;
            transition: border-color 0.2s ease, transform 0.2s ease;
        }
        .card:hover { border-color: var(--accent-highlight); }
        .eyebrow {
            font-size: 11px; font-weight: 600; letter-spacing: 0.14em;
            text-transform: uppercase; color: var(--accent-highlight);
        }
        .site-footer {
            background: var(--bg-secondary); border-top: 1px solid var(--border-color);
            padding: 48px 0; margin-top: 40px; color: var(--text-muted); font-size: 13px;
        }
        @media (max-width: 768px) {
            .nav-links { display: none; }
            .ws-hide-mobile { display: none !important; }
            .ws-sec-wrap { padding-top: var(--sec-pad-mobile, var(--sec-pad, 0px)) !important; padding-bottom: var(--sec-pad-mobile, var(--sec-pad, 0px)) !important; }
        }
        @media (min-width: 769px) {
            .ws-hide-desktop { display: none !important; }
        }
    </style>
</head>
<body>
    @if(!empty($isPreview))
        <div style="background: var(--accent-primary); color: #fff; text-align: center; padding: 6px 12px; font-size: 12px; font-weight: 600;">
            DRAFT PREVIEW MODE — Theme: {{ $theme->name }}
        </div>
    @endif

    <header class="site-header" style="{{ $navStyle === 'pill' ? 'background: var(--bg-primary);' : '' }}">
        <div class="wrap header-inner">
            <div style="display:flex; align-items:center; gap:14px;">
                <a href="{{ url('/store') }}" class="brand">
                    <img src="{{ !empty($b['logo_url']) ? $b['logo_url'] : asset('brand/obsidra-symbol.png') }}" alt="{{ $b['brand_name'] ?? 'OBSIDRA' }}" style="height: 28px; width: 28px; border-radius: 6px; object-fit: contain;">
                    <span>{{ $b['brand_name'] ?? 'OBSIDRA' }}</span>
                </a>
                @if(!empty($h['region_badge']))
                    <span class="ws-pill-badge">
                        <span class="ws-dot-pulse"></span>
                        <span style="font-family:var(--font-mono);">{{ $h['region_badge'] }}</span>
                    </span>
                @endif
            </div>

            @if($navStyle === 'pill')
                <nav class="nav-links" aria-label="Main navigation">
                    <ul class="nav-pill-ul">
                        @foreach(($h['links'] ?? []) as $link)
                            <li><a href="{{ $link['url'] ?? '#' }}">{{ $link['label'] ?? 'Link' }}</a></li>
                        @endforeach
                    </ul>
                </nav>
            @else
                <nav class="nav-links" aria-label="Main navigation">
                    @foreach(($h['links'] ?? []) as $link)
                        <a href="{{ $link['url'] ?? '#' }}">{{ $link['label'] ?? 'Link' }}</a>
                    @endforeach
                </nav>
            @endif

            <div class="header-actions">
                @if(!empty($isAuthenticated))
                    <a href="{{ ($panelUrl ?: '') . '/' }}" class="btn-outline">Dashboard</a>
                    @if(!empty($user) && $user->root_admin)
                        <a href="{{ ($panelUrl ?: '') . '/admin' }}" class="btn-primary">Admin</a>
                    @endif
                @else
                    @if(!empty($h['show_login']))
                        <a href="{{ ($panelUrl ?: '') . '/auth/login' }}" class="btn-outline">{{ $h['login_label'] ?? 'Sign In' }}</a>
                    @endif
                    @if(!empty($h['show_register']))
                        <a href="{{ ($panelUrl ?: '') . '/auth/register' }}" class="btn-primary">{{ $h['register_label'] ?? 'Get Started' }}</a>
                    @endif
                @endif
            </div>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="wrap" style="display:flex; flex-wrap:wrap; justify-content:space-between; gap:24px;">
            <div>
                <div class="brand" style="margin-bottom:8px;">
                    <span class="brand-dot"></span>
                    <span>{{ $b['brand_name'] ?? 'OBSIDRA' }}</span>
                </div>
                <div>{{ $f['tagline'] ?? 'Host. Manage. Scale.' }}</div>
                <div style="margin-top:8px;">&copy; {{ date('Y') }} {{ $f['copyright'] ?? 'OBSIDRA.' }}</div>
            </div>
            <div style="display:flex; gap:40px; flex-wrap:wrap;">
                @foreach(($f['columns'] ?? []) as $col)
                    <div>
                        <div style="font-weight:600; color:var(--text-primary); margin-bottom:10px;">{{ $col['title'] ?? '' }}</div>
                        @foreach(($col['links'] ?? []) as $link)
                            <div style="margin-bottom:6px;"><a href="{{ $link['url'] ?? '#' }}">{{ $link['label'] ?? '' }}</a></div>
                        @endforeach
                    </div>
                @endforeach
            </div>
        </div>
    </footer>
</body>
</html>
