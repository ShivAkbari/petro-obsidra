@extends('layouts.admin')

@section('title')
    Webhooks &amp; Audit Logs
@endsection

@section('content-header')
    <h1>Webhooks &amp; Audit Logs<small>Monitor incoming Razorpay/Cashfree webhooks and OBSIDRA security audit events.</small></h1>
    <ol class="breadcrumb">
        <li><a href="{{ route('admin.index') }}">Admin</a></li>
        <li><a href="{{ route('admin.website.index') }}">Website Studio</a></li>
        <li class="active">Logs</li>
    </ol>
@endsection

@section('content')
<div class="row">
    <div class="col-xs-12">
        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title">Recent Webhook Events</h3>
            </div>
            <div class="box-body table-responsive no-padding">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>UUID</th>
                            <th>Source</th>
                            <th>Event Type</th>
                            <th>Status</th>
                            <th>Attempts</th>
                            <th>Created</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($webhooks as $wh)
                            <tr>
                                <td><code>{{ $wh->event_uuid }}</code></td>
                                <td>{{ ucfirst($wh->source) }}</td>
                                <td><code>{{ $wh->event_type }}</code></td>
                                <td><span class="label {{ $wh->status === 'processed' ? 'label-success' : 'label-info' }}">{{ $wh->status }}</span></td>
                                <td>{{ $wh->attempts }} / {{ $wh->max_attempts }}</td>
                                <td>{{ optional($wh->created_at)->toDateTimeString() }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-muted">No webhook events recorded yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-xs-12">
        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title">Integration &amp; Security Audit Logs</h3>
            </div>
            <div class="box-body table-responsive no-padding">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Integration</th>
                            <th>Action</th>
                            <th>Actor</th>
                            <th>Target</th>
                            <th>Status</th>
                            <th>Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($audits as $log)
                            <tr>
                                <td>{{ $log->integration_key }}</td>
                                <td><code>{{ $log->action }}</code></td>
                                <td>{{ $log->actor_type }} {{ $log->actor_id ? '(' . $log->actor_id . ')' : '' }}</td>
                                <td>{{ $log->target_type }} {{ $log->target_id ? ':' . $log->target_id : '' }}</td>
                                <td><span class="label {{ $log->status === 'denied' ? 'label-danger' : 'label-success' }}">{{ $log->status }}</span></td>
                                <td>{{ optional($log->created_at)->toDateTimeString() }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-muted">No audit logs recorded yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
