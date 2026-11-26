<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void { Schema::table('promotional_properties', fn (Blueprint $table) => $table->string('overview_background_image')->nullable()->after('overview_image')); }
    public function down(): void { Schema::table('promotional_properties', fn (Blueprint $table) => $table->dropColumn('overview_background_image')); }
};
