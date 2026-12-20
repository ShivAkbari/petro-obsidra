@extends('website.layout')

@section('content')
    @foreach($sections as $section)
        @php $c = $section['config'] ?? []; @endphp

        @if($section['type'] === 'hero')
            <section style="padding: {{ (int)($c['padding_y'] ?? 88) }}px 0; text-align: {{ $c['alignment'] ?? 'center' }}; border-bottom: 1px solid var(--border-color);">
                <div class="wrap" style="max-width: 820px;">
                    @if(!empty($c['eyebrow']))
                        <div class="eyebrow" style="margin-bottom: 14px;">{{ $c['eyebrow'] }}</div>
                    @endif
                    <h1 style="font-size: clamp(34px, 5vw, 56px); line-height: 1.08; margin: 0 0 18px; font-weight: 700;">
                        {{ $c['title'] ?? 'Host. Manage. Scale.' }}
                    </h1>
                    @if(!empty($c['subtitle']))
                        <p style="font-size: 17px; color: var(--text-muted); line-height: 1.6; margin: 0 auto 28px; max-width: 640px;">
                            {{ $c['subtitle'] }}
                        </p>
                    @endif
                    <div style="display:flex; gap:12px; justify-content: {{ ($c['alignment'] ?? 'center') === 'left' ? 'flex-start' : 'center' }}; flex-wrap:wrap;">
                        @if(!empty($c['cta_text']))
                            <a href="{{ $c['cta_url'] ?? '#plans' }}" class="btn-primary">{{ $c['cta_text'] }}</a>
                        @endif
                        @if(!empty($c['secondary_text']))
                            <a href="{{ $c['secondary_url'] ?? '/' }}" class="btn-outline">{{ $c['secondary_text'] }}</a>
                        @endif
                    </div>
                </div>
            </section>

        @elseif($section['type'] === 'stats')
            <section style="padding: 40px 0; background: var(--bg-secondary); border-bottom: 1px solid var(--border-color);">
                <div class="wrap" style="display:grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 20px; text-align:center;">
                    @foreach(($c['items'] ?? []) as $item)
                        <div class="card" style="padding: 20px;">
                            <div style="font-size: 26px; font-weight: 700; color: var(--accent-highlight);">{{ $item['value'] ?? '' }}</div>
                            <div style="font-size: 12px; color: var(--text-muted); margin-top: 4px; text-transform:uppercase; letter-spacing:0.06em;">{{ $item['label'] ?? '' }}</div>
                        </div>
                    @endforeach
                </div>
            </section>

        @elseif($section['type'] === 'features')
            <section id="features" style="padding: 72px 0; border-bottom: 1px solid var(--border-color);">
                <div class="wrap">
                    @if(!empty($c['eyebrow']))
                        <div class="eyebrow" style="margin-bottom: 8px;">{{ $c['eyebrow'] }}</div>
                    @endif
                    <h2 style="font-size: 30px; margin: 0 0 32px; font-weight: 700;">{{ $c['title'] ?? 'Features' }}</h2>
                    <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 20px;">
                        @foreach(($c['items'] ?? []) as $item)
                            <div class="card">
                                <h3 style="margin: 0 0 10px; font-size: 17px; font-weight: 600;">{{ $item['title'] ?? '' }}</h3>
                                <p style="margin: 0; font-size: 14px; color: var(--text-muted); line-height: 1.6;">{{ $item['description'] ?? '' }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

        @elseif($section['type'] === 'plans')
            <section id="plans" style="padding: 76px 0; background: var(--bg-secondary); border-bottom: 1px solid var(--border-color);">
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
                            @foreach($catalog['categories'] as $cat)
                                <a href="{{ request()->url() }}?category={{ $cat['slug'] }}#plans" class="btn-outline" style="{{ request('category') === $cat['slug'] ? 'border-color: var(--accent-highlight);' : '' }}">
                                    {{ $cat['name'] }}
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 22px;">
                        @forelse($catalog['plans'] as $plan)
                            <div class="card" style="display:flex; flex-direction:column; justify-content:space-between; {{ !empty($plan['is_recommended']) ? 'border-color: var(--accent-highlight); box-shadow: 0 0 28px rgba(121,80,216,0.18);' : '' }}">
                                <div>
                                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;">
                                        <span class="eyebrow">{{ $plan['category']['name'] ?? 'Hosting' }}</span>
                                        @if(!empty($plan['badge_text']) || !empty($plan['is_recommended']))
                                            <span style="font-size:11px; padding:3px 10px; border-radius:999px; background:var(--accent-primary); color:#fff; font-weight:600;">
                                                {{ $plan['badge_text'] ?: 'Recommended' }}
                                            </span>
                                        @endif
                                    </div>
                                    <h3 style="margin:0 0 8px; font-size:20px; font-weight:600;">{{ $plan['name'] }}</h3>
                                    @if(!empty($plan['description']))
                                        <p style="margin:0 0 16px; font-size:13px; color:var(--text-muted);">{{ $plan['description'] }}</p>
                                    @endif
                                    <div style="padding:14px 0; border-top:1px solid var(--border-color); border-bottom:1px solid var(--border-color); margin-bottom:16px;">
                                        <span style="font-size:28px; font-weight:700;">{{ $plan['formatted_price'] }}</span>
                                        <span style="font-size:12px; color:var(--text-muted);"> / {{ str_replace('_', ' ', $plan['billing_cycle']) }}</span>
                                    </div>
                                    <div style="font-size:13px; color:var(--text-muted); display:grid; gap:6px; margin-bottom:18px;">
                                        <div>CPU: <strong style="color:var(--text-primary);">{{ $plan['resources']['cpu_limit'] }}%</strong></div>
                                        <div>RAM: <strong style="color:var(--text-primary);">{{ $plan['resources']['ram_limit_mb'] }} MB</strong></div>
                                        <div>Storage: <strong style="color:var(--text-primary);">{{ $plan['resources']['storage_limit_mb'] }} MB</strong></div>
                                        <div>Servers: <strong style="color:var(--text-primary);">{{ $plan['resources']['server_limit'] }}</strong></div>
                                        @foreach(($plan['resources']['features'] ?? []) as $feat)
                                            <div style="color:var(--text-primary);">&#10003; {{ $feat }}</div>
                                        @endforeach
                                    </div>
                                </div>
                                <a href="{{ route('store.deploy', ['slug' => $plan['slug']]) }}" class="btn-primary" style="text-align:center; display:block;">
                                    Deploy Now
                                </a>
                            </div>
                        @empty
                            <div class="card" style="grid-column: 1 / -1; text-align:center; color:var(--text-muted);">
                                No public plans available in this category yet.
                            </div>
                        @endforelse
                    </div>
                </div>
            </section>

        @elseif($section['type'] === 'faq')
            <section id="faq" style="padding: 72px 0; border-bottom: 1px solid var(--border-color);">
                <div class="wrap" style="max-width: 820px;">
                    <h2 style="font-size: 28px; margin: 0 0 24px; font-weight: 700;">{{ $c['title'] ?? 'FAQ' }}</h2>
                    <div style="display:grid; gap:14px;">
                        @foreach(($c['items'] ?? []) as $item)
                            <div class="card" style="padding:20px;">
                                <div style="font-weight:600; margin-bottom:6px;">{{ $item['question'] ?? '' }}</div>
                                <div style="font-size:14px; color:var(--text-muted);">{{ $item['answer'] ?? '' }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

        @elseif($section['type'] === 'testimonials')
            <section style="padding: 72px 0; border-bottom: 1px solid var(--border-color);">
                <div class="wrap">
                    <h2 style="font-size: 28px; margin: 0 0 24px; font-weight: 700;">{{ $c['title'] ?? 'Testimonials' }}</h2>
                    <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px;">
                        @foreach(($c['items'] ?? []) as $item)
                            <div class="card">
                                <p style="margin:0 0 12px; font-size:14px; line-height:1.6;">"{{ $item['quote'] ?? '' }}"</p>
                                <div style="font-size:12px; color:var(--accent-highlight); font-weight:600;">{{ $item['author'] ?? '' }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

        @elseif($section['type'] === 'banner')
            <section style="padding: 56px 0; border-bottom: 1px solid var(--border-color); background: var(--bg-secondary);">
                <div class="wrap">
                    <div class="card" style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:20px;">
                        <div>
                            <h3 style="margin:0 0 8px; font-size:22px;">{{ $c['title'] ?? 'Banner' }}</h3>
                            <p style="margin:0; color:var(--text-muted); font-size:14px;">{{ $c['subtitle'] ?? '' }}</p>
                        </div>
                        @if(!empty($c['image_url']))
                            <img src="{{ $c['image_url'] }}" alt="{{ $c['title'] ?? '' }}" style="max-height:120px; border-radius:10px;">
                        @endif
                    </div>
                </div>
            </section>

        @elseif($section['type'] === 'cta')
            <section style="padding: 76px 0; text-align:center;">
                <div class="wrap" style="max-width: 720px;">
                    <div class="card" style="padding: 44px 28px;">
                        <h2 style="font-size: 28px; margin: 0 0 12px; font-weight: 700;">{{ $c['title'] ?? 'Ready to get started?' }}</h2>
                        <p style="margin: 0 0 24px; color: var(--text-muted); font-size: 15px;">{{ $c['subtitle'] ?? '' }}</p>
                        <a href="{{ $c['cta_url'] ?? '/auth/register' }}" class="btn-primary">{{ $c['cta_text'] ?? 'Get Started' }}</a>
                    </div>
                </div>
            </section>
        @endif
    @endforeach
@endsection
