<!DOCTYPE html>
<html>
    <head>
        <title>{{ config('app.name', 'Petro-OBSIDRA') }}</title>

        @section('meta')
            <meta charset="utf-8">
            <meta http-equiv="X-UA-Compatible" content="IE=edge">
            <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
            <meta name="csrf-token" content="{{ csrf_token() }}">
            <meta name="robots" content="noindex">
            <link rel="apple-touch-icon" sizes="180x180" href="/favicons/apple-touch-icon.png">
            <link rel="icon" type="image/png" href="/favicons/favicon-32x32.png" sizes="32x32">
            <link rel="icon" type="image/png" href="/favicons/favicon-16x16.png" sizes="16x16">
            <link rel="manifest" href="/favicons/manifest.json">
            <link rel="mask-icon" href="/favicons/safari-pinned-tab.svg" color="#bc6e3c">
            <link rel="shortcut icon" href="/favicons/favicon.ico">
            <meta name="msapplication-config" content="/favicons/browserconfig.xml">
            <meta name="theme-color" content="#030305">
        @show

        @section('user-data')
            @if(!is_null(Auth::user()))
                <script>
                    window.PterodactylUser = {!! json_encode(Auth::user()->toVueObject()) !!};
                </script>
            @endif
            @if(!empty($siteConfiguration))
                <script>
                    window.SiteConfiguration = {!! json_encode($siteConfiguration) !!};
                </script>
            @endif
            @php
                try {
                    $obsContent = app(\PetroObsidra\Modules\Website\Services\WebsiteContentService::class);
                    $obsTheme = $obsContent->getThemeForUser(Auth::user());
                    $obsPayload = $obsContent->toFrontendPayload($obsTheme);
                } catch (\Throwable $e) {
                    $obsPayload = [
                        'key' => 'cloud-hosting',
                        'name' => 'OBSIDRA',
                        'design_tokens' => [],
                        'header_config' => [],
                        'footer_config' => [],
                        'branding' => [],
                    ];
                }
                $ot = $obsPayload['design_tokens'] ?? [];
            @endphp
            <script>
                window.ObsidraTheme = {!! json_encode($obsPayload) !!};
            </script>
            <style id="obsidra-theme-vars">
                :root {
                    --obs-bg-primary: {{ $ot['bg_primary'] ?? '#020202' }};
                    --obs-bg-secondary: {{ $ot['bg_secondary'] ?? '#0E0F0F' }};
                    --obs-bg-card: {{ $ot['bg_card'] ?? '#161616' }};
                    --obs-border: {{ $ot['border_color'] ?? '#262626' }};
                    --obs-text-primary: {{ $ot['text_primary'] ?? '#CBD5E1' }};
                    --obs-text-muted: {{ $ot['text_muted'] ?? '#71767D' }};
                    --obs-accent-primary: {{ $ot['accent_primary'] ?? '#7950D8' }};
                    --obs-accent-highlight: {{ $ot['accent_highlight'] ?? '#BCC8DA' }};
                    --obs-btn-radius: {{ $ot['button_radius'] ?? '14px' }};
                    --obs-card-radius: {{ $ot['card_radius'] ?? '18px' }};
                    --obs-font-family: {!! $ot['font_family'] ?? 'Inter, system-ui, sans-serif' !!};
                    --obs-heading-font: {!! $ot['heading_font'] ?? ($ot['font_family'] ?? 'Inter, system-ui, sans-serif') !!};
                }
            </style>
        @show
        <style>
            @import url('//fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
            @import url('//fonts.googleapis.com/css?family=IBM+Plex+Mono|IBM+Plex+Sans:500&display=swap');
        </style>

        @yield('assets')

        @include('layouts.scripts')
    </head>
    <body class="{{ $css['body'] ?? 'bg-neutral-50' }}">
        @section('content')
            @yield('above-container')
            @yield('container')
            @yield('below-container')
        @show
        @section('scripts')
            {!! $asset->js('main.js') !!}
        @show
    </body>
</html>
