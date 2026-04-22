<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;

class InquiryController extends Controller
{
    public function index()
    {
        $inquiries = Inquiry::with('land')->latest()->paginate(20);
        return view('admin.inquiries.index', get_defined_vars());
    }
}
