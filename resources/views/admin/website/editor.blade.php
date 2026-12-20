@extends('layouts.admin')

@section('title')
    Visual Website Editor
@endsection

@section('content-header')
    <h1>Visual Website Editor<small>{{ $currentPage?->title ?? 'No Page' }} ({{ $activeTheme->name }} Theme)</small></h1>
@endsection

@section('content')
<style>
    .studio-shell {
        display: grid;
        grid-template-columns: 270px 1fr 310px;
        gap: 14px;
        min-height: 76vh;
    }
    .studio-col {
        background: #0B0B12;
        border: 1px solid #242333;
        border-radius: 10px;
        padding: 14px;
        display: flex;
        flex-direction: column;
        gap: 12px;
    }
    .studio-layer {
        padding: 9px 10px;
        border: 1px solid #242333;
        border-radius: 8px;
        background: #08080D;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 6px;
    }
    .studio-layer.active {
        border-color: #A879FF;
        background: #161224;
    }
    .preview-frame-wrap {
        flex: 1;
        background: #030305;
        border: 1px solid #242333;
        border-radius: 8px;
        display: flex;
        justify-content: center;
        overflow: hidden;
    }
    #studioPreviewFrame {
        width: 100%;
        height: 72vh;
        border: 0;
        transition: width 0.2s ease;
    }
</style>

<div class="box box-primary" style="margin-bottom: 12px;">
    <div class="box-body" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
        <div style="display:flex; gap:8px; align-items:center;">
            <a href="{{ route('admin.website.index') }}" class="btn btn-default btn-sm"><i class="fa fa-arrow-left"></i> Back</a>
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

        <div style="display:flex; gap:8px;">
            <button type="button" id="undoBtn" class="btn btn-default btn-sm" disabled><i class="fa fa-undo"></i> Undo</button>
            <button type="button" id="redoBtn" class="btn btn-default btn-sm" disabled><i class="fa fa-repeat"></i> Redo</button>
            <button type="button" id="saveDraftBtn" class="btn btn-default btn-sm"><i class="fa fa-save"></i> Save Draft</button>
            <button type="button" id="publishPageBtn" class="btn btn-primary btn-sm"><i class="fa fa-rocket"></i> Publish</button>
        </div>
    </div>
</div>

