<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label for="name">Plan Name <span class="field-required"></span></label>
            <input type="text" id="name" name="name" class="form-control" required value="{{ old('name', $plan->name ?? '') }}" placeholder="e.g. Obsidian Starter">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label for="slug">Unique Slug</label>
            <input type="text" id="slug" name="slug" class="form-control" value="{{ old('slug', $plan->slug ?? '') }}" placeholder="auto-generated-from-name">
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="form-group">
            <label for="category_id">Category <span class="field-required"></span></label>
            <select id="category_id" name="category_id" class="form-control" required>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ (string) old('category_id', $plan->category_id ?? '') === (string) $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="price_minor">Price (Minor Units, e.g. 999 = 9.99) <span class="field-required"></span></label>
            <input type="number" min="0" id="price_minor" name="price_minor" class="form-control" required value="{{ old('price_minor', $plan->price_minor ?? 0) }}">
        </div>
    </div>
    <div class="col-md-2">
        <div class="form-group">
            <label for="currency">Currency <span class="field-required"></span></label>
            <input type="text" maxlength="3" id="currency" name="currency" class="form-control" required value="{{ old('currency', $plan->currency ?? 'USD') }}">
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="billing_cycle">Billing Cycle <span class="field-required"></span></label>
            <select id="billing_cycle" name="billing_cycle" class="form-control" required>
                @foreach($billingCycles as $cycle)
                    <option value="{{ $cycle }}" {{ old('billing_cycle', $plan->billing_cycle ?? 'monthly') === $cycle ? 'selected' : '' }}>
                        {{ str_replace('_', ' ', ucfirst($cycle)) }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>
</div>

<div class="form-group">
    <label for="description">Description</label>
    <textarea id="description" name="description" rows="3" class="form-control">{{ old('description', $plan->description ?? '') }}</textarea>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label for="egg_id">Provisioning Egg (Game Hosting)</label>
            <select id="egg_id" name="egg_id" class="form-control">
                <option value="">Auto-select first available Egg</option>
                @foreach($eggs ?? [] as $egg)
                    <option value="{{ $egg->id }}" {{ (string) old('egg_id', $plan->egg_id ?? '') === (string) $egg->id ? 'selected' : '' }}>
                        {{ $egg->nest->name ?? 'Nest' }} — {{ $egg->name }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label for="node_id">Target Node (optional)</label>
            <select id="node_id" name="node_id" class="form-control">
                <option value="">Auto-select Node with free Allocation</option>
                @foreach($nodes ?? [] as $node)
                    <option value="{{ $node->id }}" {{ (string) old('node_id', $plan->node_id ?? '') === (string) $node->id ? 'selected' : '' }}>
                        {{ $node->name }} ({{ $node->fqdn }})
                    </option>
                @endforeach
            </select>
        </div>
    </div>
</div>

<hr>
<h4>Resource Limits</h4>
<div class="row">
    <div class="col-md-3">
        <div class="form-group">
            <label for="cpu_limit">CPU Limit (%)</label>
            <input type="number" min="0" id="cpu_limit" name="cpu_limit" class="form-control" required value="{{ old('cpu_limit', $plan->cpu_limit ?? 100) }}">
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="ram_limit_mb">RAM Limit (MB)</label>
            <input type="number" min="0" id="ram_limit_mb" name="ram_limit_mb" class="form-control" required value="{{ old('ram_limit_mb', $plan->ram_limit_mb ?? 2048) }}">
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="storage_limit_mb">Storage Limit (MB)</label>
            <input type="number" min="0" id="storage_limit_mb" name="storage_limit_mb" class="form-control" required value="{{ old('storage_limit_mb', $plan->storage_limit_mb ?? 10240) }}">
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="bandwidth_limit_mb">Bandwidth Limit (MB)</label>
            <input type="number" min="0" id="bandwidth_limit_mb" name="bandwidth_limit_mb" class="form-control" required value="{{ old('bandwidth_limit_mb', $plan->bandwidth_limit_mb ?? 102400) }}">
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="form-group">
            <label for="database_limit">Databases</label>
            <input type="number" min="0" id="database_limit" name="database_limit" class="form-control" required value="{{ old('database_limit', $plan->database_limit ?? 1) }}">
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            <label for="backup_limit">Backups</label>
            <input type="number" min="0" id="backup_limit" name="backup_limit" class="form-control" required value="{{ old('backup_limit', $plan->backup_limit ?? 2) }}">
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            <label for="server_limit">Allowed Servers</label>
            <input type="number" min="0" id="server_limit" name="server_limit" class="form-control" required value="{{ old('server_limit', $plan->server_limit ?? 1) }}">
        </div>
    </div>
</div>

<div class="form-group">
    <label for="features">Additional Features (one per line)</label>
    <textarea id="features" name="features" rows="4" class="form-control" placeholder="DDoS Protection&#10;NVMe Storage&#10;99.9% Uptime SLA">{{ old('features', isset($plan) && is_array($plan->features) ? implode("\n", $plan->features) : '') }}</textarea>
</div>

<div class="form-group">
    <label>Allowed Payment Gateways <span class="field-required"></span></label>
    @php
        $selectedGateways = old('allowed_gateways', $plan->allowed_gateways ?? ['razorpay', 'cashfree']);
        if (!is_array($selectedGateways)) {
            $selectedGateways = [];
        }
    @endphp
    <div class="row">
        <div class="col-sm-4">
            <div class="checkbox checkbox-primary no-margin-bottom">
                <input id="gwRazorpay" type="checkbox" name="allowed_gateways[]" value="razorpay" {{ in_array('razorpay', $selectedGateways, true) ? 'checked' : '' }}>
                <label for="gwRazorpay" class="strong">Razorpay</label>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="checkbox checkbox-primary no-margin-bottom">
                <input id="gwCashfree" type="checkbox" name="allowed_gateways[]" value="cashfree" {{ in_array('cashfree', $selectedGateways, true) ? 'checked' : '' }}>
                <label for="gwCashfree" class="strong">Cashfree</label>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="checkbox checkbox-primary no-margin-bottom">
                <input id="gwManualTest" type="checkbox" name="allowed_gateways[]" value="manual_test_activation" {{ in_array('manual_test_activation', $selectedGateways, true) ? 'checked' : '' }}>
                <label for="gwManualTest" class="strong">Manual Test Activation</label>
            </div>
        </div>
    </div>
    <p class="text-muted small" style="margin-top: 6px;">Customers must select one of the enabled gateways above to purchase this plan.</p>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="form-group">
            <label for="visibility">Visibility</label>
            <select id="visibility" name="visibility" class="form-control">
                <option value="public" {{ old('visibility', $plan->visibility ?? 'public') === 'public' ? 'selected' : '' }}>Public</option>
                <option value="private" {{ old('visibility', $plan->visibility ?? 'public') === 'private' ? 'selected' : '' }}>Private</option>
            </select>
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            <label for="sort_order">Sort Order</label>
            <input type="number" min="0" id="sort_order" name="sort_order" class="form-control" value="{{ old('sort_order', $plan->sort_order ?? 0) }}">
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            <label for="pIsActive">Status</label>
            <div class="checkbox checkbox-primary no-margin-bottom">
                <input type="hidden" name="is_active" value="0">
                <input id="pIsActive" type="checkbox" name="is_active" value="1" {{ old('is_active', $plan->is_active ?? true) ? 'checked' : '' }}>
                <label for="pIsActive" class="strong">Active (available for activation)</label>
            </div>
        </div>
    </div>
</div>
