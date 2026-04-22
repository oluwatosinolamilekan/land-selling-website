@extends('layouts.admin')

@section('content')
<h1 class="mb-5 text-3xl font-bold tracking-tight text-slate-900">Add Land</h1>
<form method="POST" action="{{ route('admin.lands.store') }}" enctype="multipart/form-data" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
    @include('admin.lands.partials.form')
</form>
@endsection

@section('scripts')
@include('admin.lands.partials.state-district-script')
@endsection
