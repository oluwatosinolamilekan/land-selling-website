<?php

namespace App\Http\Controllers;

use App\Http\Requests\Contact\StoreContactRequest;
use App\Models\Inquiry;

class ContactController extends Controller
{
    public function store(StoreContactRequest $request)
    {
        $data = $request->validated();

        Inquiry::create($data);

        return back()->with('success', 'Your inquiry has been submitted successfully.');
    }
}
