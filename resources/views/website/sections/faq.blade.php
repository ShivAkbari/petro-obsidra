@php $variant = $c['variant'] ?? 'accordion'; @endphp
<section id="faq" class="ws-section" style="padding: 72px 0; border-bottom: 1px solid var(--border-color);">
    <div class="wrap" style="max-width: {{ $variant === 'two_column' ? '1140px' : '820px' }};">
        <h2 style="font-size: 30px; margin: 0 0 28px; font-weight: 700;">{{ $c['title'] ?? 'Frequently Asked Questions' }}</h2>
        <div style="display:{{ $variant === 'two_column' ? 'grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));' : 'flex; flex-direction:column;' }} gap: 14px;">
            @foreach(($c['items'] ?? []) as $item)
                <div class="card" style="padding: 20px;">
                    <div style="font-weight: 600; font-size: 15px; margin-bottom: 8px;">{{ $item['q'] ?? '' }}</div>
                    <div style="font-size: 14px; color: var(--text-muted); line-height: 1.6;">{{ $item['a'] ?? '' }}</div>
                </div>
            @endforeach
        </div>
    </div>
</section>
