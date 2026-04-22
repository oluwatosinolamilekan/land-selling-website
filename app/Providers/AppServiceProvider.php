<?php

namespace App\Providers;

use App\Models\SiteSetting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('*', function ($view): void {
            $settings = null;

            if (Schema::hasTable('site_settings')) {
                $settings = SiteSetting::firstOrCreate([], [
                    'website_name' => config('app.name', 'Land Selling Website'),
                    'home_title' => 'Buy Land with Confidence',
                    'about_title' => 'About Us',
                    'listings_title' => 'Land Listings',
                    'contact_title' => 'Contact',
                    'primary_color' => '#198754',
                    'secondary_color' => '#14532d',
                    'home_intro' => 'Explore listings with verified location and price details.',
                    'about_content' => 'We make land buying easy with transparent data and location filters.',
                    'contact_content' => 'Send us a message and our team will respond shortly.',
                    'footer_note' => 'Built with Laravel',
                ]);
            }

            $view->with('siteSettings', $settings);
        });
    }
}
