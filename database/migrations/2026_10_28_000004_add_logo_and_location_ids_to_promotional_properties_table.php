<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void { Schema::table('promotional_properties', function (Blueprint $table) {
        $table->foreignId('country_id')->nullable()->after('country')->constrained('countries')->nullOnDelete();
        $table->foreignId('city_id')->nullable()->after('city')->constrained('locations')->nullOnDelete();
    }); }
    public function down(): void { Schema::table('promotional_properties', function (Blueprint $table) { $table->dropForeign(['country_id']); $table->dropForeign(['city_id']); $table->dropColumn(['country_id','city_id']); }); }
};
