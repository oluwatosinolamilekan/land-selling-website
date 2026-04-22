@extends('layouts.admin')

@section('content')
<h1 class="mb-3">Add Land</h1>
<form method="POST" action="{{ route('admin.lands.store') }}" enctype="multipart/form-data">
    @include('admin.lands.partials.form')
</form>
@endsection

@section('scripts')
@include('admin.lands.partials.state-district-script')
@endsection
