@php
    $variant = $c['variant'] ?? 'centered_clean';
    $align = $c['alignment'] ?? 'center';
    $padY = (int) ($c['padding_y'] ?? 84);
    $bgStyle = '';
    if (!empty($c['bg_image'])) {
        $bgStyle .= "background-image: linear-gradient(180deg, rgba(2,2,2,0.72), rgba(2,2,2,0.92)), url('" . e($c['bg_image']) . "'); background-size: cover; background-position: center;";
    } elseif (!empty($c['bg_color'])) {
        $bgStyle .= 'background: ' . e($c['bg_color']) . ';';
    }
@endphp

@if($variant === 'showcase_pill')
    {{-- Flagship Cloud Hosting Hero (inspired by znotes/template1.html) --}}
    <section class="ws-section ws-hero-showcase" style="padding: 28px 0 44px; {{ $bgStyle }}">
        <div class="wrap">
            <div class="ws-showcase-frame" style="background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 24px; padding: clamp(28px, 5vw, 56px); position: relative; overflow: hidden;">
                <div style="display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:12px; margin-bottom:28px;">
                    @if(!empty($c['eyebrow']))
                        <span class="ws-pill-badge">
                            <span class="ws-dot-pulse"></span>
                            <span>{{ $c['eyebrow'] }}</span>
                        </span>
                    @endif
                    @if(!empty($c['badge_right']))
                        <span class="ws-mono-chip">{{ $c['badge_right'] }}</span>
                    @endif
                </div>
                <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 36px; align-items: center;">
                    <div>
                        <h1 class="ws-h1" style="font-size: clamp(36px, 5.2vw, 60px); line-height: 1.02; margin: 0 0 18px; font-weight: 700; letter-spacing: -0.03em;">
                            {{ $c['title'] ?? 'Your cloud. Your infrastructure.' }}
                        </h1>
                        @if(!empty($c['subtitle']))
                            <p style="font-size: 16px; color: var(--text-muted); line-height: 1.65; margin: 0 0 28px; max-width: 540px;">
                                {{ $c['subtitle'] }}
                            </p>
                        @endif
                        <div style="display:flex; gap:12px; flex-wrap:wrap;">
                            @if(!empty($c['cta_text']))
                                <a href="{{ $c['cta_url'] ?? '#plans' }}" class="btn-primary">{{ $c['cta_text'] }}</a>
                            @endif
                            @if(!empty($c['secondary_text']))
                                <a href="{{ $c['secondary_url'] ?? '/' }}" class="btn-outline">{{ $c['secondary_text'] }}</a>
                            @endif
                        </div>
                    </div>
                    <div style="background: var(--bg-secondary); border: 1px solid var(--border-color); border-radius: 18px; padding: 22px;">
                        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px; font-size:12px; color:var(--text-muted);">
                            <span style="font-family:var(--font-mono, monospace);">CLUSTER TELEMETRY</span>
                            <span style="color:#42D6A0; font-family:var(--font-mono, monospace);">99.99% SLA</span>
                        </div>
                        <div style="display:grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                            @foreach(($c['highlights'] ?? [['k' => 'NVMe Gen4', 'v' => '7,200 MB/s'], ['k' => 'Network', 'v' => '40 Gbps'], ['k' => 'Provisioning', 'v' => '< 30s'], ['k' => 'DDoS Shield', 'v' => '4.8 Tbps']]) as $hl)
                                <div style="background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 12px; padding: 12px;">
                                    <div style="font-size: 11px; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.06em;">{{ $hl['k'] ?? '' }}</div>
                                    <div style="font-size: 18px; font-weight: 700; margin-top: 4px; color: var(--accent-highlight);">{{ $hl['v'] ?? '' }}</div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@elseif($variant === 'split_terminal')
    {{-- VPS Hosting Hero with live-style spec terminal --}}
    <section class="ws-section" style="padding: {{ $padY }}px 0; border-bottom: 1px solid var(--border-color); {{ $bgStyle }}">
        <div class="wrap" style="display:grid; grid-template-columns: repeat(auto-fit, minmax(290px, 1fr)); gap: 40px; align-items: center;">
            <div>
                @if(!empty($c['eyebrow']))
                    <div class="eyebrow" style="margin-bottom: 12px;">{{ $c['eyebrow'] }}</div>
                @endif
                <h1 class="ws-h1" style="font-size: clamp(32px, 4.5vw, 52px); line-height: 1.06; margin: 0 0 16px; font-weight: 700;">
                    {{ $c['title'] ?? 'Dedicated KVM Compute' }}
                </h1>
                @if(!empty($c['subtitle']))
                    <p style="font-size: 16px; color: var(--text-muted); line-height: 1.65; margin: 0 0 26px;">{{ $c['subtitle'] }}</p>
                @endif
                <div style="display:flex; gap:12px; flex-wrap:wrap;">
                    @if(!empty($c['cta_text']))
                        <a href="{{ $c['cta_url'] ?? '#plans' }}" class="btn-primary">{{ $c['cta_text'] }}</a>
                    @endif
                    @if(!empty($c['secondary_text']))
                        <a href="{{ $c['secondary_url'] ?? '/' }}" class="btn-outline">{{ $c['secondary_text'] }}</a>
                    @endif
                </div>
            </div>
            <div style="background: #06070B; border: 1px solid var(--border-color); border-radius: 14px; padding: 20px; font-family: var(--font-mono, monospace); font-size: 13px; line-height: 1.7;">
                <div style="display:flex; gap:6px; margin-bottom:14px;">
                    <span style="width:10px;height:10px;border-radius:99px;background:#FF5F56;"></span>
                    <span style="width:10px;height:10px;border-radius:99px;background:#FFBD2E;"></span>
                    <span style="width:10px;height:10px;border-radius:99px;background:#27C93F;"></span>
                </div>
                <div style="color:var(--text-muted);">$ obsidra vps create --region in-bom --plan nvme-8g</div>
                <div style="color:#42D6A0;">&#10003; Allocated 4 vCPU (AMD EPYC 9654)</div>
                <div style="color:#42D6A0;">&#10003; Attached 80 GB NVMe RAID-10</div>
                <div style="color:#42D6A0;">&#10003; IPv4 + /64 IPv6 ready in 18.4s</div>
                <div style="color:var(--accent-highlight); margin-top:6px;">ssh root@103.191.x.x &rarr; Connected</div>
            </div>
        </div>
    </section>
