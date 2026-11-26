<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void { Schema::table('promotional_properties', function (Blueprint $table) { $table->string('amenities_background_type')->default('image')->after('amenities_background_image'); $table->string('amenities_background_color')->default('#0b3153')->after('amenities_background_type'); }); }
    public function down(): void { Schema::table('promotional_properties', fn (Blueprint $table) => $table->dropColumn(['amenities_background_type', 'amenities_background_color'])); }
};
