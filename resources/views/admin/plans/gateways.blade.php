@extends('layouts.admin')

@section('title')
    Payment Gateways (Razorpay &amp; Cashfree)
@endsection

@section('content-header')
    <h1>Payment Gateways<small>Configure encrypted Razorpay and Cashfree API keys for plan purchases.</small></h1>
    <ol class="breadcrumb">
        <li><a href="{{ route('admin.index') }}">Admin</a></li>
        <li><a href="{{ route('admin.plans.index') }}">Plans &amp; Websites</a></li>
        <li class="active">Payment Gateways</li>
    </ol>
@endsection

@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title">Razorpay</h3>
                <div class="box-tools">
                    <span class="label {{ $gateways['razorpay']['is_enabled'] ? 'label-success' : 'label-default' }}">
                        {{ $gateways['razorpay']['is_enabled'] ? 'Enabled' : 'Disabled' }}
                    </span>
                </div>
            </div>
            <form method="POST" action="{{ route('admin.plans.gateways.save', 'razorpay') }}">
                @csrf
                <div class="box-body">
                    <div class="form-group">
                        <label for="rzpKeyId">Razorpay Key ID</label>
                        <input type="text" id="rzpKeyId" name="key_id" class="form-control" autocomplete="off"
                            placeholder="{{ $gateways['razorpay']['has_key_id'] ? 'Saved (' . $gateways['razorpay']['key_id_masked'] . ') — leave blank to keep' : 'rzp_live_...' }}">
                    </div>
                    <div class="form-group">
                        <label for="rzpKeySecret">Razorpay Key Secret</label>
                        <input type="password" id="rzpKeySecret" name="key_secret" class="form-control" autocomplete="new-password"
                            placeholder="{{ $gateways['razorpay']['has_key_secret'] ? 'Encrypted & saved — leave blank to keep' : 'Enter Razorpay Key Secret' }}">
                    </div>
                    <div class="form-group">
                        <label for="rzpWebhookSecret">Webhook Secret (optional)</label>
                        <input type="password" id="rzpWebhookSecret" name="webhook_secret" class="form-control" autocomplete="new-password"
                            placeholder="{{ $gateways['razorpay']['has_webhook_secret'] ? 'Encrypted & saved — leave blank to keep' : 'Enter Razorpay Webhook Secret' }}">
                    </div>
                    <div class="form-group">
                        <div class="checkbox checkbox-primary no-margin-bottom">
                            <input type="hidden" name="is_enabled" value="0">
                            <input id="rzpEnabled" type="checkbox" name="is_enabled" value="1" {{ $gateways['razorpay']['is_enabled'] ? 'checked' : '' }}>
                            <label for="rzpEnabled" class="strong">Enable Razorpay for Plan Checkout</label>
                        </div>
                    </div>
                </div>
                <div class="box-footer">
                    <small class="text-muted">Keys are encrypted with AES-256-CBC and never readable after saving.</small>
                    <button type="submit" class="btn btn-primary btn-sm pull-right">Save Razorpay</button>
                </div>
            </form>
        </div>
    </div>

    <div class="col-md-6">
        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title">Cashfree</h3>
                <div class="box-tools">
                    <span class="label {{ $gateways['cashfree']['is_enabled'] ? 'label-success' : 'label-default' }}">
                        {{ $gateways['cashfree']['is_enabled'] ? 'Enabled' : 'Disabled' }}
                    </span>
                </div>
            </div>
            <form method="POST" action="{{ route('admin.plans.gateways.save', 'cashfree') }}">
                @csrf
                <div class="box-body">
                    <div class="form-group">
                        <label for="cfEnvironment">Environment</label>
                        <select id="cfEnvironment" name="environment" class="form-control">
                            <option value="sandbox" {{ $gateways['cashfree']['environment'] === 'sandbox' ? 'selected' : '' }}>Sandbox (Testing)</option>
                            <option value="production" {{ $gateways['cashfree']['environment'] === 'production' ? 'selected' : '' }}>Production (Live)</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="cfAppId">Cashfree App ID (Client ID)</label>
                        <input type="text" id="cfAppId" name="app_id" class="form-control" autocomplete="off"
                            placeholder="{{ $gateways['cashfree']['has_app_id'] ? 'Saved (' . $gateways['cashfree']['app_id_masked'] . ') — leave blank to keep' : 'Enter Cashfree App ID' }}">
                    </div>
                    <div class="form-group">
                        <label for="cfSecretKey">Cashfree Secret Key</label>
                        <input type="password" id="cfSecretKey" name="secret_key" class="form-control" autocomplete="new-password"
                            placeholder="{{ $gateways['cashfree']['has_secret_key'] ? 'Encrypted & saved — leave blank to keep' : 'Enter Cashfree Secret Key' }}">
                    </div>
                    <div class="form-group">
                        <div class="checkbox checkbox-primary no-margin-bottom">
                            <input type="hidden" name="is_enabled" value="0">
                            <input id="cfEnabled" type="checkbox" name="is_enabled" value="1" {{ $gateways['cashfree']['is_enabled'] ? 'checked' : '' }}>
                            <label for="cfEnabled" class="strong">Enable Cashfree for Plan Checkout</label>
                        </div>
                    </div>
                </div>
                <div class="box-footer">
                    <small class="text-muted">Keys are encrypted with AES-256-CBC and never readable after saving.</small>
                    <button type="submit" class="btn btn-primary btn-sm pull-right">Save Cashfree</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
