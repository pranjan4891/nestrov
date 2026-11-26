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
        Schema::create('contact_pages', function (Blueprint $table) {
           $table->id();
        $table->string('banner_image')->nullable();
        $table->string('banner_title')->default('Contact us');

        // Locations (Dubai, Pune, Bangalore)
        $table->string('loc1_name')->nullable();
        $table->text('loc1_address')->nullable();
        $table->string('loc2_name')->nullable();
        $table->text('loc2_address')->nullable();
        $table->string('loc3_name')->nullable();
        $table->text('loc3_address')->nullable();

        // Get in Touch Section
        $table->text('touch_desc')->nullable();
        $table->string('phone')->nullable();
        $table->string('email')->nullable();
        $table->string('main_address')->nullable();
        
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contact_pages');
    }
};
