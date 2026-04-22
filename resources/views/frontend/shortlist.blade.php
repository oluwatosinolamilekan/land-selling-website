@extends('layouts.frontend')

@section('content')
<section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
    <div class="mb-8 flex flex-wrap items-end justify-between gap-3">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wide text-brand">Saved For Review</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">Your Shortlist</h1>
        </div>
        <a href="{{ route('listings') }}" class="text-sm font-semibold text-brand hover:text-brandDark">&larr; Continue browsing</a>
    </div>

    @if($lands->isEmpty())
        <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center text-slate-500">
            <p class="text-base font-medium text-slate-700">No saved listings yet.</p>
            <p class="mt-2">Use the "Save listing" button on any property card to build your shortlist.</p>
        </div>
    @else
        <div class="mb-6 rounded-2xl border border-slate-200 bg-white px-5 py-4 text-sm text-slate-600 shadow-sm">
            You have <span class="font-semibold text-slate-900">{{ $lands->count() }}</span> saved properties ready for side-by-side review.
        </div>

        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach($lands as $land)
                <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    @if($land->images->first())
                        <img src="{{ asset('storage/'.$land->images->first()->image_path) }}" class="h-52 w-full object-cover" alt="{{ $land->title }}">
                    @else
                        <div class="flex h-52 items-center justify-center bg-slate-100 text-sm text-slate-500">No image uploaded</div>
                    @endif
                    <div class="space-y-3 p-5">
                        <h2 class="line-clamp-1 text-lg font-semibold text-slate-900">{{ $land->title }}</h2>
                        <p class="text-sm text-slate-600">{{ $land->state->name }} - {{ $land->district->name }}</p>
                        <p class="text-2xl font-bold text-brand">{{ number_format($land->price_total, 2) }}</p>
                        <div class="flex items-center justify-between gap-2 pt-1">
                            <a href="{{ route('listings.show', $land) }}" class="text-sm font-semibold text-brand hover:text-brandDark">View details</a>
                            <form method="POST" action="{{ route('shortlist.remove', $land) }}">
                                @csrf
                                @method('DELETE')
                                <button class="text-sm font-semibold text-rose-600 hover:text-rose-700">Remove</button>
                            </form>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</section>
@endsection
