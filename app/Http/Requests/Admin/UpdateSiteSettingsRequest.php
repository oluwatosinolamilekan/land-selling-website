<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSiteSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'website_name' => ['required', 'string', 'max:255'],
            'home_title' => ['nullable', 'string', 'max:255'],
            'about_title' => ['nullable', 'string', 'max:255'],
            'listings_title' => ['nullable', 'string', 'max:255'],
            'contact_title' => ['nullable', 'string', 'max:255'],
            'primary_color' => ['required', 'string', 'max:20'],
            'secondary_color' => ['required', 'string', 'max:20'],
            'home_intro' => ['nullable', 'string'],
            'about_content' => ['nullable', 'string'],
            'contact_content' => ['nullable', 'string'],
            'footer_note' => ['nullable', 'string', 'max:255'],
            'logo_path' => ['nullable', 'image', 'max:4096'],
            'banner_image_path' => ['nullable', 'image', 'max:4096'],
            'remove_logo' => ['nullable', 'boolean'],
            'remove_banner_image' => ['nullable', 'boolean'],
        ];
    }
}
