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

        if ($districtId) {
            $districtIsValid = District::whereKey($districtId)
                ->when($stateId, fn ($query) => $query->where('state_id', $stateId))
                ->exists();

            if (! $districtIsValid) {
                $districtId = null;
            }
        }

        $lands = Land::with(['state', 'district', 'images'])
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
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        $absoluteMinPrice = (int) (Land::min('price_total') ?? 0);
        $absoluteMaxPrice = (int) (Land::max('price_total') ?? 1000000);
        $selectedMinPrice = is_numeric($minPrice) ? (int) $minPrice : $absoluteMinPrice;
        $selectedMaxPrice = is_numeric($maxPrice) ? (int) $maxPrice : $absoluteMaxPrice;

        $states = State::orderBy('name')->get();
        $districts = District::when($stateId, fn ($query) => $query->where('state_id', $stateId))
            ->orderBy('name')
            ->get();

        return view('frontend.listings', get_defined_vars());
    }

    public function contact()
    {
        return view('frontend.contact');
    }
}
