<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use App\Models\Land;
use App\Models\State;

class DashboardController extends Controller
{
    public function index()
    {
        $landsCount = Land::count();
        $availableCount = Land::where('status', 'available')->count();
        $soldCount = Land::where('status', 'sold')->count();
        $statesCount = State::count();
        $inquiriesCount = Inquiry::count();

        return view('admin.dashboard', get_defined_vars());
    }
}
