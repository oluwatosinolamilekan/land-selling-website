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
            ->latest()
            ->paginate(9)
            ->withQueryString();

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
