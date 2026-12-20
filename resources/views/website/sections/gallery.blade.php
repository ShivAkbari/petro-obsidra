<section class="ws-section" style="padding: 68px 0; border-bottom: 1px solid var(--border-color);">
    <div class="wrap">
        <h2 style="font-size: 30px; margin: 0 0 24px; font-weight: 700;">{{ $c['title'] ?? 'Infrastructure Showcase' }}</h2>
        <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 18px;">
            @foreach(($c['items'] ?? []) as $item)
                <div class="card" style="padding: 16px;">
                    @if(!empty($item['image']))
                        <img src="{{ $item['image'] }}" alt="{{ $item['caption'] ?? '' }}" style="width:100%; height:180px; object-fit:cover; border-radius:10px; margin-bottom:12px;">
                    @endif
                    <div style="font-size:14px; font-weight:600;">{{ $item['caption'] ?? '' }}</div>
                </div>
            @endforeach
        </div>
    </div>
</section>
