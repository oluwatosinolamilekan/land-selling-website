@extends('layouts.admin')

@section('content')
<h1 class="mb-4">Dashboard</h1>
<div class="row g-3">
    <div class="col-md-3"><div class="card"><div class="card-body"><h6>Total Lands</h6><h3>{{ $landsCount }}</h3></div></div></div>
    <div class="col-md-3"><div class="card"><div class="card-body"><h6>Available</h6><h3>{{ $availableCount }}</h3></div></div></div>
    <div class="col-md-3"><div class="card"><div class="card-body"><h6>Sold</h6><h3>{{ $soldCount }}</h3></div></div></div>
    <div class="col-md-3"><div class="card"><div class="card-body"><h6>States</h6><h3>{{ $statesCount }}</h3></div></div></div>
    <div class="col-md-3"><div class="card"><div class="card-body"><h6>Inquiries</h6><h3>{{ $inquiriesCount }}</h3></div></div></div>
</div>
@endsection