@elseif($variant === 'game_switcher')
    {{-- Game Hosting Hero with interactive title pills --}}
    <section class="ws-section" style="padding: {{ $padY }}px 0; border-bottom: 1px solid var(--border-color); {{ $bgStyle }}">
        <div class="wrap" style="text-align: center; max-width: 920px;">
            @if(!empty($c['eyebrow']))
                <div class="eyebrow" style="margin-bottom: 12px;">{{ $c['eyebrow'] }}</div>
            @endif
            <h1 class="ws-h1" style="font-size: clamp(34px, 5vw, 56px); line-height: 1.06; margin: 0 0 16px; font-weight: 800;">
                {{ $c['title'] ?? 'Your world. Your server.' }}
            </h1>
            @if(!empty($c['subtitle']))
                <p style="font-size: 16px; color: var(--text-muted); line-height: 1.6; margin: 0 auto 24px; max-width: 640px;">{{ $c['subtitle'] }}</p>
            @endif
            <div style="display:flex; justify-content:center; gap:8px; flex-wrap:wrap; margin-bottom:28px;">
                @foreach(($c['games'] ?? ['Minecraft', 'FiveM', 'Rust', 'ARK', 'Valheim']) as $idx => $game)
                    <span class="ws-pill-badge" style="{{ $idx === 0 ? 'border-color: var(--accent-highlight); color: var(--text-primary);' : '' }}">{{ $game }}</span>
                @endforeach
            </div>
            <div style="display:flex; gap:12px; justify-content:center; flex-wrap:wrap;">
                @if(!empty($c['cta_text']))
                    <a href="{{ $c['cta_url'] ?? '#plans' }}" class="btn-primary">{{ $c['cta_text'] }}</a>
                @endif
                @if(!empty($c['secondary_text']))
                    <a href="{{ $c['secondary_url'] ?? '/' }}" class="btn-outline">{{ $c['secondary_text'] }}</a>
                @endif
            </div>
        </div>
    </section>