@if($currentPage)
<div class="studio-shell">
    {{-- LEFT SIDEBAR: Sections & Component Library --}}
    <div class="studio-col">
        <div style="font-size:11px; text-transform:uppercase; letter-spacing:0.08em; color:#92909F;">Page Sections</div>
        <div id="sectionList" style="display:flex; flex-direction:column; gap:8px;"></div>

        <hr style="border-color:#242333; margin:6px 0;">
        <div style="font-size:11px; text-transform:uppercase; letter-spacing:0.08em; color:#92909F;">Add Component</div>
        <div style="display:flex; gap:6px;">
            <select id="newSectionType" class="form-control input-sm">
                @foreach($sectionTypes as $typeKey => $typeLabel)
                    <option value="{{ $typeKey }}">{{ $typeLabel }}</option>
                @endforeach
            </select>
            <button type="button" id="addSectionBtn" class="btn btn-primary btn-sm"><i class="fa fa-plus"></i></button>
        </div>
    </div>

    {{-- MIDDLE: Live Website Preview --}}
    <div class="studio-col" style="padding:10px;">
        <div class="preview-frame-wrap">
            <iframe id="studioPreviewFrame" src="{{ route('admin.website.preview', $currentPage->id) }}"></iframe>
        </div>
    </div>

    {{-- RIGHT SIDEBAR: Section Inspector --}}
    <div class="studio-col">
        <div style="font-size:11px; text-transform:uppercase; letter-spacing:0.08em; color:#92909F;">Section Settings</div>
        <div id="inspectorEmpty" class="text-muted small">Select a section on the left to edit its content.</div>
        <div id="inspectorForm" style="display:none; flex-direction:column; gap:10px;">
            <div class="form-group">
                <label>Section Label</label>
                <input type="text" id="inspLabel" class="form-control input-sm">
            </div>
            <div class="form-group">
                <label>Eyebrow</label>
                <input type="text" id="inspEyebrow" class="form-control input-sm">
            </div>
            <div class="form-group">
                <label>Title</label>
                <input type="text" id="inspTitle" class="form-control input-sm">
            </div>
            <div class="form-group">
                <label>Subtitle</label>
                <textarea id="inspSubtitle" rows="2" class="form-control input-sm"></textarea>
            </div>
            <div class="form-group">
                <label>Primary Button Text</label>
                <input type="text" id="inspCtaText" class="form-control input-sm">
            </div>
            <div class="form-group">
                <label>Primary Button URL</label>
                <input type="text" id="inspCtaUrl" class="form-control input-sm">
            </div>
            <div class="form-group">
                <label>Alignment</label>
                <select id="inspAlignment" class="form-control input-sm">
                    <option value="center">Center</option>
                    <option value="left">Left</option>
                </select>
            </div>
            <div class="form-group">
                <label>Padding Y (px)</label>
                <input type="number" id="inspPaddingY" class="form-control input-sm">
            </div>
            <div class="form-group">
                <label>Raw JSON Config (items/advanced)</label>
                <textarea id="inspRawJson" rows="5" class="form-control input-sm" style="font-family:monospace; font-size:11px;"></textarea>
            </div>
            <div class="checkbox checkbox-primary no-margin-bottom">
                <input id="inspVisible" type="checkbox">
                <label for="inspVisible" class="strong">Visible on page</label>
            </div>
            <button type="button" id="deleteSectionBtn" class="btn btn-danger btn-xs" style="margin-top:8px;">
                <i class="fa fa-trash"></i> Remove Section
            </button>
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
    let sections = @json($currentPage->sections);
    let selectedId = sections.length ? sections[0].id : null;
    const undoStack = [];
    const redoStack = [];

    function snapshotState() {
        undoStack.push(JSON.stringify(sections));
        if (undoStack.length > 30) undoStack.shift();
        redoStack.length = 0;
        syncUndoButtons();
    }

    function syncUndoButtons() {
        document.getElementById('undoBtn').disabled = undoStack.length === 0;
        document.getElementById('redoBtn').disabled = redoStack.length === 0;
    }

    function reloadPreview() {
        const frame = document.getElementById('studioPreviewFrame');
        frame.src = '{{ route('admin.website.preview', $currentPage->id) }}?t=' + Date.now();
    }

    function renderLayers() {
        const list = document.getElementById('sectionList');
        list.innerHTML = '';
        sections.forEach((sec, idx) => {
            const el = document.createElement('div');
            el.className = 'studio-layer' + (sec.id === selectedId ? ' active' : '');
            el.innerHTML = `
                <div style="overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
                    <strong style="font-size:12px;">${sec.label}</strong>
                    <div style="font-size:10px; color:#92909F;">${sec.type}${sec.is_visible ? '' : ' (hidden)'}</div>
                </div>
                <div style="display:flex; gap:3px;">
                    <button type="button" class="btn btn-xs btn-default move-up" data-idx="${idx}" ${idx === 0 ? 'disabled' : ''}>↑</button>
                    <button type="button" class="btn btn-xs btn-default move-dn" data-idx="${idx}" ${idx === sections.length - 1 ? 'disabled' : ''}>↓</button>
                </div>
            `;
            el.addEventListener('click', (e) => {
                if (e.target.classList.contains('move-up') || e.target.classList.contains('move-dn')) return;
                selectedId = sec.id;
                renderLayers();
                loadInspector();
            });
            list.appendChild(el);
        });

        list.querySelectorAll('.move-up').forEach(btn => btn.addEventListener('click', () => moveSection(parseInt(btn.dataset.idx, 10), -1)));
        list.querySelectorAll('.move-dn').forEach(btn => btn.addEventListener('click', () => moveSection(parseInt(btn.dataset.idx, 10), 1)));
    }

    function moveSection(idx, delta) {
        const target = idx + delta;
        if (target < 0 || target >= sections.length) return;
        snapshotState();
        const item = sections.splice(idx, 1)[0];
        sections.splice(target, 0, item);
        renderLayers();
        fetch('/admin/website/pages/' + pageId + '/reorder', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf },
            body: JSON.stringify({ order: sections.map(s => s.id) })
        }).then(reloadPreview);
    }

    function loadInspector() {
        const sec = sections.find(s => s.id === selectedId);
        if (!sec) {
            document.getElementById('inspectorEmpty').style.display = 'block';
            document.getElementById('inspectorForm').style.display = 'none';
            return;
        }
        document.getElementById('inspectorEmpty').style.display = 'none';
        document.getElementById('inspectorForm').style.display = 'flex';
        const cfg = sec.draft_config || {};
        document.getElementById('inspLabel').value = sec.label || '';
        document.getElementById('inspEyebrow').value = cfg.eyebrow || '';
        document.getElementById('inspTitle').value = cfg.title || '';
        document.getElementById('inspSubtitle').value = cfg.subtitle || '';
        document.getElementById('inspCtaText').value = cfg.cta_text || '';
        document.getElementById('inspCtaUrl').value = cfg.cta_url || '';
        document.getElementById('inspAlignment').value = cfg.alignment || 'center';
        document.getElementById('inspPaddingY').value = cfg.padding_y || 80;
        document.getElementById('inspVisible').checked = !!sec.is_visible;
        document.getElementById('inspRawJson').value = JSON.stringify(cfg, null, 2);
    }

    function saveCurrentDraft() {
        const sec = sections.find(s => s.id === selectedId);
        if (!sec) return Promise.resolve();
        snapshotState();
        let cfg = {};
        try {
            cfg = JSON.parse(document.getElementById('inspRawJson').value || '{}');
        } catch (e) {
            cfg = Object.assign({}, sec.draft_config || {});
        }
        if (document.getElementById('inspEyebrow').value !== '') cfg.eyebrow = document.getElementById('inspEyebrow').value;
        if (document.getElementById('inspTitle').value !== '') cfg.title = document.getElementById('inspTitle').value;
        if (document.getElementById('inspSubtitle').value !== '') cfg.subtitle = document.getElementById('inspSubtitle').value;
        if (document.getElementById('inspCtaText').value !== '') cfg.cta_text = document.getElementById('inspCtaText').value;
        if (document.getElementById('inspCtaUrl').value !== '') cfg.cta_url = document.getElementById('inspCtaUrl').value;
        cfg.alignment = document.getElementById('inspAlignment').value;
        cfg.padding_y = document.getElementById('inspPaddingY').value || '80';

        sec.label = document.getElementById('inspLabel').value || sec.label;
        sec.is_visible = document.getElementById('inspVisible').checked;
        sec.draft_config = cfg;

        return fetch('/admin/website/sections/' + sec.id, {
            method: 'PATCH',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf },
            body: JSON.stringify({ label: sec.label, is_visible: sec.is_visible, config: cfg })
        }).then(() => {
            renderLayers();
            loadInspector();
            reloadPreview();
        });
    }

    document.getElementById('saveDraftBtn').addEventListener('click', () => {
        saveCurrentDraft().then(() => $.notify({ message: 'Draft saved.' }, { type: 'success' }));
    });

    document.getElementById('publishPageBtn').addEventListener('click', () => {
        saveCurrentDraft().then(() => {
            return fetch('/admin/website/pages/' + pageId + '/publish', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf }
            });
        }).then(() => $.notify({ message: 'Website page published live!' }, { type: 'success' }));
    });

    document.getElementById('addSectionBtn').addEventListener('click', () => {
        const type = document.getElementById('newSectionType').value;
        fetch('/admin/website/pages/' + pageId + '/sections', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf },
            body: JSON.stringify({ type })
        }).then(r => r.json()).then(data => {
            snapshotState();
            sections.push(data.section);
            selectedId = data.section.id;
            renderLayers();
            loadInspector();
            reloadPreview();
        });
    });

    document.getElementById('deleteSectionBtn').addEventListener('click', () => {
        if (!selectedId || !confirm('Remove this section?')) return;
        fetch('/admin/website/sections/' + selectedId, {
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': csrf }
        }).then(() => {
            snapshotState();
            sections = sections.filter(s => s.id !== selectedId);
            selectedId = sections.length ? sections[0].id : null;
            renderLayers();
            loadInspector();
            reloadPreview();
        });
    });

    document.getElementById('undoBtn').addEventListener('click', () => {
        if (!undoStack.length) return;
        redoStack.push(JSON.stringify(sections));
        sections = JSON.parse(undoStack.pop());
        syncUndoButtons();
        renderLayers();
        loadInspector();
    });

    document.getElementById('redoBtn').addEventListener('click', () => {
        if (!redoStack.length) return;
        undoStack.push(JSON.stringify(sections));
        sections = JSON.parse(redoStack.pop());
        syncUndoButtons();
        renderLayers();
        loadInspector();
    });

    document.getElementById('pageSwitcher').addEventListener('change', (e) => {
        window.location.href = '{{ route('admin.website.editor') }}?page_id=' + e.target.value;
    });

    document.querySelectorAll('.viewport-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.viewport-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            document.getElementById('studioPreviewFrame').style.width = btn.dataset.width;
        });
    });

    renderLayers();
    loadInspector();
})();
</script>
@endif
@endsection
