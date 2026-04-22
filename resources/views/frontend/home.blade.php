@extends('layouts.frontend')

@section('content')
<section class="hero d-flex align-items-center">
    <div class="container">
        <h1 class="display-5 fw-bold">{{ $siteSettings?->home_title }}</h1>
        <p class="lead">{{ $siteSettings?->home_intro }}</p>
        <a href="{{ route('listings') }}" class="btn btn-primary-custom btn-lg">Browse Lands</a>
    </div>
</section>

<section class="container py-5">
    <h2 class="mb-4">Latest Listings</h2>
    <div class="row g-4">
        @forelse($featuredLands as $land)
            <div class="col-md-4">
                <div class="card h-100">
                    @if($land->images->first())
                        <img src="{{ asset('storage/'.$land->images->first()->image_path) }}" class="card-img-top" alt="{{ $land->title }}">
                    @else
                        <div class="card-img-top d-flex align-items-center justify-content-center bg-light text-muted" style="height: 220px;">No image uploaded</div>
                    @endif
                    <div class="card-body">
                        <h5 class="card-title">{{ $land->title }}</h5>
                        <p class="mb-1">{{ number_format($land->price_total, 2) }} ({{ ucfirst($land->price_type) }})</p>
                        <p class="text-muted mb-0">{{ $land->state->name }} - {{ $land->district->name }}</p>
                    </div>
                </div>
            </div>
        @empty
            <p>No listings yet.</p>
        @endforelse
    </div>
</section>
@endsection
