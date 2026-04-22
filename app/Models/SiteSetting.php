<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $fillable = [
        'website_name',
        'home_title',
        'about_title',
        'listings_title',
        'contact_title',
        'logo_path',
        'primary_color',
        'secondary_color',
        'banner_image_path',
        'home_intro',
        'about_content',
        'contact_content',
        'footer_note',
    ];
}
