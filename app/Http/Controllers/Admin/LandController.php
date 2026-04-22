<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpsertLandRequest;
use App\Models\District;
use App\Models\Land;
use App\Models\LandImage;
use App\Models\State;
use Illuminate\Support\Facades\Storage;

class LandController extends Controller
{
    public function index()
    {
        $lands = Land::with(['state', 'district', 'images'])->latest()->paginate(10);

        return view('admin.lands.index', get_defined_vars());
    }

    public function create()
    {
        $states = State::orderBy('name')->get();

        return view('admin.lands.create', get_defined_vars());
    }

    public function store(UpsertLandRequest $request)
    {
        $data = $request->validated();
        $land = Land::create($data);
        $this->storeImages($request, $land);

        return redirect()->route('admin.lands.index')->with('success', 'Land added successfully.');
    }

    public function edit(Land $land)
    {
        $states = State::orderBy('name')->get();
        $districts = District::where('state_id', $land->state_id)->orderBy('name')->get();

        $land->load('images');

        return view('admin.lands.edit', get_defined_vars());
    }

    public function update(UpsertLandRequest $request, Land $land)
    {
        $data = $request->validated();
        $land->update($data);
        $this->storeImages($request, $land);

        return redirect()->route('admin.lands.index')->with('success', 'Land updated successfully.');
    }

    public function destroy(Land $land)
    {
        foreach ($land->images as $image) {
            Storage::disk('public')->delete($image->image_path);
        }

        $land->delete();

        return back()->with('success', 'Land deleted successfully.');
    }

    public function removeImage(LandImage $image)
    {
        Storage::disk('public')->delete($image->image_path);
        $image->delete();

        return back()->with('success', 'Image removed.');
    }

    private function storeImages(UpsertLandRequest $request, Land $land): void
    {
        foreach ($request->file('images', []) as $uploadedImage) {
            $path = $uploadedImage->store('lands', 'public');
            $land->images()->create(['image_path' => $path]);
        }
    }
}
