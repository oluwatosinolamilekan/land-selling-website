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
        Schema::create('lands', function (Blueprint $table) {
            $table->id();
            $table->foreignId('state_id');
            $table->foreignId('district_id');
            $table->string('title');
            $table->decimal('price_total', 15, 2);
            $table->decimal('price_per_unit', 15, 2)->nullable();
            $table->enum('price_type', ['fixed', 'negotiable'])->default('fixed');
            $table->string('land_size');
            $table->string('area_address');
            $table->string('map_link')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->text('description');
            $table->enum('status', ['available', 'sold'])->default('available');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lands');
    }
};
