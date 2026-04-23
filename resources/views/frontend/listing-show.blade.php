@extends('layouts.frontend')

@section('content')
<section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
    <div class="mb-6">
        <a href="{{ route('listings') }}" class="text-sm font-semibold text-brand hover:text-brandDark">&larr; Back to listings</a>
    </div>

    <div class="grid items-start gap-8 lg:grid-cols-12">
        <div class="space-y-4 lg:col-span-7">
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                @if($land->images->first())
                    <img
                        id="mainListingImage"
                        src="{{ asset('storage/'.$land->images->first()->image_path) }}"
                        alt="{{ $land->title }}"
                        class="h-[380px] w-full object-cover"
                    >
                @else
                    <div class="flex h-[380px] items-center justify-center bg-slate-100 text-slate-500">No image uploaded</div>
                @endif
            </div>
            @if($land->images->count() > 1)
                <div class="grid grid-cols-3 gap-3 sm:grid-cols-5">
                    @foreach($land->images->take(5) as $image)
                        <button
                            type="button"
                            class="subImageButton overflow-hidden rounded-xl border border-slate-200 transition hover:border-brand"
                            data-image-src="{{ asset('storage/'.$image->image_path) }}"
                            data-image-alt="{{ $land->title }}"
                        >
                            <img src="{{ asset('storage/'.$image->image_path) }}" alt="land-image" class="h-20 w-full object-cover sm:h-24">
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="space-y-5 lg:col-span-5">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="mb-3 flex items-start justify-between gap-4">
                    <h1 class="text-2xl font-bold tracking-tight text-slate-900">{{ $land->title }}</h1>
                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">{{ strtoupper($land->status) }}</span>
                </div>

                <p class="text-3xl font-bold text-brand">{{ number_format($land->price_total, 2) }}</p>
                <p class="mt-1 text-sm text-slate-600">{{ ucfirst($land->price_type) }} price</p>
                @if($land->price_per_unit)
                    <p class="mt-1 text-sm text-slate-600">Per unit: {{ number_format($land->price_per_unit, 2) }}</p>
                @endif

                <div class="mt-5 space-y-2 text-sm text-slate-700">
                    <p><span class="font-semibold">State:</span> {{ $land->state->name }}</p>
                    <p><span class="font-semibold">District:</span> {{ $land->district->name }}</p>
                    <p><span class="font-semibold">Address:</span> {{ $land->area_address }}</p>
                    <p><span class="font-semibold">Land size:</span> {{ $land->land_size }}</p>
                    @if($land->latitude && $land->longitude)
                        <p><span class="font-semibold">Coordinates:</span> {{ $land->latitude }}, {{ $land->longitude }}</p>
                    @endif
                </div>

                <div class="mt-5">
                    <div class="flex flex-wrap items-center gap-3">
                        @if($land->map_link)
                            <a href="{{ $land->map_link }}" target="_blank" rel="noopener noreferrer" class="inline-flex rounded-xl bg-brand px-4 py-2 text-sm font-semibold text-white transition hover:bg-brandDark">Open in Google Maps</a>
                        @endif
                        @if($isShortlisted)
                            <form method="POST" action="{{ route('shortlist.remove', $land) }}">
                                @csrf
                                @method('DELETE')
                                <button class="inline-flex rounded-xl border border-rose-200 bg-rose-50 px-4 py-2 text-sm font-semibold text-rose-700 transition hover:bg-rose-100">
                                    Remove from shortlist
                                </button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('shortlist.add', $land) }}">
                                @csrf
                                <button class="inline-flex rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">
                                    Save to shortlist
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold text-slate-900">Send Inquiry</h2>
                <form method="POST" action="{{ route('inquiry.store') }}" class="mt-4 space-y-3">
                    @csrf
                    <input type="hidden" name="land_id" value="{{ $land->id }}">
                    <input type="hidden" name="subject" value="Inquiry for {{ $land->title }}">
                    <input type="text" name="name" placeholder="Your name" required class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none ring-brand transition focus:ring-2">
                    <input type="email" name="email" placeholder="Your email" required class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none ring-brand transition focus:ring-2">
                    <input type="text" name="phone" placeholder="Phone number" class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none ring-brand transition focus:ring-2">
                    <textarea name="message" rows="4" class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none ring-brand transition focus:ring-2" required>I am interested in this land. Please contact me.</textarea>
                    <button class="w-full rounded-xl bg-brand px-4 py-3 text-sm font-semibold text-white transition hover:bg-brandDark">Submit Inquiry</button>
                </form>
            </div>
        </div>
    </div>

    <div class="mt-10 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="text-xl font-semibold text-slate-900">Description</h2>
        <p class="mt-3 whitespace-pre-line leading-7 text-slate-600">{{ $land->description }}</p>
    </div>

    @if($relatedLands->isNotEmpty())
        <div class="mt-12">
            <h2 class="text-2xl font-bold tracking-tight text-slate-900">Related Lands</h2>
            <div class="mt-5 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach($relatedLands as $relatedLand)
                    <a href="{{ route('listings.show', $relatedLand) }}" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                        @if($relatedLand->images->first())
                            <img src="{{ asset('storage/'.$relatedLand->images->first()->image_path) }}" class="h-48 w-full object-cover" alt="{{ $relatedLand->title }}">
                        @else
                            <div class="flex h-48 items-center justify-center bg-slate-100 text-sm text-slate-500">No image uploaded</div>
                        @endif
                        <div class="p-4">
                            <h3 class="line-clamp-1 text-lg font-semibold text-slate-900">{{ $relatedLand->title }}</h3>
                            <p class="mt-1 text-sm text-slate-600">{{ $relatedLand->state->name }} - {{ $relatedLand->district->name }}</p>
                            <p class="mt-2 text-xl font-bold text-brand">{{ number_format($relatedLand->price_total, 2) }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</section>
@endsection

@section('scripts')
<script>
    const mainListingImage = document.getElementById('mainListingImage');
    const subImageButtons = document.querySelectorAll('.subImageButton');

    subImageButtons.forEach((button) => {
        button.addEventListener('click', () => {
            if (!mainListingImage) return;
            mainListingImage.src = button.dataset.imageSrc;
            mainListingImage.alt = button.dataset.imageAlt || mainListingImage.alt;
        });
    });
</script>
@endsection
