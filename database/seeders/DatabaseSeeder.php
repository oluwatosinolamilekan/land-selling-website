<?php

namespace Database\Seeders;

use App\Models\District;
use App\Models\Land;
use App\Models\SiteSetting;
use App\Models\State;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        SiteSetting::firstOrCreate([], [
            'website_name' => 'SmartLand Hub',
            'primary_color' => '#198754',
            'secondary_color' => '#14532d',
            'home_intro' => 'Find verified and affordable land listings with clear pricing and location details.',
            'about_content' => 'SmartLand Hub helps buyers discover trusted land opportunities by state and district.',
            'contact_content' => 'Send your inquiry and our team will get back to you quickly.',
        ]);

        $lagos = State::firstOrCreate(['name' => 'Lagos']);
        $ogun = State::firstOrCreate(['name' => 'Ogun']);

        $ikeja = District::firstOrCreate(['state_id' => $lagos->id, 'name' => 'Ikeja']);
        $lekki = District::firstOrCreate(['state_id' => $lagos->id, 'name' => 'Lekki']);
        $abeokuta = District::firstOrCreate(['state_id' => $ogun->id, 'name' => 'Abeokuta']);

        Land::firstOrCreate(['title' => 'Prime Residential Plot in Lekki'], [
            'state_id' => $lagos->id,
            'district_id' => $lekki->id,
            'price_total' => 50000000,
            'price_per_unit' => 35000,
            'price_type' => 'fixed',
            'land_size' => '600 sqm',
            'area_address' => 'Lekki Phase 1, Lagos',
            'description' => 'Dry and fenced residential plot with good road access.',
            'status' => 'available',
        ]);

        Land::firstOrCreate(['title' => 'Commercial Plot at Ikeja GRA'], [
            'state_id' => $lagos->id,
            'district_id' => $ikeja->id,
            'price_total' => 95000000,
            'price_per_unit' => null,
            'price_type' => 'negotiable',
            'land_size' => '900 sqm',
            'area_address' => 'Ikeja GRA, Lagos',
            'description' => 'Suitable for office development in a prime commercial location.',
            'status' => 'available',
        ]);

        Land::firstOrCreate(['title' => 'Farm Land Near Abeokuta'], [
            'state_id' => $ogun->id,
            'district_id' => $abeokuta->id,
            'price_total' => 12000000,
            'price_per_unit' => 1200,
            'price_type' => 'fixed',
            'land_size' => '10 acres',
            'area_address' => 'Abeokuta North, Ogun',
            'description' => 'Large agricultural land close to main road.',
            'status' => 'sold',
        ]);
    }
}
