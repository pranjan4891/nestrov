<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void { Schema::table('promotional_properties', function (Blueprint $table) {
        $table->string('logo_image')->nullable()->after('hotline');
        $table->json('slider_images')->nullable()->after('hero_image_2');
    }); }
    public function down(): void { Schema::table('promotional_properties', fn (Blueprint $table) => $table->dropColumn(['logo_image','slider_images'])); }
};
