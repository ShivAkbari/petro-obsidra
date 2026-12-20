<section class="ws-section" style="padding: 68px 0; border-bottom: 1px solid var(--border-color);">
    <div class="wrap">
        @if(!empty($c['eyebrow']))
            <div class="eyebrow" style="margin-bottom: 8px;">{{ $c['eyebrow'] }}</div>
        @endif
        <h2 style="font-size: 30px; margin: 0 0 28px; font-weight: 700;">{{ $c['title'] ?? 'Trusted by Infrastructure Teams' }}</h2>
        <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 18px;">
            @foreach(($c['items'] ?? []) as $item)
                <div class="card" style="display:flex; flex-direction:column; justify-content:space-between; gap:16px;">
                    <p style="margin:0; font-size:14px; line-height:1.65; color:var(--text-primary);">"{{ $item['quote'] ?? '' }}"</p>
                    <div style="font-size:13px; color:var(--text-muted);">
                        <strong style="color:var(--text-primary);">{{ $item['author'] ?? '' }}</strong>
                        @if(!empty($item['role'])) &middot; {{ $item['role'] }} @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
