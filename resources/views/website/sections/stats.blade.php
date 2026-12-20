@php $variant = $c['variant'] ?? 'cards'; @endphp
<section class="ws-section" style="padding: 36px 0; background: var(--bg-secondary); border-bottom: 1px solid var(--border-color);">
    <div class="wrap" style="display:grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 18px; text-align: {{ $variant === 'strip' ? 'left' : 'center' }};">
        @foreach(($c['items'] ?? []) as $item)
            <div class="card" style="padding: 20px; {{ $variant === 'strip' ? 'background: transparent; border-radius: 0; border-width: 0 0 0 2px;' : '' }}">
                <div style="font-size: 26px; font-weight: 700; color: var(--accent-highlight);">{{ $item['value'] ?? '' }}</div>
                <div style="font-size: 12px; color: var(--text-muted); margin-top: 4px; text-transform: uppercase; letter-spacing: 0.06em;">{{ $item['label'] ?? '' }}</div>
            </div>
        @endforeach
    </div>
</section>
