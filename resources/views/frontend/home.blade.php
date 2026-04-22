@extends('layouts.frontend')

@section('content')
<section class="relative overflow-hidden">
    <div class="absolute inset-0">
        @if($siteSettings?->banner_image_path)
            <img src="{{ asset('storage/'.$siteSettings->banner_image_path) }}" class="h-full w-full object-cover" alt="Banner">
            <div class="absolute inset-0 bg-slate-900/65"></div>
        @else
            <div class="h-full w-full bg-gradient-to-br from-brand to-brandDark"></div>
        @endif
    </div>
    <div class="relative mx-auto max-w-7xl px-4 py-20 text-white sm:px-6 lg:px-8">
        <p class="mb-3 inline-flex rounded-full border border-white/30 px-4 py-1 text-xs font-semibold uppercase tracking-wide">Discover Prime Lands</p>
        <h1 class="max-w-3xl text-4xl font-extrabold leading-tight sm:text-5xl">{{ $siteSettings?->home_title }}</h1>
        <p class="mt-5 max-w-2xl text-base text-slate-200 sm:text-lg">{{ $siteSettings?->home_intro }}</p>
        <div class="mt-8 flex flex-wrap gap-3">
            <a href="{{ route('listings') }}" class="rounded-full bg-brand px-6 py-3 text-sm font-semibold text-white transition hover:bg-brandDark">Browse Lands</a>
            <a href="{{ route('contact') }}" class="rounded-full border border-white/40 px-6 py-3 text-sm font-semibold text-white transition hover:bg-white/10">Talk to an Agent</a>
        </div>
        <div class="mt-10 grid max-w-2xl grid-cols-3 gap-3 text-center">
            <div class="rounded-xl bg-white/10 p-4 backdrop-blur">
                <p class="text-2xl font-bold">{{ $featuredLands->count() }}+</p>
                <p class="text-xs text-slate-200">Featured Lands</p>
            </div>
            <div class="rounded-xl bg-white/10 p-4 backdrop-blur">
                <p class="text-2xl font-bold">98%</p>
                <p class="text-xs text-slate-200">Client Satisfaction</p>
            </div>
            <div class="rounded-xl bg-white/10 p-4 backdrop-blur">
                <p class="text-2xl font-bold">24+</p>
                <p class="text-xs text-slate-200">Locations Covered</p>
            </div>
        </div>
    </div>
</section>

<section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
    <div class="mb-8 flex items-end justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wide text-brand">Handpicked For You</p>
            <h2 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">Latest Listings</h2>
        </div>
        <a href="{{ route('listings') }}" class="text-sm font-semibold text-brand hover:text-brandDark">View all properties &rarr;</a>
    </div>
    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
        @forelse($featuredLands as $land)
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                <div class="relative">
                    @if($land->images->first())
                        <img src="{{ asset('storage/'.$land->images->first()->image_path) }}" class="h-56 w-full object-cover" alt="{{ $land->title }}">
                    @else
                        <div class="flex h-56 items-center justify-center bg-slate-100 text-sm text-slate-500">No image uploaded</div>
                    @endif
                    <span class="absolute left-4 top-4 rounded-full bg-white/90 px-3 py-1 text-xs font-semibold text-slate-800">{{ ucfirst($land->status) }}</span>
                </div>
                <div class="space-y-3 p-5">
                    <h3 class="line-clamp-1 text-lg font-semibold text-slate-900">
                        <a href="{{ route('listings.show', $land) }}" class="hover:text-brand">{{ $land->title }}</a>
                    </h3>
                    <p class="text-sm text-slate-600">{{ $land->state->name }} - {{ $land->district->name }}</p>
                    <p class="text-xl font-bold text-brand">{{ number_format($land->price_total, 2) }}</p>
                    <p class="text-xs uppercase tracking-wide text-slate-500">{{ ucfirst($land->price_type) }} price</p>
                    <a href="{{ route('listings.show', $land) }}" class="inline-block text-sm font-semibold text-brand hover:text-brandDark">View details &rarr;</a>
                </div>
            </article>
        @empty
            <div class="rounded-xl border border-dashed border-slate-300 bg-white p-8 text-center text-slate-500">
                No listings yet.
            </div>
        @endforelse
    </div>
</section>
@endsection
