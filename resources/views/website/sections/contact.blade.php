<section id="contact" class="ws-section" style="padding: 68px 0; border-bottom: 1px solid var(--border-color);">
    <div class="wrap" style="max-width: 760px;">
        <div class="card" style="padding: 36px; text-align:center;">
            <div class="eyebrow" style="margin-bottom: 8px;">{{ $c['eyebrow'] ?? 'SUPPORT & SALES' }}</div>
            <h2 style="font-size: 28px; margin: 0 0 12px; font-weight: 700;">{{ $c['title'] ?? 'Need Custom Infrastructure?' }}</h2>
            <p style="margin: 0 0 22px; color: var(--text-muted); font-size: 14px;">{{ $c['subtitle'] ?? 'Talk to our solutions engineers for custom clusters, BGP announcements, or enterprise SLAs.' }}</p>
            <div style="display:flex; justify-content:center; gap:12px; flex-wrap:wrap;">
                @if(!empty($c['email']))
                    <a href="mailto:{{ $c['email'] }}" class="btn-primary">{{ $c['email'] }}</a>
                @endif
                @if(!empty($c['cta_url']))
                    <a href="{{ $c['cta_url'] }}" class="btn-outline">{{ $c['cta_text'] ?? 'Open Ticket' }}</a>
                @endif
            </div>
        </div>
    </div>
</section>
