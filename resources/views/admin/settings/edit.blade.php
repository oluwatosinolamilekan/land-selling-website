@extends('layouts.admin')

@section('content')
<h1 class="mb-5 text-3xl font-bold tracking-tight text-slate-900">Website Settings</h1>
<form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="grid gap-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm md:grid-cols-12">
    @csrf
    <div class="md:col-span-6"><label class="mb-2 block text-sm font-medium text-slate-700">Website Name</label><input name="website_name" class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none transition focus:border-slate-400 focus:ring-2 focus:ring-slate-200" value="{{ old('website_name', $settings->website_name) }}" required></div>
    <div class="md:col-span-6"><label class="mb-2 block text-sm font-medium text-slate-700">Home Title</label><input name="home_title" class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none transition focus:border-slate-400 focus:ring-2 focus:ring-slate-200" value="{{ old('home_title', $settings->home_title) }}"></div>
    <div class="md:col-span-4"><label class="mb-2 block text-sm font-medium text-slate-700">About Page Title</label><input name="about_title" class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none transition focus:border-slate-400 focus:ring-2 focus:ring-slate-200" value="{{ old('about_title', $settings->about_title) }}"></div>
    <div class="md:col-span-4"><label class="mb-2 block text-sm font-medium text-slate-700">Listings Page Title</label><input name="listings_title" class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none transition focus:border-slate-400 focus:ring-2 focus:ring-slate-200" value="{{ old('listings_title', $settings->listings_title) }}"></div>
    <div class="md:col-span-4"><label class="mb-2 block text-sm font-medium text-slate-700">Contact Page Title</label><input name="contact_title" class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none transition focus:border-slate-400 focus:ring-2 focus:ring-slate-200" value="{{ old('contact_title', $settings->contact_title) }}"></div>
    <div class="md:col-span-3"><label class="mb-2 block text-sm font-medium text-slate-700">Primary Color</label><input name="primary_color" type="color" class="h-11 w-full rounded-xl border border-slate-300 bg-white px-2" value="{{ old('primary_color', $settings->primary_color) }}"></div>
    <div class="md:col-span-3"><label class="mb-2 block text-sm font-medium text-slate-700">Secondary Color</label><input name="secondary_color" type="color" class="h-11 w-full rounded-xl border border-slate-300 bg-white px-2" value="{{ old('secondary_color', $settings->secondary_color) }}"></div>
    <div class="md:col-span-6">
        <label class="mb-2 block text-sm font-medium text-slate-700">Logo</label>
        <input name="logo_path" type="file" class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none transition focus:border-slate-400 focus:ring-2 focus:ring-slate-200">
        <small class="mt-1 block text-xs text-slate-500">Uploading a new file overrides the delete checkbox.</small>
        @if($settings->logo_path)
            <div class="mt-3">
                <img src="{{ asset('storage/' . $settings->logo_path) }}" alt="Current logo" class="h-24 rounded-lg border border-slate-200">
            </div>
            <div class="mt-2 flex items-center gap-2">
                <input class="h-4 w-4 rounded border-slate-300" type="checkbox" name="remove_logo" value="1" id="remove_logo" {{ old('remove_logo') ? 'checked' : '' }}>
                <label class="text-sm text-slate-600" for="remove_logo">Delete current logo</label>
            </div>
        @endif
    </div>
    <div class="md:col-span-6">
        <label class="mb-2 block text-sm font-medium text-slate-700">Banner Image</label>
        <input name="banner_image_path" type="file" class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none transition focus:border-slate-400 focus:ring-2 focus:ring-slate-200">
        <small class="mt-1 block text-xs text-slate-500">Uploading a new file overrides the delete checkbox.</small>
        @if($settings->banner_image_path)
            <div class="mt-3">
                <img src="{{ asset('storage/' . $settings->banner_image_path) }}" alt="Current banner image" class="h-24 rounded-lg border border-slate-200">
            </div>
            <div class="mt-2 flex items-center gap-2">
                <input class="h-4 w-4 rounded border-slate-300" type="checkbox" name="remove_banner_image" value="1" id="remove_banner_image" {{ old('remove_banner_image') ? 'checked' : '' }}>
                <label class="text-sm text-slate-600" for="remove_banner_image">Delete current banner image</label>
            </div>
        @endif
    </div>
    <div class="md:col-span-12"><label class="mb-2 block text-sm font-medium text-slate-700">Home Intro</label><textarea name="home_intro" class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none transition focus:border-slate-400 focus:ring-2 focus:ring-slate-200">{{ old('home_intro', $settings->home_intro) }}</textarea></div>
    <div class="md:col-span-12"><label class="mb-2 block text-sm font-medium text-slate-700">About Content</label><textarea name="about_content" class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none transition focus:border-slate-400 focus:ring-2 focus:ring-slate-200">{{ old('about_content', $settings->about_content) }}</textarea></div>
    <div class="md:col-span-12"><label class="mb-2 block text-sm font-medium text-slate-700">Contact Content</label><textarea name="contact_content" class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none transition focus:border-slate-400 focus:ring-2 focus:ring-slate-200">{{ old('contact_content', $settings->contact_content) }}</textarea></div>
    <div class="md:col-span-12"><label class="mb-2 block text-sm font-medium text-slate-700">Footer Note</label><input name="footer_note" class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none transition focus:border-slate-400 focus:ring-2 focus:ring-slate-200" value="{{ old('footer_note', $settings->footer_note) }}"></div>
    <div class="md:col-span-12"><button class="rounded-xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-700">Save Settings</button></div>
</form>

<hr class="my-8 border-slate-200">
<div class="grid gap-6 md:grid-cols-2">
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <h4 class="mb-3 text-lg font-semibold text-slate-900">Add State</h4>
        <form method="POST" action="{{ route('admin.states.store') }}">@csrf
            <div class="flex gap-2"><input name="name" class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none transition focus:border-slate-400 focus:ring-2 focus:ring-slate-200" placeholder="State name" required><button class="rounded-xl border border-slate-300 px-4 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Add</button></div>
        </form>
    </div>
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <h4 class="mb-3 text-lg font-semibold text-slate-900">Add District</h4>
        <form method="POST" action="{{ route('admin.districts.store') }}">@csrf
            <div class="mb-3">
                <select name="state_id" class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none transition focus:border-slate-400 focus:ring-2 focus:ring-slate-200" required>
                    <option value="">Select state</option>
                    @foreach($states as $state)<option value="{{ $state->id }}">{{ $state->name }}</option>@endforeach
                </select>
            </div>
            <div class="flex gap-2"><input name="name" class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none transition focus:border-slate-400 focus:ring-2 focus:ring-slate-200" placeholder="District name" required><button class="rounded-xl border border-slate-300 px-4 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Add</button></div>
        </form>
    </div>
</div>

<hr class="my-8 border-slate-200">
<h5 class="mb-4 text-lg font-semibold text-slate-900">Current States & Districts</h5>
<div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
    @foreach($states as $state)
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <h6 class="mb-2 text-base font-semibold text-slate-900">{{ $state->name }}</h6>
            <ul class="list-inside list-disc space-y-1 text-sm text-slate-600">@foreach($state->districts as $district)<li>{{ $district->name }}</li>@endforeach</ul>
        </div>
    @endforeach
</div>
@endsection
