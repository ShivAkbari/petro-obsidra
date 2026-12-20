@extends('layouts.admin')

@section('title')
    Themes &amp; Branding
@endsection

@section('content-header')
    <h1>Themes &amp; Branding<small>Switch website templates and customize colors, header, footer, and logos.</small></h1>
    <ol class="breadcrumb">
        <li><a href="{{ route('admin.index') }}">Admin</a></li>
        <li><a href="{{ route('admin.website.index') }}">Website Studio</a></li>
        <li class="active">Themes</li>
    </ol>
@endsection

@section('content')
<div class="row">
    @foreach($themes as $theme)
        <div class="col-md-3">
            <div class="box {{ $theme->is_active ? 'box-success' : 'box-primary' }}">
                <div class="box-header with-border">
                    <h3 class="box-title">{{ $theme->name }}</h3>
                    @if($theme->is_active)
                        <span class="label label-success pull-right">Active</span>
                    @endif
                </div>
                <div class="box-body">
                    <div style="height:46px; border-radius:6px; border:1px solid {{ $theme->design_tokens['border_color'] ?? '#242333' }}; background:{{ $theme->design_tokens['bg_primary'] ?? '#030305' }}; display:flex; align-items:center; justify-content:space-between; padding:0 12px; margin-bottom:10px;">
                        <span style="color:{{ $theme->design_tokens['text_primary'] ?? '#fff' }}; font-size:12px; font-weight:600;">{{ $theme->name }}</span>
                        <span style="width:14px; height:14px; border-radius:999px; background:{{ $theme->design_tokens['accent_primary'] ?? '#7950D8' }};"></span>
                    </div>
                    <p class="text-muted small">{{ $theme->description }}</p>
                </div>
                <div class="box-footer">
                    @if(!$theme->is_active)
                        <form method="POST" action="{{ route('admin.website.themes.activate', $theme->key) }}">
                            @csrf
                            <button type="submit" class="btn btn-primary btn-xs btn-block">Activate {{ $theme->name }}</button>
                        </form>
                    @else
                        <a href="{{ url('/store') }}" target="_blank" class="btn btn-default btn-xs btn-block">Preview Active Site</a>
                    @endif
                </div>
            </div>
        </div>
    @endforeach
</div>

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
