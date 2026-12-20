@extends('layouts.admin')

@section('title')
    Template Library &amp; Branding
@endsection

@section('content-header')
    <h1>Template Library<small>Preview and install complete hosting website templates, then customize tokens below.</small></h1>
    <ol class="breadcrumb">
        <li><a href="{{ route('admin.index') }}">Admin</a></li>
        <li><a href="{{ route('admin.website.index') }}">Website Studio</a></li>
        <li class="active">Templates</li>
    </ol>
@endsection

@section('content')
<style>
    .tpl-toolbar {
        display: flex; flex-wrap: wrap; gap: 12px; align-items: center; justify-content: space-between;
        background: #0B0B12; border: 1px solid #242333; border-radius: 10px; padding: 14px 16px; margin-bottom: 18px;
    }
    .tpl-pills { display: flex; flex-wrap: wrap; gap: 8px; }
    .tpl-pill {
        padding: 6px 13px; border-radius: 999px; border: 1px solid #242333; background: #08080D;
        color: #92909F; font-size: 12px; font-weight: 600; cursor: pointer;
    }
    .tpl-pill.active, .tpl-pill:hover { border-color: #A879FF; color: #F5F3FA; background: #161224; }
    .tpl-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(340px, 1fr)); gap: 18px; margin-bottom: 24px; }
    .tpl-card {
        background: #0B0B12; border: 1px solid #242333; border-radius: 12px; overflow: hidden;
        display: flex; flex-direction: column; justify-content: space-between;
    }
    .tpl-card.is-active { border-color: #42D6A0; box-shadow: 0 0 0 1px rgba(66,214,160,0.35); }
    .tpl-thumb-wrap {
        position: relative; height: 210px; overflow: hidden; background: #020202; border-bottom: 1px solid #242333;
    }
    .tpl-thumb-frame {
        width: 1280px; height: 840px; border: 0; transform: scale(0.28); transform-origin: 0 0; pointer-events: none;
    }
    .tpl-modal-backdrop {
        display: none; position: fixed; inset: 0; z-index: 9999; background: rgba(2,2,4,0.88);
        padding: 20px; align-items: center; justify-content: center;
    }
    .tpl-modal-backdrop.open { display: flex; }
    .tpl-modal-box {
        width: 100%; max-width: 1280px; height: 90vh; background: #0B0B12; border: 1px solid #242333;
        border-radius: 14px; display: flex; flex-direction: column; overflow: hidden;
    }
    .tpl-preview-stage {
        flex: 1; background: #030305; display: flex; justify-content: center; align-items: stretch; padding: 16px; overflow: auto;
    }
    #tplModalFrame { height: 100%; border: 1px solid #242333; border-radius: 10px; transition: width 0.2s ease; }
</style>

<div class="tpl-toolbar">
    <div class="tpl-pills" id="tplCategoryFilter">
        <button type="button" class="tpl-pill active" data-cat="all">All Templates</button>
        @foreach(collect($templates)->pluck('category')->unique() as $cat)
            <button type="button" class="tpl-pill" data-cat="{{ $cat }}">{{ $cat }}</button>
        @endforeach
    </div>
    <div style="display:flex; gap:10px; align-items:center;">
        <input type="text" id="tplSearchInput" class="form-control input-sm" placeholder="Search templates..." style="width:220px;">
        <a href="{{ route('admin.website.editor') }}" class="btn btn-primary btn-sm"><i class="fa fa-columns"></i> Open Visual Editor</a>
    </div>
</div>

<div class="tpl-grid" id="tplGrid">
    @foreach($templates as $tpl)
        @php $isActive = $activeTheme->key === $tpl['key']; @endphp
        <div class="tpl-card {{ $isActive ? 'is-active' : '' }}" data-cat="{{ $tpl['category'] }}" data-search="{{ strtolower($tpl['name'] . ' ' . $tpl['category'] . ' ' . $tpl['description']) }}">
            <div>
                <div class="tpl-thumb-wrap">
                    <iframe class="tpl-thumb-frame" loading="lazy" src="{{ route('admin.website.templates.preview', $tpl['key']) }}" title="{{ $tpl['name'] }}"></iframe>
                    <span style="position:absolute; top:10px; left:10px; padding:4px 10px; border-radius:999px; font-size:11px; font-weight:600; background:rgba(8,8,13,0.9); border:1px solid #242333; color:#F5F3FA;">
                        {{ $tpl['category'] }}
                    </span>
                    @if($isActive)
                        <span style="position:absolute; top:10px; right:10px; padding:4px 10px; border-radius:999px; font-size:11px; font-weight:700; background:#42D6A0; color:#030305;">
                            Active Template
                        </span>
                    @endif
                </div>
                <div style="padding:16px;">
                    <h3 style="margin:0 0 6px; font-size:16px; font-weight:700; color:#F5F3FA;">{{ $tpl['name'] }}</h3>
                    <p style="margin:0 0 12px; font-size:13px; color:#92909F; line-height:1.5;">{{ $tpl['description'] }}</p>
                    <div style="display:flex; flex-wrap:wrap; gap:6px;">
                        @foreach($tpl['highlights'] as $hl)
                            <span style="font-size:11px; padding:3px 8px; border-radius:6px; background:#08080D; border:1px solid #242333; color:#CBD5E1;">{{ $hl }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
            <div style="padding:12px 16px; border-top:1px solid #242333; display:flex; gap:8px; justify-content:space-between; align-items:center;">
                <button type="button" class="btn btn-default btn-sm tpl-preview-btn"
                        data-key="{{ $tpl['key'] }}"
                        data-name="{{ $tpl['name'] }}"
                        data-preview-url="{{ route('admin.website.templates.preview', $tpl['key']) }}"
                        data-install-url="{{ route('admin.website.themes.install', $tpl['key']) }}">
                    <i class="fa fa-eye"></i> Preview
                </button>
                @if($isActive)
                    <a href="{{ url('/store') }}" target="_blank" class="btn btn-success btn-sm"><i class="fa fa-external-link"></i> View Live</a>
                @else
                    <button type="button" class="btn btn-primary btn-sm tpl-install-btn"
                            data-name="{{ $tpl['name'] }}"
                            data-install-url="{{ route('admin.website.themes.install', $tpl['key']) }}">
                        <i class="fa fa-check"></i> Use Template
                    </button>
                @endif
            </div>
        </div>
    @endforeach
</div>

{{-- Preview Modal (Desktop / Tablet / Mobile) --}}
<div class="tpl-modal-backdrop" id="tplPreviewModal">
    <div class="tpl-modal-box">
        <div style="padding:12px 18px; border-bottom:1px solid #242333; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
            <strong id="tplModalTitle" style="color:#F5F3FA; font-size:15px;">Template Preview</strong>
            <div class="btn-group">
                <button type="button" class="btn btn-default btn-sm tpl-vp active" data-w="100%"><i class="fa fa-desktop"></i> Desktop</button>
                <button type="button" class="btn btn-default btn-sm tpl-vp" data-w="768px"><i class="fa fa-tablet"></i> Tablet</button>
                <button type="button" class="btn btn-default btn-sm tpl-vp" data-w="390px"><i class="fa fa-mobile"></i> Mobile</button>
            </div>
            <div style="display:flex; gap:8px;">
                <button type="button" class="btn btn-primary btn-sm" id="tplModalInstallBtn"><i class="fa fa-check"></i> Use Template</button>
                <button type="button" class="btn btn-default btn-sm" id="tplModalCloseBtn">Close</button>
            </div>
        </div>
        <div class="tpl-preview-stage">
            <iframe id="tplModalFrame" src="about:blank" style="width:100%;"></iframe>
        </div>
    </div>
</div>

{{-- Install Confirmation Modal --}}
<div class="tpl-modal-backdrop" id="tplConfirmModal">
    <div style="width:100%; max-width:460px; background:#0B0B12; border:1px solid #242333; border-radius:12px; padding:22px;">
        <h3 style="margin:0 0 10px; color:#F5F3FA; font-size:17px;">Install Template?</h3>
        <p style="margin:0 0 16px; color:#92909F; font-size:13px; line-height:1.55;">
            Installing <strong id="tplConfirmName" style="color:#F5F3FA;"></strong> will update your homepage sections and active theme styling. Your hosting plans, orders, billing, and other pages will remain intact.
        </p>
        <form id="tplInstallForm" method="POST" action="">
            @csrf
            <div style="display:flex; justify-content:flex-end; gap:10px;">
                <button type="button" class="btn btn-default btn-sm" id="tplConfirmCancelBtn">Cancel</button>
                <button type="submit" class="btn btn-primary btn-sm">Confirm &amp; Install</button>
            </div>
        </form>
    </div>
</div>

<script>
(function () {
    const cards = Array.from(document.querySelectorAll('.tpl-card'));
    const searchInput = document.getElementById('tplSearchInput');
    let activeCat = 'all';

    function filterCards() {
        const q = (searchInput.value || '').trim().toLowerCase();
        cards.forEach(card => {
            const catOk = activeCat === 'all' || card.dataset.cat === activeCat;
            const searchOk = !q || card.dataset.search.includes(q);
            card.style.display = (catOk && searchOk) ? 'flex' : 'none';
        });
    }

    document.querySelectorAll('.tpl-pill').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.tpl-pill').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            activeCat = btn.dataset.cat;
            filterCards();
        });
    });
    searchInput.addEventListener('input', filterCards);

    const previewModal = document.getElementById('tplPreviewModal');
    const modalFrame = document.getElementById('tplModalFrame');
    const modalTitle = document.getElementById('tplModalTitle');
    const modalInstallBtn = document.getElementById('tplModalInstallBtn');
    const confirmModal = document.getElementById('tplConfirmModal');
    const confirmName = document.getElementById('tplConfirmName');
    const installForm = document.getElementById('tplInstallForm');
    let pendingInstall = { name: '', url: '' };

    function openConfirm(name, url) {
        confirmName.textContent = name;
        installForm.action = url;
        confirmModal.classList.add('open');
    }

    document.querySelectorAll('.tpl-preview-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            modalTitle.textContent = btn.dataset.name;
            modalFrame.src = btn.dataset.previewUrl;
            pendingInstall = { name: btn.dataset.name, url: btn.dataset.installUrl };
            previewModal.classList.add('open');
        });
    });
    document.getElementById('tplModalCloseBtn').addEventListener('click', () => {
        previewModal.classList.remove('open');
        modalFrame.src = 'about:blank';
    });
    modalInstallBtn.addEventListener('click', () => {
        previewModal.classList.remove('open');
        openConfirm(pendingInstall.name, pendingInstall.url);
    });
    document.querySelectorAll('.tpl-vp').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.tpl-vp').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            modalFrame.style.width = btn.dataset.w;
        });
    });
    document.querySelectorAll('.tpl-install-btn').forEach(btn => {
        btn.addEventListener('click', () => openConfirm(btn.dataset.name, btn.dataset.installUrl));
    });
    document.getElementById('tplConfirmCancelBtn').addEventListener('click', () => confirmModal.classList.remove('open'));
})();
</script>

