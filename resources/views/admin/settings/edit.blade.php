@extends('layouts.admin')

@section('content')
<h1 class="mb-3">Website Settings</h1>
<form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="row g-3">
    @csrf
    <div class="col-md-6"><label class="form-label">Website Name</label><input name="website_name" class="form-control" value="{{ old('website_name', $settings->website_name) }}" required></div>
    <div class="col-md-6"><label class="form-label">Home Title</label><input name="home_title" class="form-control" value="{{ old('home_title', $settings->home_title) }}"></div>
    <div class="col-md-4"><label class="form-label">About Page Title</label><input name="about_title" class="form-control" value="{{ old('about_title', $settings->about_title) }}"></div>
    <div class="col-md-4"><label class="form-label">Listings Page Title</label><input name="listings_title" class="form-control" value="{{ old('listings_title', $settings->listings_title) }}"></div>
    <div class="col-md-4"><label class="form-label">Contact Page Title</label><input name="contact_title" class="form-control" value="{{ old('contact_title', $settings->contact_title) }}"></div>
    <div class="col-md-3"><label class="form-label">Primary Color</label><input name="primary_color" type="color" class="form-control form-control-color" value="{{ old('primary_color', $settings->primary_color) }}"></div>
    <div class="col-md-3"><label class="form-label">Secondary Color</label><input name="secondary_color" type="color" class="form-control form-control-color" value="{{ old('secondary_color', $settings->secondary_color) }}"></div>
    <div class="col-md-6">
        <label class="form-label">Logo</label>
        <input name="logo_path" type="file" class="form-control">
        <small class="text-muted d-block mt-1">Uploading a new file overrides the delete checkbox.</small>
        @if($settings->logo_path)
            <div class="mt-2">
                <img src="{{ asset('storage/' . $settings->logo_path) }}" alt="Current logo" class="img-thumbnail" style="max-height: 120px;">
            </div>
            <div class="form-check mt-2">
                <input class="form-check-input" type="checkbox" name="remove_logo" value="1" id="remove_logo" {{ old('remove_logo') ? 'checked' : '' }}>
                <label class="form-check-label" for="remove_logo">Delete current logo</label>
            </div>
        @endif
    </div>
    <div class="col-md-6">
        <label class="form-label">Banner Image</label>
        <input name="banner_image_path" type="file" class="form-control">
        <small class="text-muted d-block mt-1">Uploading a new file overrides the delete checkbox.</small>
        @if($settings->banner_image_path)
            <div class="mt-2">
                <img src="{{ asset('storage/' . $settings->banner_image_path) }}" alt="Current banner image" class="img-thumbnail" style="max-height: 120px;">
            </div>
            <div class="form-check mt-2">
                <input class="form-check-input" type="checkbox" name="remove_banner_image" value="1" id="remove_banner_image" {{ old('remove_banner_image') ? 'checked' : '' }}>
                <label class="form-check-label" for="remove_banner_image">Delete current banner image</label>
            </div>
        @endif
    </div>
    <div class="col-12"><label class="form-label">Home Intro</label><textarea name="home_intro" class="form-control">{{ old('home_intro', $settings->home_intro) }}</textarea></div>
    <div class="col-12"><label class="form-label">About Content</label><textarea name="about_content" class="form-control">{{ old('about_content', $settings->about_content) }}</textarea></div>
    <div class="col-12"><label class="form-label">Contact Content</label><textarea name="contact_content" class="form-control">{{ old('contact_content', $settings->contact_content) }}</textarea></div>
    <div class="col-12"><label class="form-label">Footer Note</label><input name="footer_note" class="form-control" value="{{ old('footer_note', $settings->footer_note) }}"></div>
    <div class="col-12"><button class="btn btn-primary">Save Settings</button></div>
</form>

<hr class="my-4">
<div class="row g-4">
    <div class="col-md-6">
        <h4>Add State</h4>
        <form method="POST" action="{{ route('admin.states.store') }}">@csrf
            <div class="input-group"><input name="name" class="form-control" placeholder="State name" required><button class="btn btn-outline-dark">Add</button></div>
        </form>
    </div>
    <div class="col-md-6">
        <h4>Add District</h4>
        <form method="POST" action="{{ route('admin.districts.store') }}">@csrf
            <div class="mb-2">
                <select name="state_id" class="form-select" required>
                    <option value="">Select state</option>
                    @foreach($states as $state)<option value="{{ $state->id }}">{{ $state->name }}</option>@endforeach
                </select>
            </div>
            <div class="input-group"><input name="name" class="form-control" placeholder="District name" required><button class="btn btn-outline-dark">Add</button></div>
        </form>
    </div>
</div>

<hr class="my-4">
<h5>Current States & Districts</h5>
<div class="row">
    @foreach($states as $state)
        <div class="col-md-4 mb-3">
            <div class="card"><div class="card-body">
                <h6>{{ $state->name }}</h6>
                <ul class="mb-0">@foreach($state->districts as $district)<li>{{ $district->name }}</li>@endforeach</ul>
            </div></div>
        </div>
    @endforeach
</div>
@endsection
