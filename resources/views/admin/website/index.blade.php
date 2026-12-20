@extends('layouts.admin')

@section('title')
    Website Management
@endsection

@section('content-header')
    <h1>Website Management<small>Control your public OBSIDRA website, themes, pages, and visible hosting plans.</small></h1>
    <ol class="breadcrumb">
        <li><a href="{{ route('admin.index') }}">Admin</a></li>
        <li class="active">Website Studio</li>
    </ol>
@endsection

@section('content')
<div class="row">
    <div class="col-md-4">
        <div class="info-box bg-black">
            <span class="info-box-icon bg-green"><i class="fa fa-paint-brush"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Active Theme</span>
                <span class="info-box-number">{{ $activeTheme->name }}</span>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="info-box bg-black">
            <span class="info-box-icon bg-green"><i class="fa fa-file-text-o"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Website Pages</span>
                <span class="info-box-number">{{ $pages->count() }}</span>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="box box-primary">
            <div class="box-body" style="display:flex; gap:10px; flex-wrap:wrap; align-items:center;">
                <a href="{{ route('admin.website.editor') }}" class="btn btn-primary btn-sm"><i class="fa fa-columns"></i> Open Visual Editor</a>
                <a href="{{ route('admin.website.themes') }}" class="btn btn-default btn-sm"><i class="fa fa-sliders"></i> Themes &amp; Branding</a>
                <a href="{{ route('admin.website.logs') }}" class="btn btn-default btn-sm"><i class="fa fa-shield"></i> Webhooks &amp; Audit</a>
                <a href="{{ url('/store') }}" target="_blank" class="btn btn-default btn-sm"><i class="fa fa-external-link"></i> View Public Site</a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-7">
        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title">Pages</h3>
            </div>
            <div class="box-body table-responsive no-padding">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>URL Slug</th>
                            <th>Sections</th>
                            <th>Status</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pages as $page)
                            <tr>
                                <td><strong>{{ $page->title }}</strong> @if($page->is_homepage)<span class="label label-info">Home</span>@endif</td>
                                <td><code>{{ $page->is_homepage ? '/' : '/' . $page->slug }}</code></td>
                                <td>{{ $page->sections_count }}</td>
                                <td>
                                    <span class="label {{ $page->is_published ? 'label-success' : 'label-default' }}">
                                        {{ $page->is_published ? 'Published' : 'Draft' }}
                                    </span>
                                </td>
                                <td class="text-right">
                                    <a href="{{ route('admin.website.editor', ['page_id' => $page->id]) }}" class="btn btn-xs btn-primary">
                                        <i class="fa fa-pencil"></i> Edit in Studio
                                    </a>
                                    @if(!$page->is_homepage)
                                        <form method="POST" action="{{ route('admin.website.pages.delete', $page->id) }}" style="display:inline-block;" onsubmit="return confirm('Delete this page?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-xs btn-danger"><i class="fa fa-trash"></i></button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-5">
        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title">Create Page</h3>
            </div>
            <form method="POST" action="{{ route('admin.website.pages.store') }}">
                @csrf
                <div class="box-body">
                    <div class="form-group">
                        <label>Page Title</label>
                        <input type="text" name="title" class="form-control" required placeholder="e.g. VPS Hosting">
                    </div>
                    <div class="form-group">
                        <label>URL Slug (optional)</label>
                        <input type="text" name="slug" class="form-control" placeholder="vps-hosting">
                    </div>
                    <div class="form-group">
                        <label>SEO Title</label>
                        <input type="text" name="seo_title" class="form-control" placeholder="VPS Hosting — OBSIDRA">
                    </div>
                    <div class="form-group">
                        <label>SEO Description</label>
                        <input type="text" name="seo_description" class="form-control" placeholder="High-performance NVMe VPS servers.">
                    </div>
                    <div class="checkbox checkbox-primary no-margin-bottom">
                        <input type="hidden" name="is_published" value="0">
                        <input id="newPagePub" type="checkbox" name="is_published" value="1" checked>
                        <label for="newPagePub" class="strong">Publish immediately</label>
                    </div>
                </div>
                <div class="box-footer">
                    <button type="submit" class="btn btn-primary btn-sm pull-right">Create &amp; Open Editor</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-xs-12">
        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title">Hosting Plans on Public Website</h3>
            </div>
            <div class="box-body table-responsive no-padding">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Plan</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Show on Website</th>
                            <th>Recommended</th>
                            <th>Badge Text</th>
                            <th>Order</th>
                            <th class="text-right">Save</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($planRows as $row)
                            <tr>
                                <form method="POST" action="{{ route('admin.website.plans.display', $row['plan']->id) }}">
                                    @csrf
                                    <td><strong>{{ $row['plan']->name }}</strong></td>
                                    <td>{{ $row['plan']->category->name ?? '-' }}</td>
                                    <td>{{ $row['plan']->formattedPrice() }}</td>
                                    <td>
                                        <input type="hidden" name="show_on_website" value="0">
                                        <input type="checkbox" name="show_on_website" value="1" {{ $row['show_on_website'] ? 'checked' : '' }}>
                                    </td>
                                    <td>
                                        <input type="hidden" name="is_recommended" value="0">
                                        <input type="checkbox" name="is_recommended" value="1" {{ $row['is_recommended'] ? 'checked' : '' }}>
                                    </td>
                                    <td><input type="text" name="badge_text" value="{{ $row['badge_text'] }}" class="form-control input-sm" placeholder="Popular"></td>
                                    <td style="width:90px;"><input type="number" min="0" name="display_order" value="{{ $row['display_order'] }}" class="form-control input-sm"></td>
                                    <td class="text-right"><button type="submit" class="btn btn-xs btn-primary">Save</button></td>
                                </form>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
