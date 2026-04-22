<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreDistrictRequest;
use App\Http\Requests\Admin\StoreStateRequest;
use App\Http\Requests\Admin\UpdateSiteSettingsRequest;
use App\Models\District;
use App\Models\SiteSetting;
use App\Models\State;
use Illuminate\Support\Facades\Storage;

class SiteSettingController extends Controller
{
    public function edit()
    {
        $settings = SiteSetting::firstOrCreate();

        $states = State::with('districts')->orderBy('name')->get();
        
        return view('admin.settings.edit', get_defined_vars());
    }

    public function update(UpdateSiteSettingsRequest $request)
    {
        $settings = SiteSetting::firstOrCreate();

        $data = $request->validated();
        unset($data['remove_logo'], $data['remove_banner_image']);

        if ($request->hasFile('logo_path')) {
            if (! empty($settings->logo_path)) {
                Storage::disk('public')->delete($settings->logo_path);
            }
            $data['logo_path'] = $request->file('logo_path')->store('settings', 'public');
        } elseif ($request->boolean('remove_logo')) {
            if (! empty($settings->logo_path)) {
                Storage::disk('public')->delete($settings->logo_path);
            }
            $data['logo_path'] = null;
        } else {
            unset($data['logo_path']);
        }

        if ($request->hasFile('banner_image_path')) {
            if (! empty($settings->banner_image_path)) {
                Storage::disk('public')->delete($settings->banner_image_path);
            }
            $data['banner_image_path'] = $request->file('banner_image_path')->store('settings', 'public');
        } elseif ($request->boolean('remove_banner_image')) {
            if (! empty($settings->banner_image_path)) {
                Storage::disk('public')->delete($settings->banner_image_path);
            }
            $data['banner_image_path'] = null;
        } else {
            unset($data['banner_image_path']);
        }

        $settings->update($data);

        return back()->with('success', 'Settings updated successfully.');
    }

    public function storeState(StoreStateRequest $request)
    {
        $data = $request->validated();

        State::create($data);

        return back()->with('success', 'State added.');
    }

    public function storeDistrict(StoreDistrictRequest $request)
    {
        $data = $request->validated();

        District::create($data);

        return back()->with('success', 'District added.');
    }
}
