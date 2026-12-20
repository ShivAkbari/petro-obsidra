@extends('layouts.admin')

@section('title')
    Visual Website Editor
@endsection

@section('content-header')
    <h1>Visual Website Editor<small>{{ $currentPage?->title ?? 'No Page' }} ({{ $activeTheme->name }})</small></h1>
@endsection

@section('content')
<style>
    .studio-topbar {
        background: #0B0B12; border: 1px solid #242333; border-radius: 10px;
        padding: 10px 14px; margin-bottom: 12px;
        display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;
    }
    .studio-shell {
        display: grid;
        grid-template-columns: 290px 1fr 330px;
        gap: 12px;
        min-height: 76vh;
    }
    .studio-col {
        background: #0B0B12; border: 1px solid #242333; border-radius: 10px;
        padding: 14px; display: flex; flex-direction: column; gap: 10px;
        max-height: 82vh; overflow-y: auto;
    }
    .studio-tabs {
        display: flex; gap: 4px; background: #030305; padding: 4px; border-radius: 8px; border: 1px solid #242333;
    }
    .studio-tab {
        flex: 1; padding: 6px 8px; border: 0; border-radius: 6px; background: transparent;
        color: #92909F; font-size: 11px; font-weight: 600; cursor: pointer; text-align: center;
    }
    .studio-tab.active { background: #161224; color: #F5F3FA; border: 1px solid #323045; }
    .studio-layer {
        padding: 9px 10px; border: 1px solid #242333; border-radius: 8px; background: #08080D;
        cursor: pointer; display: flex; align-items: center; justify-content: space-between; gap: 6px;
        transition: border-color 0.15s, background 0.15s;
    }
    .studio-layer:hover { border-color: #4C4966; }
    .studio-layer.active { border-color: #A879FF; background: #161224; }
    .comp-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; }
    .comp-card {
        padding: 10px; border: 1px solid #242333; border-radius: 8px; background: #08080D;
        color: #CBD5E1; font-size: 12px; font-weight: 600; text-align: left; cursor: pointer;
    }
    .comp-card:hover { border-color: #A879FF; background: #161224; color: #fff; }
    .preview-frame-wrap {
        flex: 1; background: #030305; border: 1px solid #242333; border-radius: 8px;
        display: flex; justify-content: center; overflow: auto; padding: 10px;
    }
    #studioPreviewFrame {
        width: 100%; height: 74vh; border: 1px solid #242333; border-radius: 8px; transition: width 0.2s ease;
        background: #020202;
    }
    .mobile-panel-bar { display: none; gap: 6px; margin-bottom: 10px; }
    .save-pill {
        font-size: 11px; padding: 4px 10px; border-radius: 999px;
        border: 1px solid #242333; background: #08080D; color: #92909F;
    }
    .save-pill.saving { color: #E9B96E; border-color: #E9B96E; }
    .save-pill.saved { color: #42D6A0; border-color: #42D6A0; }
    @media (max-width: 1024px) {
        .mobile-panel-bar { display: flex; }
        .studio-shell { grid-template-columns: 1fr; }
        .studio-col.mob-hidden { display: none; }
    }
</style>

<div class="studio-topbar">
    <div style="display:flex; gap:8px; align-items:center; flex-wrap:wrap;">
        <a href="{{ route('admin.website.index') }}" class="btn btn-default btn-sm"><i class="fa fa-arrow-left"></i> Studio</a>
        <a href="{{ route('admin.website.themes') }}" class="btn btn-default btn-sm"><i class="fa fa-th-large"></i> Templates</a>
        <select id="pageSwitcher" class="form-control input-sm" style="width:180px;">
            @foreach($pages as $p)
                <option value="{{ $p->id }}" {{ $currentPage && $currentPage->id === $p->id ? 'selected' : '' }}>
                    {{ $p->title }} ({{ $p->is_homepage ? '/' : '/' . $p->slug }})
                </option>
            @endforeach
        </select>
    </div>

    <div class="btn-group">
        <button type="button" class="btn btn-default btn-sm viewport-btn active" data-width="100%"><i class="fa fa-desktop"></i> Desktop</button>
        <button type="button" class="btn btn-default btn-sm viewport-btn" data-width="768px"><i class="fa fa-tablet"></i> Tablet</button>
        <button type="button" class="btn btn-default btn-sm viewport-btn" data-width="390px"><i class="fa fa-mobile"></i> Mobile</button>
    </div>

    <div style="display:flex; gap:8px; align-items:center; flex-wrap:wrap;">
        <span id="autosaveStatus" class="save-pill saved">Saved</span>
        <button type="button" id="undoBtn" class="btn btn-default btn-sm" disabled><i class="fa fa-undo"></i></button>
        <button type="button" id="redoBtn" class="btn btn-default btn-sm" disabled><i class="fa fa-repeat"></i></button>
        <button type="button" id="saveDraftBtn" class="btn btn-default btn-sm"><i class="fa fa-save"></i> Save Draft</button>
        <button type="button" id="publishPageBtn" class="btn btn-primary btn-sm"><i class="fa fa-rocket"></i> Publish</button>
        <a href="{{ url('/store') }}" target="_blank" class="btn btn-default btn-sm"><i class="fa fa-external-link"></i></a>
    </div>
</div>

@if($currentPage)
<div class="mobile-panel-bar">
    <button type="button" class="btn btn-default btn-sm mob-switch active" data-panel="leftPanel">Layers &amp; Add</button>
    <button type="button" class="btn btn-default btn-sm mob-switch" data-panel="centerPanel">Preview</button>
    <button type="button" class="btn btn-default btn-sm mob-switch" data-panel="rightPanel">Inspector</button>
</div>

<div class="studio-shell">
    {{-- LEFT SIDEBAR: Layers & Component Library --}}
    <div class="studio-col" id="leftPanel">
        <div class="studio-tabs">
            <button type="button" class="studio-tab active" data-left-tab="layersTab">Layers</button>
            <button type="button" class="studio-tab" data-left-tab="componentsTab">+ Components</button>
        </div>

        <div id="layersTab" style="display:flex; flex-direction:column; gap:8px;">
            <div id="sectionList" style="display:flex; flex-direction:column; gap:8px;"></div>
        </div>

        <div id="componentsTab" style="display:none;">
            <div style="font-size:11px; color:#92909F; margin-bottom:8px;">Click any component to append it to {{ $currentPage->title }}:</div>
            <div class="comp-grid">
                @foreach($sectionTypes as $typeKey => $typeLabel)
                    <button type="button" class="comp-card add-comp-btn" data-type="{{ $typeKey }}">
                        <i class="fa fa-plus-circle" style="color:#A879FF; margin-right:5px;"></i>{{ $typeLabel }}
                    </button>
                @endforeach
            </div>
        </div>
    </div>

    {{-- CENTER: Live Website Preview --}}
    <div class="studio-col mob-hidden" id="centerPanel" style="padding:10px;">
        <div class="preview-frame-wrap">
            <iframe id="studioPreviewFrame" src="{{ route('admin.website.preview', $currentPage->id) }}"></iframe>
        </div>
    </div>

    {{-- RIGHT SIDEBAR: Tabbed Section Inspector --}}
    <div class="studio-col mob-hidden" id="rightPanel">
        <div style="font-size:11px; text-transform:uppercase; letter-spacing:0.08em; color:#92909F;">Section Inspector</div>
        <div id="inspectorEmpty" class="text-muted small">Select a section from Layers to customize its content, style, layout variant, and responsive rules.</div>

        <div id="inspectorForm" style="display:none; flex-direction:column; gap:10px;">
            <div class="studio-tabs">
                <button type="button" class="studio-tab active" data-insp-tab="inspTabContent">Content</button>
                <button type="button" class="studio-tab" data-insp-tab="inspTabStyle">Style</button>
                <button type="button" class="studio-tab" data-insp-tab="inspTabLayout">Layout</button>
                <button type="button" class="studio-tab" data-insp-tab="inspTabResp">Mobile</button>
            </div>

            <div id="inspTabContent" style="display:flex; flex-direction:column; gap:8px;">
                <div class="form-group"><label>Section Label</label><input type="text" id="inspLabel" class="form-control input-sm"></div>
                <div class="form-group"><label>Eyebrow</label><input type="text" id="inspEyebrow" class="form-control input-sm"></div>
                <div class="form-group"><label>Title</label><input type="text" id="inspTitle" class="form-control input-sm"></div>
                <div class="form-group"><label>Subtitle</label><textarea id="inspSubtitle" rows="2" class="form-control input-sm"></textarea></div>
                <div class="form-group"><label>Primary Button Text</label><input type="text" id="inspCtaText" class="form-control input-sm"></div>
                <div class="form-group"><label>Primary Button URL</label><input type="text" id="inspCtaUrl" class="form-control input-sm"></div>
                <div class="form-group"><label>Secondary Button Text</label><input type="text" id="inspSecText" class="form-control input-sm"></div>
                <div class="form-group"><label>Secondary Button URL</label><input type="text" id="inspSecUrl" class="form-control input-sm"></div>
                <div class="form-group"><label>Items / Advanced JSON</label><textarea id="inspRawJson" rows="4" class="form-control input-sm" style="font-family:monospace; font-size:11px;"></textarea></div>
            </div>

            <div id="inspTabStyle" style="display:none; flex-direction:column; gap:8px;">
                <div class="form-group">
                    <label>Alignment</label>
                    <select id="inspAlignment" class="form-control input-sm">
                        <option value="center">Center</option>
                        <option value="left">Left</option>
                    </select>
                </div>
                <div class="form-group"><label>Padding Y (px)</label><input type="number" id="inspPaddingY" class="form-control input-sm"></div>
                <div class="form-group"><label>Background Color (optional)</label><input type="text" id="inspBgColor" class="form-control input-sm" placeholder="#08080D"></div>
                <div class="form-group">
                    <label>Background Image URL</label>
                    <input type="text" id="inspBgImage" class="form-control input-sm" placeholder="/uploads/website/...">
                    <input type="file" id="inspBgUpload" accept="image/*" style="margin-top:6px; font-size:11px;">
                </div>
                <div class="form-group">
                    <label>Card Radius Override</label>
                    <select id="inspCardRadius" class="form-control input-sm">
                        <option value="">Theme Default</option>
                        <option value="8px">Sharp (8px)</option>
                        <option value="14px">Modern (14px)</option>
                        <option value="22px">Pill (22px)</option>
                    </select>
                </div>
            </div>

            <div id="inspTabLayout" style="display:none; flex-direction:column; gap:8px;">
                <div class="form-group">
                    <label>Layout Variant</label>
                    <select id="inspVariant" class="form-control input-sm"></select>
                </div>
                <p class="text-muted small">Layout variants switch the section structure while keeping your content intact.</p>
            </div>

            <div id="inspTabResp" style="display:none; flex-direction:column; gap:8px;">
                <div class="checkbox checkbox-primary"><input id="inspVisible" type="checkbox"><label for="inspVisible" class="strong">Visible on page</label></div>
                <div class="checkbox checkbox-primary"><input id="inspHideMobile" type="checkbox"><label for="inspHideMobile">Hide on Mobile (&le;768px)</label></div>
                <div class="checkbox checkbox-primary"><input id="inspHideDesktop" type="checkbox"><label for="inspHideDesktop">Hide on Desktop (&gt;768px)</label></div>
                <div class="form-group"><label>Mobile Padding Y Override (px)</label><input type="number" id="inspMobilePadY" class="form-control input-sm" placeholder="e.g. 40"></div>
            </div>

            <div style="display:flex; gap:8px; margin-top:8px; border-top:1px solid #242333; padding-top:10px;">
                <button type="button" id="duplicateSectionBtn" class="btn btn-default btn-xs" style="flex:1;"><i class="fa fa-copy"></i> Duplicate</button>
                <button type="button" id="deleteSectionBtn" class="btn btn-danger btn-xs" style="flex:1;"><i class="fa fa-trash"></i> Remove</button>
            </div>
        </div>
    </div>
</div>
@endif
@endsection

@section('footer-scripts')
@parent
@if($currentPage)
<script>
(function () {
    const csrf = '{{ csrf_token() }}';
    const pageId = {{ $currentPage->id }};
    let sections = @json($currentPage->sections->values());
    let selectedId = sections.length ? sections[0].id : null;
    let undoStack = [];
    let redoStack = [];
    let hasUnsaved = false;
    let autosaveTimer = null;

    const VARIANTS = {
        hero: [['showcase_pill', 'Cloud Telemetry Showcase'], ['split_terminal', 'VPS CLI Terminal Split'], ['game_switcher', 'Game Switcher Hero'], ['hardware_grid', 'Bare-Metal Hardware Grid'], ['centered_clean', 'Clean Centered / Editorial']],
        plans: [['cards', 'Pricing Cards'], ['comparison_table', 'Comparison Table']],
        features: [['grid', 'Feature Grid'], ['bento', 'Bento Modules'], ['list_specs', 'Numbered Spec Rows']],
        stats: [['cards', 'Stat Cards'], ['strip', 'Left-Border Metric Strip']],
        faq: [['accordion', 'Stacked FAQ'], ['two_column', 'Two-Column FAQ']],
        cta: [['banner', 'Centered Banner'], ['split_card', 'Split CTA Card']],
    };

    const previewFrame = document.getElementById('studioPreviewFrame');
    const sectionList = document.getElementById('sectionList');
    const inspectorEmpty = document.getElementById('inspectorEmpty');
    const inspectorForm = document.getElementById('inspectorForm');
    const statusPill = document.getElementById('autosaveStatus');

    const fields = {
        label: document.getElementById('inspLabel'),
        eyebrow: document.getElementById('inspEyebrow'),
        title: document.getElementById('inspTitle'),
        subtitle: document.getElementById('inspSubtitle'),
        ctaText: document.getElementById('inspCtaText'),
        ctaUrl: document.getElementById('inspCtaUrl'),
        secText: document.getElementById('inspSecText'),
        secUrl: document.getElementById('inspSecUrl'),
        alignment: document.getElementById('inspAlignment'),
        paddingY: document.getElementById('inspPaddingY'),
        bgColor: document.getElementById('inspBgColor'),
        bgImage: document.getElementById('inspBgImage'),
        cardRadius: document.getElementById('inspCardRadius'),
        variant: document.getElementById('inspVariant'),
        rawJson: document.getElementById('inspRawJson'),
        visible: document.getElementById('inspVisible'),
        hideMobile: document.getElementById('inspHideMobile'),
        hideDesktop: document.getElementById('inspHideDesktop'),
        mobilePadY: document.getElementById('inspMobilePadY'),
    };

    window.addEventListener('beforeunload', function (e) {
        if (hasUnsaved) { e.preventDefault(); e.returnValue = ''; }
    });

    function setSaveState(state) {
        statusPill.className = 'save-pill ' + state;
        statusPill.textContent = state === 'saving' ? 'Saving...' : (state === 'saved' ? 'Saved' : 'Unsaved');
    }

    function reloadPreview() { previewFrame.src = '{{ route('admin.website.preview', $currentPage->id) }}?t=' + Date.now(); }

    function syncUndoButtons() {
        document.getElementById('undoBtn').disabled = undoStack.length === 0;
        document.getElementById('redoBtn').disabled = redoStack.length === 0;
    }

    function renderLayers() {
        sectionList.innerHTML = '';
        sections.forEach((sec, idx) => {
            const el = document.createElement('div');
            el.className = 'studio-layer' + (sec.id === selectedId ? ' active' : '');
            el.innerHTML = `
                <div style="min-width:0; opacity:${sec.is_visible ? '1' : '0.45'};">
                    <div style="font-size:12px; font-weight:600; color:#F5F3FA; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">${sec.label}</div>
                    <div style="font-size:10px; color:#92909F; text-transform:uppercase;">${sec.type}</div>
                </div>
                <div style="display:flex; gap:3px;">
                    <button type="button" class="btn btn-default btn-xs move-up" data-idx="${idx}" title="Move up"><i class="fa fa-arrow-up"></i></button>
                    <button type="button" class="btn btn-default btn-xs move-dn" data-idx="${idx}" title="Move down"><i class="fa fa-arrow-down"></i></button>
                </div>`;
            el.addEventListener('click', (e) => {
                if (e.target.closest('button')) return;
                selectedId = sec.id;
                renderLayers();
                loadInspector();
            });
            sectionList.appendChild(el);
        });

        sectionList.querySelectorAll('.move-up').forEach(b => b.addEventListener('click', () => moveSection(Number(b.dataset.idx), -1)));
        sectionList.querySelectorAll('.move-dn').forEach(b => b.addEventListener('click', () => moveSection(Number(b.dataset.idx), 1)));
    }

    function loadInspector() {
        const sec = sections.find(s => s.id === selectedId);
        if (!sec) { inspectorEmpty.style.display = 'block'; inspectorForm.style.display = 'none'; return; }
        inspectorEmpty.style.display = 'none';
        inspectorForm.style.display = 'flex';
        const cfg = sec.draft_config || {};
        fields.label.value = sec.label || '';
        fields.eyebrow.value = cfg.eyebrow || '';
        fields.title.value = cfg.title || '';
        fields.subtitle.value = cfg.subtitle || '';
        fields.ctaText.value = cfg.cta_text || '';
        fields.ctaUrl.value = cfg.cta_url || '';
        fields.secText.value = cfg.secondary_text || '';
        fields.secUrl.value = cfg.secondary_url || '';
        fields.alignment.value = cfg.alignment || 'center';
        fields.paddingY.value = cfg.padding_y || 84;
        fields.bgColor.value = cfg.bg_color || '';
        fields.bgImage.value = cfg.bg_image || '';
        fields.cardRadius.value = cfg.card_radius || '';
        fields.visible.checked = !!sec.is_visible;
        fields.hideMobile.checked = !!cfg.hide_mobile;
        fields.hideDesktop.checked = !!cfg.hide_desktop;
        fields.mobilePadY.value = cfg.mobile_padding_y || '';
        fields.rawJson.value = JSON.stringify(cfg, null, 2);

        const opts = VARIANTS[sec.type] || [['default', 'Default Layout']];
        fields.variant.innerHTML = opts.map(([v, lbl]) => `<option value="${v}">${lbl}</option>`).join('');
        fields.variant.value = cfg.variant || opts[0][0];
    }

    function collectConfigFromFields(sec) {
        let cfg = Object.assign({}, sec.draft_config || {});
        try {
            const parsed = JSON.parse(fields.rawJson.value || '{}');
            if (parsed && typeof parsed === 'object') cfg = parsed;
        } catch (e) {}
        cfg.eyebrow = fields.eyebrow.value;
        cfg.title = fields.title.value;
        cfg.subtitle = fields.subtitle.value;
        cfg.cta_text = fields.ctaText.value;
        cfg.cta_url = fields.ctaUrl.value;
        cfg.secondary_text = fields.secText.value;
        cfg.secondary_url = fields.secUrl.value;
        cfg.alignment = fields.alignment.value;
        cfg.padding_y = Number(fields.paddingY.value || 84);
        cfg.bg_color = fields.bgColor.value;
        cfg.bg_image = fields.bgImage.value;
        cfg.card_radius = fields.cardRadius.value;
        cfg.variant = fields.variant.value;
        cfg.hide_mobile = fields.hideMobile.checked;
        cfg.hide_desktop = fields.hideDesktop.checked;
        cfg.mobile_padding_y = fields.mobilePadY.value ? Number(fields.mobilePadY.value) : null;
        return cfg;
    }

    async function saveCurrentSection(recordHistory = true) {
        const sec = sections.find(s => s.id === selectedId);
        if (!sec) return;
        setSaveState('saving');
        if (recordHistory) {
            undoStack.push(JSON.stringify(sec));
            redoStack = [];
            syncUndoButtons();
        }
        const cfg = collectConfigFromFields(sec);
        const res = await fetch('/admin/website/sections/' + sec.id, {
            method: 'PATCH',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
            body: JSON.stringify({ config: cfg, label: fields.label.value, is_visible: fields.visible.checked }),
        });
        if (res.ok) {
            const data = await res.json();
            Object.assign(sec, data.section);
            hasUnsaved = false;
            setSaveState('saved');
            renderLayers();
            reloadPreview();
        }
    }

    function scheduleAutosave() {
        hasUnsaved = true;
        setSaveState('');
        clearTimeout(autosaveTimer);
        autosaveTimer = setTimeout(() => saveCurrentSection(true), 1200);
    }

    Object.values(fields).forEach(el => {
        if (!el || el === fields.rawJson) return;
        el.addEventListener('input', scheduleAutosave);
        el.addEventListener('change', scheduleAutosave);
    });

    async function moveSection(idx, delta) {
        const target = idx + delta;
        if (target < 0 || target >= sections.length) return;
        const [item] = sections.splice(idx, 1);
        sections.splice(target, 0, item);
        renderLayers();
        await fetch('{{ route('admin.website.sections.reorder', $currentPage->id) }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
            body: JSON.stringify({ order: sections.map(s => s.id) }),
        });
        reloadPreview();
    }

    // Tabs: Left, Inspector, Mobile Switcher, Viewport
    document.querySelectorAll('[data-left-tab]').forEach(btn => btn.addEventListener('click', () => {
        document.querySelectorAll('[data-left-tab]').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        document.getElementById('layersTab').style.display = btn.dataset.leftTab === 'layersTab' ? 'flex' : 'none';
        document.getElementById('componentsTab').style.display = btn.dataset.leftTab === 'componentsTab' ? 'block' : 'none';
    }));
    document.querySelectorAll('[data-insp-tab]').forEach(btn => btn.addEventListener('click', () => {
        document.querySelectorAll('[data-insp-tab]').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        ['inspTabContent', 'inspTabStyle', 'inspTabLayout', 'inspTabResp'].forEach(id => {
            document.getElementById(id).style.display = id === btn.dataset.inspTab ? 'flex' : 'none';
        });
    }));
    document.querySelectorAll('.mob-switch').forEach(btn => btn.addEventListener('click', () => {
        document.querySelectorAll('.mob-switch').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        ['leftPanel', 'centerPanel', 'rightPanel'].forEach(id => {
            document.getElementById(id).classList.toggle('mob-hidden', id !== btn.dataset.panel);
        });
    }));
    document.querySelectorAll('.viewport-btn').forEach(btn => btn.addEventListener('click', () => {
        document.querySelectorAll('.viewport-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        previewFrame.style.width = btn.dataset.width;
    }));

    document.getElementById('pageSwitcher').addEventListener('change', (e) => {
        window.location.href = '{{ route('admin.website.editor') }}?page_id=' + e.target.value;
    });

    document.querySelectorAll('.add-comp-btn').forEach(btn => btn.addEventListener('click', async () => {
        const res = await fetch('{{ route('admin.website.sections.add', $currentPage->id) }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
            body: JSON.stringify({ type: btn.dataset.type }),
        });
        if (res.ok) {
            const data = await res.json();
            sections.push(data.section);
            selectedId = data.section.id;
            renderLayers();
            loadInspector();
            reloadPreview();
        }
    }));

    document.getElementById('duplicateSectionBtn').addEventListener('click', async () => {
        if (!selectedId) return;
        const res = await fetch('/admin/website/sections/' + selectedId + '/duplicate', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
        });
        if (res.ok) {
            const data = await res.json();
            sections.push(data.section);
            selectedId = data.section.id;
            renderLayers();
            loadInspector();
            reloadPreview();
        }
    });

    document.getElementById('deleteSectionBtn').addEventListener('click', async () => {
        if (!selectedId) return;
        const res = await fetch('/admin/website/sections/' + selectedId, {
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
        });
        if (res.ok) {
            sections = sections.filter(s => s.id !== selectedId);
            selectedId = sections.length ? sections[0].id : null;
            renderLayers();
            loadInspector();
            reloadPreview();
        }
    });

    document.getElementById('inspBgUpload').addEventListener('change', async (e) => {
        const file = e.target.files[0];
        if (!file) return;
        const fd = new FormData();
        fd.append('file', file);
        const res = await fetch('{{ route('admin.website.media.upload') }}', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
            body: fd,
        });
        if (res.ok) {
            const data = await res.json();
            fields.bgImage.value = data.url;
            scheduleAutosave();
        }
    });

    document.getElementById('saveDraftBtn').addEventListener('click', () => saveCurrentSection(true));
    document.getElementById('publishPageBtn').addEventListener('click', async () => {
        await saveCurrentSection(false);
        const res = await fetch('{{ route('admin.website.pages.publish', $currentPage->id) }}', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
        });
        if (res.ok) { alert('Page published live!'); }
    });

    document.getElementById('undoBtn').addEventListener('click', async () => {
        if (!undoStack.length) return;
        const prev = JSON.parse(undoStack.pop());
        const curr = sections.find(s => s.id === prev.id);
        if (curr) redoStack.push(JSON.stringify(curr));
        selectedId = prev.id;
        Object.assign(curr, prev);
        loadInspector();
        await saveCurrentSection(false);
        syncUndoButtons();
    });
    document.getElementById('redoBtn').addEventListener('click', async () => {
        if (!redoStack.length) return;
        const next = JSON.parse(redoStack.pop());
        const curr = sections.find(s => s.id === next.id);
        if (curr) undoStack.push(JSON.stringify(curr));
        selectedId = next.id;
        Object.assign(curr, next);
        loadInspector();
        await saveCurrentSection(false);
        syncUndoButtons();
    });

    renderLayers();
    loadInspector();
    syncUndoButtons();
})();
</script>
@endif
@endsection
