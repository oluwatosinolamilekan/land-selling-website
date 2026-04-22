<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->string('home_title')->nullable()->after('website_name');
            $table->string('about_title')->nullable()->after('home_title');
            $table->string('listings_title')->nullable()->after('about_title');
            $table->string('contact_title')->nullable()->after('listings_title');
            $table->string('footer_note')->nullable()->after('contact_content');
        });
    }

    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropColumn([
                'home_title',
                'about_title',
                'listings_title',
                'contact_title',
                'footer_note',
            ]);
        });
    }
};
