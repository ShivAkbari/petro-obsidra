@extends('layouts.admin')

@section('title')
    Edit Plan: {{ $plan->name }}
@endsection

@section('content-header')
    <h1>{{ $plan->name }}<small>Edit plan limits, pricing, and availability.</small></h1>
    <ol class="breadcrumb">
        <li><a href="{{ route('admin.index') }}">Admin</a></li>
        <li><a href="{{ route('admin.plans.index') }}">Plans &amp; Websites</a></li>
        <li class="active">{{ $plan->name }}</li>
    </ol>
@endsection

@section('content')
<div class="row">
    <div class="col-xs-12">
        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title">Edit Plan</h3>
            </div>
            <form method="POST" action="{{ route('admin.plans.update', $plan->id) }}">
                @csrf
                @method('PATCH')
                <div class="box-body">
                    @include('admin.plans._form', ['plan' => $plan])
                </div>
                <div class="box-footer">
                    <a href="{{ route('admin.plans.index') }}" class="btn btn-default">Back</a>
                    <button type="submit" class="btn btn-primary pull-right">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
