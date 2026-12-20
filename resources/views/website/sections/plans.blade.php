@php $variant = $c['variant'] ?? 'cards'; @endphp
<section id="plans" class="ws-section" style="padding: 76px 0; background: var(--bg-secondary); border-bottom: 1px solid var(--border-color);">
    <div class="wrap">
        <div style="display:flex; justify-content:space-between; align-items:flex-end; flex-wrap:wrap; gap:16px; margin-bottom: 32px;">
            <div>
                <div class="eyebrow" style="margin-bottom: 8px;">{{ $c['eyebrow'] ?? 'PRICING' }}</div>
                <h2 style="font-size: 32px; margin: 0 0 8px; font-weight: 700;">{{ $c['title'] ?? 'Hosting Plans' }}</h2>
                @if(!empty($c['subtitle']))
                    <p style="margin: 0; color: var(--text-muted); font-size: 14px;">{{ $c['subtitle'] }}</p>
                @endif
            </div>
            <div style="display:flex; gap:8px; flex-wrap:wrap;">
                <a href="{{ request()->url() }}#plans" class="btn-outline" style="{{ !request('category') ? 'border-color: var(--accent-highlight);' : '' }}">All</a>
                @foreach(($catalog['categories'] ?? []) as $cat)
                    <a href="{{ request()->url() }}?category={{ $cat['slug'] }}#plans" class="btn-outline" style="{{ request('category') === $cat['slug'] ? 'border-color: var(--accent-highlight);' : '' }}">
                        {{ $cat['name'] }}
                    </a>
                @endforeach
            </div>
        </div>

        @if(empty($catalog['plans']))
            <div class="card" style="text-align:center; padding: 48px;">
                <div style="color: var(--text-muted);">No public plans available in this category yet.</div>
            </div>
        @elseif($variant === 'comparison_table')
            <div class="card" style="padding: 0; overflow-x: auto;">
                <table style="width:100%; border-collapse:collapse; font-size:14px;">
                    <thead>
                        <tr style="border-bottom:1px solid var(--border-color); text-align:left; color:var(--text-muted);">
                            <th style="padding:16px 20px;">Plan</th>
                            <th style="padding:16px 20px;">CPU</th>
                            <th style="padding:16px 20px;">Memory</th>
                            <th style="padding:16px 20px;">Storage</th>
                            <th style="padding:16px 20px;">Price</th>
                            <th style="padding:16px 20px; text-align:right;">Deploy</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($catalog['plans'] as $plan)
                            @php $r = $plan['resources'] ?? []; @endphp
                            <tr style="border-bottom:1px solid var(--border-color);">
                                <td style="padding:16px 20px; font-weight:600;">
                                    {{ $plan['name'] }}
                                    @if(!empty($plan['is_recommended']))
                                        <span class="ws-mono-chip" style="margin-left:8px;">Recommended</span>
                                    @endif
                                </td>
                                <td style="padding:16px 20px; color:var(--text-muted);">{{ $r['cpu_limit'] ?? 0 }}%</td>
                                <td style="padding:16px 20px; color:var(--text-muted);">{{ $r['ram_limit_mb'] ?? 0 }} MB</td>
                                <td style="padding:16px 20px; color:var(--text-muted);">{{ $r['storage_limit_mb'] ?? 0 }} MB</td>
                                <td style="padding:16px 20px; font-weight:700;">{{ $plan['formatted_price'] }} / {{ $plan['billing_cycle'] }}</td>
                                <td style="padding:16px 20px; text-align:right;">
                                    <a href="{{ route('website.deploy', $plan['slug']) }}" class="btn-primary">Deploy</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 22px;">
                @foreach($catalog['plans'] as $plan)
                    @php $r = $plan['resources'] ?? []; @endphp
                    <div class="card" style="display:flex; flex-direction:column; justify-content:space-between; {{ !empty($plan['is_recommended']) ? 'border-color: var(--accent-highlight); box-shadow: 0 0 32px rgba(121, 80, 216, 0.14);' : '' }}">
                        <div>
                            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 12px;">
                                <span class="eyebrow">{{ $plan['category']['name'] ?? 'Hosting' }}</span>
                                @if(!empty($plan['is_recommended']))
                                    <span style="font-size:11px; padding:3px 10px; border-radius:999px; background: var(--accent-primary); color:#fff; font-weight:600;">Recommended</span>
                                @endif
                            </div>
                            <h3 style="margin: 0 0 8px; font-size: 20px; font-weight: 700;">{{ $plan['name'] }}</h3>
                            <p style="margin: 0 0 20px; font-size: 13px; color: var(--text-muted); min-height: 36px;">{{ $plan['description'] }}</p>
                            <div style="font-size: 32px; font-weight: 700; margin-bottom: 20px;">
                                {{ $plan['formatted_price'] }}
                                <span style="font-size: 13px; font-weight: 400; color: var(--text-muted);">/ {{ $plan['billing_cycle'] }}</span>
                            </div>
                            <ul style="list-style:none; padding:0; margin:0 0 24px; font-size:13px; color: var(--text-muted); display:flex; flex-direction:column; gap:8px;">
                                <li>&#10003; {{ $r['cpu_limit'] ?? 0 }}% vCPU Limit</li>
                                <li>&#10003; {{ $r['ram_limit_mb'] ?? 0 }} MB RAM</li>
                                <li>&#10003; {{ $r['storage_limit_mb'] ?? 0 }} MB NVMe Storage</li>
                                <li>&#10003; {{ $r['database_limit'] ?? 0 }} Databases &middot; {{ $r['backup_limit'] ?? 0 }} Backups</li>
                            </ul>
                        </div>
                        <a href="{{ route('website.deploy', $plan['slug']) }}" class="btn-primary" style="text-align:center;">Deploy Now</a>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