@elseif($variant === 'hardware_grid')
    {{-- Dedicated Server Hero with bare-metal spec bar --}}
    <section class="ws-section" style="padding: {{ $padY }}px 0; border-bottom: 1px solid var(--border-color); {{ $bgStyle }}">
        <div class="wrap">
            <div style="max-width: 760px;">
                @if(!empty($c['eyebrow']))
                    <div class="eyebrow" style="margin-bottom: 10px;">{{ $c['eyebrow'] }}</div>
                @endif
                <h1 class="ws-h1" style="font-size: clamp(32px, 4.6vw, 52px); line-height: 1.08; margin: 0 0 16px; font-weight: 700;">
                    {{ $c['title'] ?? 'Single-Tenant Bare Metal' }}
                </h1>
                @if(!empty($c['subtitle']))
                    <p style="font-size: 16px; color: var(--text-muted); line-height: 1.65; margin: 0 0 26px;">{{ $c['subtitle'] }}</p>
                @endif
                <div style="display:flex; gap:12px; flex-wrap:wrap; margin-bottom: 34px;">
                    @if(!empty($c['cta_text']))
                        <a href="{{ $c['cta_url'] ?? '#plans' }}" class="btn-primary">{{ $c['cta_text'] }}</a>
                    @endif
                    @if(!empty($c['secondary_text']))
                        <a href="{{ $c['secondary_url'] ?? '/' }}" class="btn-outline">{{ $c['secondary_text'] }}</a>
                    @endif
                </div>
            </div>
            <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 14px;">
                @foreach(($c['highlights'] ?? [['k' => 'CPU', 'v' => 'Dual EPYC / Xeon'], ['k' => 'Memory', 'v' => 'Up to 1 TB ECC'], ['k' => 'Uplink', 'v' => '2x 25GbE LACP'], ['k' => 'Access', 'v' => 'IPMI / KVMoIP']]) as $hl)
                    <div class="card" style="padding: 18px;">
                        <div style="font-size: 11px; color: var(--text-muted); text-transform: uppercase;">{{ $hl['k'] ?? '' }}</div>
                        <div style="font-size: 17px; font-weight: 600; margin-top: 4px;">{{ $hl['v'] ?? '' }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@else
    {{-- Centered Clean / SaaS Product Hero --}}
    <section class="ws-section" style="padding: {{ $padY }}px 0; text-align: {{ $align }}; border-bottom: 1px solid var(--border-color); {{ $bgStyle }}">
        <div class="wrap" style="max-width: 840px;">
            @if(!empty($c['eyebrow']))
                <div class="eyebrow" style="margin-bottom: 14px;">{{ $c['eyebrow'] }}</div>
            @endif
            <h1 class="ws-h1" style="font-size: clamp(34px, 5vw, 56px); line-height: 1.08; margin: 0 0 18px; font-weight: 700;">
                {{ $c['title'] ?? 'Host. Manage. Scale.' }}
            </h1>
            @if(!empty($c['subtitle']))
                <p style="font-size: 17px; color: var(--text-muted); line-height: 1.6; margin: 0 {{ $align === 'left' ? '0' : 'auto' }} 28px; max-width: 640px;">
                    {{ $c['subtitle'] }}
                </p>
            @endif
            <div style="display:flex; gap:12px; justify-content: {{ $align === 'left' ? 'flex-start' : 'center' }}; flex-wrap:wrap;">
                @if(!empty($c['cta_text']))
                    <a href="{{ $c['cta_url'] ?? '#plans' }}" class="btn-primary">{{ $c['cta_text'] }}</a>
                @endif
                @if(!empty($c['secondary_text']))
                    <a href="{{ $c['secondary_url'] ?? '/' }}" class="btn-outline">{{ $c['secondary_text'] }}</a>
                @endif
            </div>
        </div>
    </section>
@endif
