@extends('layouts.admin')

@section('content')
<h1 class="mb-5 text-3xl font-bold tracking-tight text-slate-900">Edit Land</h1>
<form method="POST" action="{{ route('admin.lands.update', $land) }}" enctype="multipart/form-data" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
    @method('PUT')
    @include('admin.lands.partials.form')
</form>

<hr class="my-8 border-slate-200">
<h5 class="mb-4 text-lg font-semibold text-slate-900">Current Images</h5>
<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
    @foreach($land->images as $image)
        <div class="rounded-xl border border-slate-200 bg-white p-3">
            <img src="{{ asset('storage/'.$image->image_path) }}" class="mb-3 h-40 w-full rounded-lg object-cover" alt="land-image">
            <form method="POST" action="{{ route('admin.lands.images.destroy', $image) }}">
                @csrf
                @method('DELETE')
                <button class="w-full rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-sm font-semibold text-rose-700 transition hover:bg-rose-100">Remove</button>
            </form>
        </div>
    @endforeach
</div>
@endsection

@section('scripts')
@include('admin.lands.partials.state-district-script')
@endsection
