@extends('layouts.admin')

@section('title')
    Plans &amp; Websites
@endsection

@section('content-header')
    <h1>Plans &amp; Websites<small>Manage Petro-OBSIDRA service plans, categories, and customer activations.</small></h1>
    <ol class="breadcrumb">
        <li><a href="{{ route('admin.index') }}">Admin</a></li>
        <li class="active">Plans &amp; Websites</li>
    </ol>
@endsection

@section('content')
<div class="row">
    <div class="col-md-3 col-sm-6">
        <div class="info-box bg-black">
            <span class="info-box-icon bg-green"><i class="fa fa-cubes"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Total Plans</span>
                <span class="info-box-number">{{ $stats['total_plans'] }}</span>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="info-box bg-black">
            <span class="info-box-icon bg-green"><i class="fa fa-check-circle"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Active Plans</span>
                <span class="info-box-number">{{ $stats['active_plans'] }}</span>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="info-box bg-black">
            <span class="info-box-icon bg-gray"><i class="fa fa-pause-circle"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Inactive Plans</span>
                <span class="info-box-number">{{ $stats['inactive_plans'] }}</span>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="info-box bg-black">
            <span class="info-box-icon bg-green"><i class="fa fa-bolt"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Total Activations</span>
                <span class="info-box-number">{{ $stats['total_activations'] }}</span>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title">Service Plans</h3>
                <div class="box-tools">
                    <a href="{{ route('admin.plans.gateways') }}" class="btn btn-sm btn-default" style="margin-right: 6px;">
                        <i class="fa fa-credit-card"></i> Payment Gateways
                    </a>
                    <a href="{{ route('admin.plans.new') }}" class="btn btn-sm btn-primary">
                        <i class="fa fa-plus"></i> Create Plan
                    </a>
                </div>
            </div>
            <div class="box-body">
                <form method="GET" action="{{ route('admin.plans.index') }}" class="row" style="margin-bottom: 15px;">
                    <div class="col-sm-4">
                        <input type="text" name="q" value="{{ request('q') }}" class="form-control input-sm" placeholder="Search name or slug...">
                    </div>
                    <div class="col-sm-3">
                        <select name="category_id" class="form-control input-sm">
                            <option value="">All Categories</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ (string) request('category_id') === (string) $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-sm-2">
                        <select name="status" class="form-control input-sm">
                            <option value="">All Status</option>
                            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                    <div class="col-sm-3">
                        <button type="submit" class="btn btn-sm btn-default"><i class="fa fa-search"></i> Filter</button>
                        <a href="{{ route('admin.plans.index') }}" class="btn btn-sm btn-default">Reset</a>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Plan</th>
                                <th>Category</th>
                                <th>Price / Cycle</th>
                                <th>Resources</th>
                                <th>Visibility</th>
                                <th>Status</th>
                                <th>Purchases</th>
                                <th class="text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($plans as $plan)
                                <tr>
                                    <td>
                                        <a href="{{ route('admin.plans.edit', $plan->id) }}"><strong>{{ $plan->name }}</strong></a>
                                        <br><small class="text-muted"><code>{{ $plan->slug }}</code></small>
                                    </td>
                                    <td>{{ $plan->category->name ?? 'Uncategorized' }}</td>
                                    <td>
                                        <strong>{{ $plan->formattedPrice() }}</strong>
                                        <br><small class="text-muted">{{ str_replace('_', ' ', ucfirst($plan->billing_cycle)) }}</small>
                                    </td>
                                    <td>
                                        <small>
                                            CPU: {{ $plan->cpu_limit }}% | RAM: {{ $plan->ram_limit_mb }} MB<br>
                                            Disk: {{ $plan->storage_limit_mb }} MB | Servers: {{ $plan->server_limit }}
                                        </small>
                                    </td>
                                    <td>
                                        <span class="label {{ $plan->visibility === 'public' ? 'label-info' : 'label-default' }}">
                                            {{ ucfirst($plan->visibility) }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="label {{ $plan->is_active ? 'label-success' : 'label-danger' }}">
                                            {{ $plan->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                    <td><span class="badge bg-green">{{ $plan->completed_purchases_count }}</span></td>
                                    <td class="text-right">
                                        <form method="POST" action="{{ route('admin.plans.toggle', $plan->id) }}" style="display:inline-block;">
                                            @csrf
                                            <button type="submit" class="btn btn-xs btn-default" title="{{ $plan->is_active ? 'Deactivate' : 'Activate' }}">
                                                <i class="fa {{ $plan->is_active ? 'fa-pause' : 'fa-play' }}"></i>
                                            </button>
                                        </form>
                                        <a href="{{ route('admin.plans.edit', $plan->id) }}" class="btn btn-xs btn-primary" title="Edit">
                                            <i class="fa fa-pencil"></i>
                                        </a>
                                        <form method="POST" action="{{ route('admin.plans.delete', $plan->id) }}" style="display:inline-block;" onsubmit="return confirm('Delete this plan?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-xs btn-danger" title="Delete">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted">No plans created yet. Click <strong>Create Plan</strong> to add one.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($plans->hasPages())
                <div class="box-footer text-center">
                    {{ $plans->links() }}
                </div>
            @endif
        </div>
    </div>

    <div class="col-md-4">
        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title">Activations by Category</h3>
            </div>
            <div class="box-body no-padding">
                <table class="table">
                    <tbody>
                        @foreach($stats['activations_by_category'] as $row)
                            <tr>
                                <td>{{ $row->name }}</td>
                                <td class="text-right"><span class="badge bg-green">{{ $row->activations_count }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title">Add Category</h3>
            </div>
            <form method="POST" action="{{ route('admin.plans.categories.store') }}">
                @csrf
                <div class="box-body">
                    <div class="form-group">
                        <label>Category Name</label>
                        <input type="text" name="name" class="form-control" required placeholder="e.g. Dedicated Servers">
                    </div>
                    <div class="form-group">
                        <label>Slug (optional)</label>
                        <input type="text" name="slug" class="form-control" placeholder="dedicated-servers">
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <input type="text" name="description" class="form-control" placeholder="Bare-metal infrastructure">
                    </div>
                </div>
                <div class="box-footer">
                    <button type="submit" class="btn btn-primary btn-sm pull-right">Add Category</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-xs-12">
        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title">Recent Plan Purchases &amp; Activations</h3>
            </div>
            <div class="box-body table-responsive no-padding">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Purchase UUID</th>
                            <th>Customer</th>
                            <th>Plan</th>
                            <th>Category</th>
                            <th>Amount</th>
                            <th>Cycle</th>
                            <th>Activation Mode</th>
                            <th>Activated At</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($stats['recent_purchases'] as $purchase)
                            <tr>
                                <td><code>{{ $purchase->purchase_uuid }}</code></td>
                                <td>
                                    @if($purchase->user)
                                        <strong>{{ $purchase->user->username }}</strong>
                                        <br><small class="text-muted">{{ $purchase->user->email }}</small>
                                    @else
                                        <span class="text-muted">Deleted User</span>
                                    @endif
                                </td>
                                <td>{{ $purchase->plan_name_snapshot }}</td>
                                <td>{{ $purchase->category->name ?? '-' }}</td>
                                <td>{{ number_format($purchase->price_minor_snapshot / 100, 2) }} {{ $purchase->currency_snapshot }}</td>
                                <td>{{ str_replace('_', ' ', ucfirst($purchase->billing_cycle_snapshot)) }}</td>
                                <td><span class="label label-info">{{ $purchase->payment_method }}</span></td>
                                <td>{{ optional($purchase->activated_at)->toDateTimeString() }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted">No plan purchases recorded yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
