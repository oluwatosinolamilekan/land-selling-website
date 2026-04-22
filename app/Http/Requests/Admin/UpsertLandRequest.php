<?php

namespace App\Http\Requests\Admin;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class UpsertLandRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'state_id' => ['required', 'exists:states,id'],
            'district_id' => [
                'required',
                Rule::exists('districts', 'id')->where(
                    fn ($query) => $query->where('state_id', $this->input('state_id'))
                ),
            ],
            'title' => ['required', 'string', 'max:255'],
            'price_total' => ['required', 'numeric', 'min:0'],
            'price_per_unit' => ['nullable', 'numeric', 'min:0'],
            'price_type' => ['required', 'in:fixed,negotiable'],
            'land_size' => ['required', 'string', 'max:255'],
            'area_address' => ['required', 'string', 'max:255'],
            'map_link' => ['nullable', 'url'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'description' => ['required', 'string'],
            'status' => ['required', 'in:available,sold'],
            'images.*' => ['nullable', 'image', 'max:4096'],
        ];
    }
}
