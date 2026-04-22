<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('districts', function (Blueprint $table) {
            $table->foreign('state_id')->references('id')->on('states')->cascadeOnDelete();
        });

        Schema::table('lands', function (Blueprint $table) {
            $table->foreign('state_id')->references('id')->on('states')->cascadeOnDelete();
            $table->foreign('district_id')->references('id')->on('districts')->cascadeOnDelete();
        });

        Schema::table('land_images', function (Blueprint $table) {
            $table->foreign('land_id')->references('id')->on('lands')->cascadeOnDelete();
        });

        Schema::table('inquiries', function (Blueprint $table) {
            $table->foreign('land_id')->references('id')->on('lands')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('inquiries', function (Blueprint $table) {
            $table->dropForeign(['land_id']);
        });

        Schema::table('land_images', function (Blueprint $table) {
            $table->dropForeign(['land_id']);
        });

        Schema::table('lands', function (Blueprint $table) {
            $table->dropForeign(['state_id']);
            $table->dropForeign(['district_id']);
        });

        Schema::table('districts', function (Blueprint $table) {
            $table->dropForeign(['state_id']);
        });
    }
};
