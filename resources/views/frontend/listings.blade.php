@extends('layouts.frontend')

@section('content')
<section class="container py-5">
    <h1 class="mb-4">{{ $siteSettings?->listings_title }}</h1>

    <form method="GET" class="row g-3 mb-4">
        <div class="col-md-4">
            <label class="form-label">State</label>
            <select name="state_id" id="stateSelect" class="form-select">
                <option value="">All States</option>
                @foreach($states as $state)
                    <option value="{{ $state->id }}" @selected((string)$stateId === (string)$state->id)>{{ $state->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label">District</label>
            <select name="district_id" id="districtSelect" class="form-select">
                <option value="">All Districts</option>
                @foreach($districts as $district)
                    <option value="{{ $district->id }}" @selected((string)$districtId === (string)$district->id)>{{ $district->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4 d-flex align-items-end">
            <button class="btn btn-primary-custom me-2">Filter</button>
            <a href="{{ route('listings') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>

    <div class="row g-4">
        @forelse($lands as $land)
            <div class="col-md-4">
                <div class="card h-100">
                    @if($land->images->first())
                        <img src="{{ asset('storage/'.$land->images->first()->image_path) }}" class="card-img-top" alt="{{ $land->title }}">
                    @else
                        <div class="card-img-top d-flex align-items-center justify-content-center bg-light text-muted" style="height: 220px;">No image uploaded</div>
                    @endif
                    <div class="card-body">
                        <h5 class="card-title">{{ $land->title }}</h5>
                        <p class="mb-1 fw-semibold">{{ number_format($land->price_total, 2) }} ({{ ucfirst($land->price_type) }})</p>
                        @if($land->price_per_unit)
                            <p class="mb-1">Per unit: {{ number_format($land->price_per_unit, 2) }}</p>
                        @endif
                        <p class="mb-1">{{ $land->state->name }} - {{ $land->district->name }}</p>
                        <p class="mb-1">{{ $land->area_address }}</p>
                        <p class="mb-1">Size: {{ $land->land_size }}</p>
                        <p class="mb-2 text-muted">{{ \Illuminate\Support\Str::limit($land->description, 90) }}</p>
                        @if($land->map_link)
                            <a href="{{ $land->map_link }}" target="_blank" rel="noopener noreferrer" class="small d-inline-block mb-1">View on map</a>
                        @elseif($land->latitude && $land->longitude)
                            <p class="small mb-1">Coordinates: {{ $land->latitude }}, {{ $land->longitude }}</p>
                        @endif
                        <span class="badge {{ $land->status === 'available' ? 'bg-success' : 'bg-secondary' }}">{{ ucfirst($land->status) }}</span>
                    </div>
                    <div class="card-footer bg-white">
                        <form method="POST" action="{{ route('inquiry.store') }}">
                            @csrf
                            <input type="hidden" name="land_id" value="{{ $land->id }}">
                            <input type="hidden" name="subject" value="Inquiry for {{ $land->title }}">
                            <div class="input-group">
                                <input type="email" name="email" class="form-control" placeholder="Your email" required>
                                <input type="hidden" name="name" value="Website Visitor">
                                <input type="hidden" name="message" value="I am interested in this land. Please contact me.">
                                <button class="btn btn-outline-success">Quick Inquiry</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <p>No land found for selected location.</p>
        @endforelse
    </div>

    <div class="mt-4">{{ $lands->links() }}</div>
</section>
@endsection

@section('scripts')
<script>
    const stateSelect = document.getElementById('stateSelect');
    const districtSelect = document.getElementById('districtSelect');

    stateSelect.addEventListener('change', async function () {
        districtSelect.innerHTML = '<option value="">All Districts</option>';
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
