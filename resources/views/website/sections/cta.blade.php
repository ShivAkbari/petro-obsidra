@php $variant = $c['variant'] ?? 'banner'; @endphp
<section class="ws-section" style="padding: 76px 0;">
    <div class="wrap">
        <div class="card" style="text-align: {{ $variant === 'split_card' ? 'left' : 'center' }}; padding: clamp(32px, 5vw, 52px); display: {{ $variant === 'split_card' ? 'flex; flex-wrap:wrap; justify-content:space-between; align-items:center; gap:24px;' : 'block;' }}">
            <div>
                <h2 style="font-size: 32px; margin: 0 0 12px; font-weight: 700;">{{ $c['title'] ?? 'Ready to deploy?' }}</h2>
                @if(!empty($c['subtitle']))
                    <p style="margin: 0 0 {{ $variant === 'split_card' ? '0' : '24px' }}; color: var(--text-muted); font-size: 15px;">{{ $c['subtitle'] }}</p>
                @endif
            </div>
            @if(!empty($c['cta_text']))
                <a href="{{ $c['cta_url'] ?? '#plans' }}" class="btn-primary">{{ $c['cta_text'] }}</a>
            @endif
        </div>
    </div>
</section>
