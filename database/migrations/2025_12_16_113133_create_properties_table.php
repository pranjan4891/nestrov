<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('properties', function (Blueprint $table) {
            $table->id();

            // Relations
            $table->foreignId('property_type_id')
                  ->constrained('property_types')
                  ->cascadeOnDelete();

            // Basic Info
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();

            // Pricing & Sizes
            $table->decimal('price', 15, 2)->nullable();
            $table->string('villa_size')->nullable();
            $table->string('property_size')->nullable();
            $table->string('garage_size')->nullable();

            // Rooms
            $table->unsignedTinyInteger('bedrooms')->nullable();
            $table->unsignedTinyInteger('bathrooms')->nullable();

            // Year
            $table->date('year_built')->nullable();

            // Location
            $table->text('address')->nullable();
            $table->string('latitude')->nullable();
            $table->string('longitude')->nullable();
            $table->text('map_url')->nullable();

            // Flags
            $table->boolean('is_featured')->default(0);
            $table->boolean('is_active')->default(1);

            // Business status
            $table->string('listing_status')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};
