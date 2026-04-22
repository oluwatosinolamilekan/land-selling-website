@extends('layouts.admin')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold tracking-tight text-slate-900">Dashboard</h1>
    <p class="mt-1 text-sm text-slate-500">Overview of your land inventory and inquiries.</p>
</div>
<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"><p class="text-sm text-slate-500">Total Lands</p><p class="mt-2 text-3xl font-bold text-slate-900">{{ $landsCount }}</p></div>
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"><p class="text-sm text-slate-500">Available</p><p class="mt-2 text-3xl font-bold text-emerald-600">{{ $availableCount }}</p></div>
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"><p class="text-sm text-slate-500">Sold</p><p class="mt-2 text-3xl font-bold text-slate-600">{{ $soldCount }}</p></div>
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"><p class="text-sm text-slate-500">States</p><p class="mt-2 text-3xl font-bold text-slate-900">{{ $statesCount }}</p></div>
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"><p class="text-sm text-slate-500">Inquiries</p><p class="mt-2 text-3xl font-bold text-slate-900">{{ $inquiriesCount }}</p></div>
</div>
@endsection
