<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\DistrictResource;
use App\Models\District;

class LocationController extends Controller
{
    public function districts(int $stateId)
    {
        return DistrictResource::collection(
            District::where('state_id', $stateId)
                ->orderBy('name')
                ->get(['id', 'name'])
        );
    }
}
