@extends('layouts.admin')

@section('content')
<h1 class="mb-3">Edit Land</h1>
<form method="POST" action="{{ route('admin.lands.update', $land) }}" enctype="multipart/form-data">
    @method('PUT')
    @include('admin.lands.partials.form')
</form>

<hr>
<h5>Current Images</h5>
<div class="row g-3">
    @foreach($land->images as $image)
        <div class="col-md-3">
            <img src="{{ asset('storage/'.$image->image_path) }}" class="img-fluid rounded mb-2" alt="land-image">
            <form method="POST" action="{{ route('admin.lands.images.destroy', $image) }}">
                @csrf
                @method('DELETE')
                <button class="btn btn-sm btn-danger w-100">Remove</button>
            </form>
        </div>
    @endforeach
</div>
@endsection

@section('scripts')
@include('admin.lands.partials.state-district-script')
@endsection
