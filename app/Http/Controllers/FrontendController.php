<?php

namespace App\Http\Controllers;

use App\Models\District;
use App\Models\Land;
use App\Models\State;

class FrontendController extends Controller
{
    public function home()
    {
        $featuredLands = Land::with(['state', 'district', 'images'])
            ->latest()
            ->take(6)
            ->get();

        return view('frontend.home', get_defined_vars());
    }

    public function about()
    {
        return view('frontend.about');
    }

    public function listings()
    {
        $stateId = request('state_id');
        $districtId = request('district_id');
        $status = request('status');
        $location = request('location');
        $minPrice = request('min_price');
        $maxPrice = request('max_price');
        $sort = request('sort', 'latest');

        if ($districtId) {
            $districtIsValid = District::whereKey($districtId)
                ->when($stateId, fn ($query) => $query->where('state_id', $stateId))
                ->exists();

            if (! $districtIsValid) {
                $districtId = null;
            }
        }

        $baseQuery = Land::with(['state', 'district', 'images'])
            ->when($stateId, fn ($query) => $query->where('state_id', $stateId))
            ->when($districtId, fn ($query) => $query->where('district_id', $districtId))
            ->when(in_array($status, ['available', 'sold'], true), fn ($query) => $query->where('status', $status))
            ->when(is_numeric($minPrice), fn ($query) => $query->where('price_total', '>=', (float) $minPrice))
            ->when(is_numeric($maxPrice), fn ($query) => $query->where('price_total', '<=', (float) $maxPrice))
            ->when($location, function ($query) use ($location) {
                $query->where(function ($subQuery) use ($location) {
                    $subQuery->where('title', 'like', "%{$location}%")
                        ->orWhere('area_address', 'like', "%{$location}%");
                });
            });

        $sortOptions = [
            'latest' => 'Newest first',
            'oldest' => 'Oldest first',
            'price_low_high' => 'Price: low to high',
            'price_high_low' => 'Price: high to low',
            'size_large_small' => 'Land size: large to small',
        ];

        if (! array_key_exists($sort, $sortOptions)) {
            $sort = 'latest';
        }

        $landsQuery = clone $baseQuery;

        $lands = match ($sort) {
            'oldest' => $landsQuery->oldest(),
            'price_low_high' => $landsQuery->orderBy('price_total'),
            'price_high_low' => $landsQuery->orderByDesc('price_total'),
            'size_large_small' => $landsQuery->orderByDesc('land_size'),
            default => $landsQuery->latest(),
        };

        $lands = $lands->paginate(9)->withQueryString();

        $absoluteMinPrice = (int) (Land::min('price_total') ?? 0);
        $absoluteMaxPrice = (int) (Land::max('price_total') ?? 1000000);
        $selectedMinPrice = is_numeric($minPrice) ? (int) $minPrice : $absoluteMinPrice;
        $selectedMaxPrice = is_numeric($maxPrice) ? (int) $maxPrice : $absoluteMaxPrice;

        $states = State::orderBy('name')->get();
        $districts = District::when($stateId, fn ($query) => $query->where('state_id', $stateId))
            ->orderBy('name')
            ->get();

        $statsQuery = clone $baseQuery;
        $listingInsights = [
            'available_count' => (clone $statsQuery)->where('status', 'available')->count(),
            'avg_price' => (float) ((clone $statsQuery)->avg('price_total') ?? 0),
            'lowest_price' => (float) ((clone $statsQuery)->min('price_total') ?? 0),
        ];

        $shortlistedIds = $this->shortlistIds();

        return view('frontend.listings', get_defined_vars());
    }

    public function contact()
    {
        return view('frontend.contact');
    }

    public function listingShow(Land $land)
    {
        $land->load(['state', 'district', 'images']);

        $relatedLands = Land::with(['state', 'district', 'images'])
            ->where('id', '!=', $land->id)
            ->where('state_id', $land->state_id)
            ->latest()
            ->take(3)
            ->get();

        $shortlistedIds = $this->shortlistIds();
        $isShortlisted = in_array($land->id, $shortlistedIds, true);

        return view('frontend.listing-show', get_defined_vars());
    }

    public function shortlist()
    {
        $shortlistedIds = $this->shortlistIds();
        $lands = Land::with(['state', 'district', 'images'])
            ->whereIn('id', $shortlistedIds)
            ->get()
            ->sortBy(fn ($land) => array_search($land->id, $shortlistedIds, true))
            ->values();

        return view('frontend.shortlist', get_defined_vars());
    }

    public function addToShortlist(Land $land)
    {
        $shortlistedIds = $this->shortlistIds();

        if (! in_array($land->id, $shortlistedIds, true)) {
            $shortlistedIds[] = $land->id;
        }

        session(['shortlisted_land_ids' => array_values(array_unique($shortlistedIds))]);

        return back()->with('success', 'Land added to your shortlist.');
    }

    public function removeFromShortlist(Land $land)
    {
        $shortlistedIds = array_values(array_filter(
            $this->shortlistIds(),
            fn ($id) => (int) $id !== (int) $land->id
        ));

        session(['shortlisted_land_ids' => $shortlistedIds]);

        return back()->with('success', 'Land removed from your shortlist.');
    }

    private function shortlistIds(): array
    {
        return collect(session('shortlisted_land_ids', []))
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values()
            ->all();
    }
}
