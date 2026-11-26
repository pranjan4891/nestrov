<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void { Schema::table('promotional_properties', fn (Blueprint $table) => $table->string('amenities_background_image_alt')->nullable()->after('amenities_background_image')); }
    public function down(): void { Schema::table('promotional_properties', fn (Blueprint $table) => $table->dropColumn('amenities_background_image_alt')); }
};