<div class="row">
    <div class="col-xs-12">
        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title">Customize Active Theme: {{ $activeTheme->name }}</h3>
            </div>
            <form method="POST" action="{{ route('admin.website.themes.update', $activeTheme->id) }}">
                @csrf
                @method('PATCH')
                @php
                    $t = $activeTheme->design_tokens ?? [];
                    $h = $activeTheme->header_config ?? [];
                    $f = $activeTheme->footer_config ?? [];
                    $b = $activeTheme->branding ?? [];
                @endphp
                <div class="box-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Brand Name</label>
                                <input type="text" name="brand_name" class="form-control" required value="{{ $b['brand_name'] ?? 'OBSIDRA' }}">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Logo URL (optional)</label>
                                <input type="text" name="logo_url" class="form-control" value="{{ $b['logo_url'] ?? '' }}" placeholder="https://...">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Favicon URL</label>
                                <input type="text" name="favicon_url" class="form-control" value="{{ $b['favicon_url'] ?? '/favicons/favicon.ico' }}">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-3"><div class="form-group"><label>Background Primary</label><input type="text" name="bg_primary" class="form-control" value="{{ $t['bg_primary'] ?? '#030305' }}"></div></div>
                        <div class="col-md-3"><div class="form-group"><label>Background Secondary</label><input type="text" name="bg_secondary" class="form-control" value="{{ $t['bg_secondary'] ?? '#08080D' }}"></div></div>
                        <div class="col-md-3"><div class="form-group"><label>Card Background</label><input type="text" name="bg_card" class="form-control" value="{{ $t['bg_card'] ?? '#0B0B12' }}"></div></div>
                        <div class="col-md-3"><div class="form-group"><label>Border Color</label><input type="text" name="border_color" class="form-control" value="{{ $t['border_color'] ?? '#242333' }}"></div></div>
                    </div>

                    <div class="row">
                        <div class="col-md-3"><div class="form-group"><label>Text Primary</label><input type="text" name="text_primary" class="form-control" value="{{ $t['text_primary'] ?? '#F5F3FA' }}"></div></div>
                        <div class="col-md-3"><div class="form-group"><label>Text Muted</label><input type="text" name="text_muted" class="form-control" value="{{ $t['text_muted'] ?? '#92909F' }}"></div></div>
                        <div class="col-md-3"><div class="form-group"><label>Accent Primary</label><input type="text" name="accent_primary" class="form-control" value="{{ $t['accent_primary'] ?? '#7950D8' }}"></div></div>
                        <div class="col-md-3"><div class="form-group"><label>Accent Highlight</label><input type="text" name="accent_highlight" class="form-control" value="{{ $t['accent_highlight'] ?? '#A879FF' }}"></div></div>
                    </div>

                    <div class="row">
                        <div class="col-md-3"><div class="form-group"><label>Button Radius</label><input type="text" name="button_radius" class="form-control" value="{{ $t['button_radius'] ?? '10px' }}"></div></div>
                        <div class="col-md-3"><div class="form-group"><label>Login Button Label</label><input type="text" name="login_label" class="form-control" value="{{ $h['login_label'] ?? 'Sign In' }}"></div></div>
                        <div class="col-md-3"><div class="form-group"><label>Register Button Label</label><input type="text" name="register_label" class="form-control" value="{{ $h['register_label'] ?? 'Get Started' }}"></div></div>
                        <div class="col-md-3"><div class="form-group"><label>Footer Tagline</label><input type="text" name="footer_tagline" class="form-control" value="{{ $f['tagline'] ?? 'Host. Manage. Scale.' }}"></div></div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="checkbox checkbox-primary no-margin-bottom">
                                <input type="hidden" name="sticky" value="0">
                                <input id="hdrSticky" type="checkbox" name="sticky" value="1" {{ !empty($h['sticky']) ? 'checked' : '' }}>
                                <label for="hdrSticky" class="strong">Sticky Header</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="checkbox checkbox-primary no-margin-bottom">
                                <input type="hidden" name="show_login" value="0">
                                <input id="hdrLogin" type="checkbox" name="show_login" value="1" {{ !empty($h['show_login']) ? 'checked' : '' }}>
                                <label for="hdrLogin" class="strong">Show Login Button</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="checkbox checkbox-primary no-margin-bottom">
                                <input type="hidden" name="show_register" value="0">
                                <input id="hdrReg" type="checkbox" name="show_register" value="1" {{ !empty($h['show_register']) ? 'checked' : '' }}>
                                <label for="hdrReg" class="strong">Show Register Button</label>
                            </div>
                        </div>
                    </div>
                    <div class="form-group" style="margin-top: 15px;">
                        <label>Header Navigation Links (one per line: <code>Label | URL</code>)</label>
                        @php
                            $linksText = collect($h['links'] ?? [])->map(fn ($l) => ($l['label'] ?? '') . ' | ' . ($l['url'] ?? ''))->implode("\n");
                        @endphp
                        <textarea name="header_links_text" rows="4" class="form-control" placeholder="Home | /store&#10;Hosting Plans | #plans">{{ $linksText }}</textarea>
                    </div>
                    <input type="hidden" name="footer_copyright" value="{{ $f['copyright'] ?? 'OBSIDRA Infrastructure Platform.' }}">
                </div>
                <div class="box-footer">
                    <button type="submit" class="btn btn-primary pull-right">Save Theme Settings</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
