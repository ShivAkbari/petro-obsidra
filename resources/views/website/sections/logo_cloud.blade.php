<section class="ws-section" style="padding: 32px 0; border-bottom: 1px solid var(--border-color); background: var(--bg-secondary);">
    <div class="wrap" style="display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:20px;">
        <span style="font-size:12px; text-transform:uppercase; letter-spacing:0.1em; color:var(--text-muted);">{{ $c['title'] ?? 'POWERING INFRASTRUCTURE AT' }}</span>
        <div style="display:flex; flex-wrap:wrap; gap:24px; align-items:center;">
            @foreach(($c['items'] ?? []) as $item)
                <span style="font-family:var(--font-mono, monospace); font-size:13px; font-weight:600; color:var(--text-muted); letter-spacing:0.06em;">{{ $item['name'] ?? $item }}</span>
            @endforeach
        </div>
    </div>
</section>
