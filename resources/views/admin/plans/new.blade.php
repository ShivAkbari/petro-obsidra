@extends('layouts.admin')

@section('title')
    Create Service Plan
@endsection

@section('content-header')
    <h1>Create Plan<small>Add a new service plan to Petro-OBSIDRA.</small></h1>
    <ol class="breadcrumb">
        <li><a href="{{ route('admin.index') }}">Admin</a></li>
        <li><a href="{{ route('admin.plans.index') }}">Plans &amp; Websites</a></li>
        <li class="active">Create</li>
    </ol>
@endsection

@section('content')
<div class="row">
    <div class="col-xs-12">
        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title">Plan Details</h3>
            </div>
            <form method="POST" action="{{ route('admin.plans.store') }}">
                @csrf
                <div class="box-body">
                    @include('admin.plans._form')
                </div>
                <div class="box-footer">
                    <a href="{{ route('admin.plans.index') }}" class="btn btn-default">Back</a>
                    <button type="submit" class="btn btn-primary pull-right">Create Plan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
