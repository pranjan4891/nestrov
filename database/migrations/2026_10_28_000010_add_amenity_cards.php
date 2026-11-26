<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void { Schema::table('promotional_properties', function (Blueprint $table) { $table->json('amenity_items')->nullable(); $table->string('amenities_background_image')->nullable(); }); }
    public function down(): void { Schema::table('promotional_properties', fn (Blueprint $table) => $table->dropColumn(['amenity_items','amenities_background_image'])); }
};
