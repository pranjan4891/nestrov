<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('promotional_properties', function (Blueprint $table) {
            $table->id();
            $table->string('country')->nullable();
            $table->string('city')->nullable();
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->text('meta_keywords')->nullable();
            $table->longText('google_tag_script')->nullable();
            $table->longText('conversion_script')->nullable();
            $table->string('brand_name')->nullable();
            $table->string('hotline')->nullable();
            $table->string('hero_title')->nullable();
            $table->string('hero_subtitle')->nullable();
            $table->string('hero_location')->nullable();
            $table->json('hero_facts')->nullable();
            $table->string('hero_heading')->nullable();
            $table->string('hero_description')->nullable();
            $table->string('hero_price')->nullable();
            $table->string('overview_label')->nullable();
            $table->string('overview_title')->nullable();
            $table->text('overview_description')->nullable();
            $table->string('amenities_title')->nullable();
            $table->json('amenities')->nullable();
            $table->string('price_label')->nullable();
            $table->string('price_title')->nullable();
            $table->string('plot_size')->nullable();
            $table->string('plot_price')->nullable();
            $table->string('payment_plan')->nullable();
            $table->string('floorplan_title')->nullable();
            $table->json('floorplans')->nullable();
            $table->string('gallery_title')->nullable();
            $table->json('gallery_images')->nullable();
            $table->string('location_title')->nullable();
            $table->text('location_description')->nullable();
            $table->json('location_advantages')->nullable();
            $table->text('map_url')->nullable();
            $table->string('developer_title')->nullable();
            $table->text('developer_description')->nullable();
            $table->string('hero_image')->nullable();
            $table->string('hero_image_2')->nullable();
            $table->string('overview_image')->nullable();
            $table->string('brochure_image')->nullable();
            $table->boolean('status')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void { Schema::dropIfExists('promotional_properties'); }
};
