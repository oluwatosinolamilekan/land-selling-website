<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('website_name')->default('Land Selling Website');
            $table->string('logo_path')->nullable();
            $table->string('primary_color')->default('#198754');
            $table->string('secondary_color')->default('#0f5132');
            $table->string('banner_image_path')->nullable();
            $table->text('home_intro')->nullable();
            $table->text('about_content')->nullable();
            $table->text('contact_content')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};
