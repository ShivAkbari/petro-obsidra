@php $variant = $c['variant'] ?? 'grid'; @endphp
<section id="features" class="ws-section" style="padding: 72px 0; border-bottom: 1px solid var(--border-color);">
    <div class="wrap">
        @if(!empty($c['eyebrow']))
            <div class="eyebrow" style="margin-bottom: 8px;">{{ $c['eyebrow'] }}</div>
        @endif
        <h2 style="font-size: 32px; margin: 0 0 32px; font-weight: 700;">{{ $c['title'] ?? 'Features' }}</h2>

        @if($variant === 'list_specs')
            <div style="display:flex; flex-direction:column; gap:12px;">
                @foreach(($c['items'] ?? []) as $idx => $item)
                    <div class="card" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:16px; padding:20px 24px;">
                        <div style="display:flex; align-items:center; gap:14px;">
                            <span class="ws-mono-chip">0{{ $idx + 1 }}</span>
                            <strong style="font-size: 16px;">{{ $item['title'] ?? '' }}</strong>
                        </div>
                        <span style="font-size: 14px; color: var(--text-muted); max-width: 560px;">{{ $item['description'] ?? '' }}</span>
                    </div>
                @endforeach
            </div>
        @elseif($variant === 'bento')
            <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 18px;">
                @foreach(($c['items'] ?? []) as $idx => $item)
                    <div class="card" style="{{ $idx === 0 ? 'grid-column: span 1; border-color: var(--accent-primary);' : '' }}">
                        <div class="eyebrow" style="margin-bottom: 8px;">MODULE 0{{ $idx + 1 }}</div>
                        <h3 style="margin: 0 0 10px; font-size: 18px; font-weight: 600;">{{ $item['title'] ?? '' }}</h3>
                        <p style="margin: 0; font-size: 14px; color: var(--text-muted); line-height: 1.6;">{{ $item['description'] ?? '' }}</p>
                    </div>
                @endforeach
            </div>
        @else
            <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 20px;">
                @foreach(($c['items'] ?? []) as $item)
                    <div class="card">
                        <h3 style="margin: 0 0 10px; font-size: 17px; font-weight: 600;">{{ $item['title'] ?? '' }}</h3>
                        <p style="margin: 0; font-size: 14px; color: var(--text-muted); line-height: 1.6;">{{ $item['description'] ?? '' }}</p>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
