@extends('layouts.frontend')

@section('content')
<section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
    <div class="mb-8">
        <p class="text-sm font-semibold uppercase tracking-wide text-brand">Curated Opportunities</p>
        <h1 class="mt-2 text-4xl font-extrabold tracking-tight text-slate-900">{{ $siteSettings?->listings_title }}</h1>
    </div>

    <div class="grid items-start gap-6 lg:grid-cols-12">
        <aside class="lg:col-span-4 xl:col-span-3">
            <form method="GET" class="space-y-5 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-slate-900">Filters</h2>
                    <a href="{{ route('listings') }}" class="text-sm font-semibold text-brand hover:text-brandDark">Clear all</a>
                </div>

                <div>
                    <label class="mb-2 block text-xs font-semibold uppercase tracking-wide text-slate-500">Location Search</label>
                    <input type="text" name="location" value="{{ request('location') }}" placeholder="Search location or title..." class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none ring-brand transition focus:ring-2">
                </div>

                <div>
                    <label class="mb-2 block text-xs font-semibold uppercase tracking-wide text-slate-500">State</label>
                    <select name="state_id" id="stateSelect" class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none ring-brand transition focus:ring-2">
                        <option value="">All states</option>
                        @foreach($states as $state)
                            <option value="{{ $state->id }}" @selected((string)$stateId === (string)$state->id)>{{ $state->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="mb-2 block text-xs font-semibold uppercase tracking-wide text-slate-500">District</label>
                    <select name="district_id" id="districtSelect" class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none ring-brand transition focus:ring-2">
                        <option value="">All districts</option>
                        @foreach($districts as $district)
                            <option value="{{ $district->id }}" @selected((string)$districtId === (string)$district->id)>{{ $district->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="mb-2 block text-xs font-semibold uppercase tracking-wide text-slate-500">Status</label>
                    <select name="status" class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none ring-brand transition focus:ring-2">
                        <option value="">Any status</option>
                        <option value="available" @selected(request('status') === 'available')>Available</option>
                        <option value="sold" @selected(request('status') === 'sold')>Sold</option>
                    </select>
                </div>

                <div>
                    <label class="mb-2 block text-xs font-semibold uppercase tracking-wide text-slate-500">Price Range</label>
                    <div class="mb-3 rounded-xl border border-slate-200 bg-slate-50 p-3">
                        <div class="mb-2 flex items-center justify-between text-xs font-semibold text-slate-500">
                            <span>Min: <span id="minPriceLabel">{{ number_format($selectedMinPrice) }}</span></span>
                            <span>Max: <span id="maxPriceLabel">{{ number_format($selectedMaxPrice) }}</span></span>
                        </div>
                        <div class="space-y-2">
                            <input
                                id="minPriceSlider"
                                type="range"
                                min="{{ $absoluteMinPrice }}"
                                max="{{ $absoluteMaxPrice }}"
                                value="{{ $selectedMinPrice }}"
                                class="h-2 w-full cursor-pointer appearance-none rounded-lg bg-slate-200 accent-brand"
                            >
                            <input
                                id="maxPriceSlider"
                                type="range"
                                min="{{ $absoluteMinPrice }}"
                                max="{{ $absoluteMaxPrice }}"
                                value="{{ $selectedMaxPrice }}"
                                class="h-2 w-full cursor-pointer appearance-none rounded-lg bg-slate-200 accent-brand"
                            >
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <input id="minPriceInput" type="number" name="min_price" value="{{ $selectedMinPrice }}" min="{{ $absoluteMinPrice }}" max="{{ $absoluteMaxPrice }}" placeholder="Min" class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none ring-brand transition focus:ring-2">
                        <input id="maxPriceInput" type="number" name="max_price" value="{{ $selectedMaxPrice }}" min="{{ $absoluteMinPrice }}" max="{{ $absoluteMaxPrice }}" placeholder="Max" class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none ring-brand transition focus:ring-2">
                    </div>
                </div>

                <div>
                    <label class="mb-2 block text-xs font-semibold uppercase tracking-wide text-slate-500">Sort By</label>
                    <select name="sort" class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none ring-brand transition focus:ring-2">
                        @foreach($sortOptions as $sortKey => $sortLabel)
                            <option value="{{ $sortKey }}" @selected($sort === $sortKey)>{{ $sortLabel }}</option>
                        @endforeach
                    </select>
                </div>

                <button class="w-full rounded-xl bg-brand px-5 py-3 text-sm font-semibold text-white transition hover:bg-brandDark">Apply Filters</button>
            </form>
        </aside>

        <div class="lg:col-span-8 xl:col-span-9">
            <div class="mb-5 flex items-center justify-between rounded-2xl border border-slate-200 bg-white px-5 py-4 shadow-sm">
                <p class="text-sm text-slate-600">
                    Showing <span class="font-semibold text-slate-900">{{ $lands->firstItem() ?? 0 }}-{{ $lands->lastItem() ?? 0 }}</span>
                    of <span class="font-semibold text-slate-900">{{ $lands->total() }}</span> properties
                </p>
                <a href="{{ route('shortlist') }}" class="text-sm font-semibold text-brand hover:text-brandDark">
                    View shortlist ({{ count($shortlistedIds) }})
                </a>
            </div>

            <div class="mb-5 grid gap-3 sm:grid-cols-3">
                <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Available Now</p>
                    <p class="mt-1 text-2xl font-bold text-slate-900">{{ number_format($listingInsights['available_count']) }}</p>
                </div>
                <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Average Price</p>
                    <p class="mt-1 text-2xl font-bold text-slate-900">{{ number_format($listingInsights['avg_price'], 2) }}</p>
                </div>
                <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Lowest Price</p>
                    <p class="mt-1 text-2xl font-bold text-slate-900">{{ number_format($listingInsights['lowest_price'], 2) }}</p>
                </div>
            </div>

            <div class="grid gap-6 md:grid-cols-2">
                @forelse($lands as $land)
                    @php($isShortlisted = in_array($land->id, $shortlistedIds, true))
                    <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                        <div class="relative">
                            @if($land->images->first())
                                <img src="{{ asset('storage/'.$land->images->first()->image_path) }}" class="h-56 w-full object-cover" alt="{{ $land->title }}">
                            @else
                                <div class="flex h-56 items-center justify-center bg-slate-100 text-sm text-slate-500">No image uploaded</div>
                            @endif
                            <span class="absolute left-4 top-4 rounded-full bg-white/90 px-3 py-1 text-xs font-semibold text-slate-800">{{ strtoupper($land->status) }}</span>
                        </div>
                        <div class="space-y-3 p-5">
                            <h3 class="line-clamp-1 text-xl font-semibold text-slate-900">
                                <a href="{{ route('listings.show', $land) }}" class="hover:text-brand">{{ $land->title }}</a>
                            </h3>
                            <p class="text-sm text-slate-600">{{ $land->state->name }} - {{ $land->district->name }}</p>
                            <p class="text-3xl font-bold text-brand">{{ number_format($land->price_total, 2) }}</p>
                            <div class="flex items-center gap-3 text-sm text-slate-600">
                                <span>{{ ucfirst($land->price_type) }}</span>
                                @if($land->price_per_unit)
                                    <span>&bull;</span>
                                    <span>Per unit: {{ number_format($land->price_per_unit, 2) }}</span>
                                @endif
                            </div>
                            <p class="text-sm text-slate-600">{{ $land->area_address }}</p>
                            <p class="text-sm text-slate-600">Size: {{ $land->land_size }}</p>
                            <p class="text-sm text-slate-500">{{ \Illuminate\Support\Str::limit($land->description, 100) }}</p>
                            <div class="flex items-center justify-between gap-3">
                                <a href="{{ route('listings.show', $land) }}" class="text-sm font-semibold text-brand hover:text-brandDark">View details &rarr;</a>
                                @if($isShortlisted)
                                    <form method="POST" action="{{ route('shortlist.remove', $land) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-sm font-semibold text-rose-600 hover:text-rose-700">Remove</button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('shortlist.add', $land) }}">
                                        @csrf
                                        <button class="text-sm font-semibold text-brand hover:text-brandDark">Save listing</button>
                                    </form>
                                @endif
                            </div>
                            <div class="pt-1">
                                @if($land->map_link)
                                    <a href="{{ $land->map_link }}" target="_blank" rel="noopener noreferrer" class="text-sm font-medium text-brand hover:text-brandDark">View on map</a>
                                @elseif($land->latitude && $land->longitude)
                                    <p class="text-sm text-slate-600">Coordinates: {{ $land->latitude }}, {{ $land->longitude }}</p>
                                @endif
                            </div>
                            <div class="pt-2">
                                <form method="POST" action="{{ route('inquiry.store') }}" class="flex gap-2">
                                    @csrf
                                    <input type="hidden" name="land_id" value="{{ $land->id }}">
                                    <input type="hidden" name="subject" value="Inquiry for {{ $land->title }}">
                                    <input type="hidden" name="name" value="Website Visitor">
                                    <input type="hidden" name="message" value="I am interested in this land. Please contact me.">
                                    <input type="email" name="email" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm outline-none ring-brand transition focus:ring-2" placeholder="Your email" required>
                                    <button class="rounded-xl bg-brand px-4 py-2 text-sm font-semibold text-white transition hover:bg-brandDark">Inquire</button>
                                </form>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="rounded-xl border border-dashed border-slate-300 bg-white p-8 text-center text-slate-500 md:col-span-2">
                        No land found for selected filters.
                    </div>
                @endforelse
            </div>

            <div class="mt-8">{{ $lands->links() }}</div>
        </div>
    </div>
</section>
@endsection

@section('scripts')
<script>
    const stateSelect = document.getElementById('stateSelect');
    const districtSelect = document.getElementById('districtSelect');
    const minPriceSlider = document.getElementById('minPriceSlider');
    const maxPriceSlider = document.getElementById('maxPriceSlider');
    const minPriceInput = document.getElementById('minPriceInput');
    const maxPriceInput = document.getElementById('maxPriceInput');
    const minPriceLabel = document.getElementById('minPriceLabel');
    const maxPriceLabel = document.getElementById('maxPriceLabel');

    const formatNumber = (value) => Number(value || 0).toLocaleString();
    const syncPriceUi = () => {
        let minValue = Number(minPriceSlider.value);
        let maxValue = Number(maxPriceSlider.value);

        if (minValue > maxValue) {
            [minValue, maxValue] = [maxValue, minValue];
        }

        minPriceSlider.value = minValue;
        maxPriceSlider.value = maxValue;
        minPriceInput.value = minValue;
        maxPriceInput.value = maxValue;
        minPriceLabel.textContent = formatNumber(minValue);
        maxPriceLabel.textContent = formatNumber(maxValue);
    };

    minPriceSlider?.addEventListener('input', syncPriceUi);
    maxPriceSlider?.addEventListener('input', syncPriceUi);

    minPriceInput?.addEventListener('input', function () {
        minPriceSlider.value = this.value || minPriceSlider.min;
        syncPriceUi();
    });

    maxPriceInput?.addEventListener('input', function () {
        maxPriceSlider.value = this.value || maxPriceSlider.max;
        syncPriceUi();
    });

    syncPriceUi();

    stateSelect.addEventListener('change', async function () {
        districtSelect.innerHTML = '<option value="">All districts</option>';
        if (!this.value) return;
        const response = await fetch(`/api/states/${this.value}/districts`);
        const payload = await response.json();
        const districts = Array.isArray(payload) ? payload : (payload.data || []);
        districts.forEach((district) => {
            const option = document.createElement('option');
            option.value = district.id;
            option.textContent = district.name;
            districtSelect.appendChild(option);
        });
    });
</script>
@endsection
