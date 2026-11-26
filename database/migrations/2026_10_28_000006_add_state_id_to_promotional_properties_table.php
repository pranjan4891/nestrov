<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void { Schema::table('promotional_properties', function (Blueprint $table) { $table->foreignId('state_id')->nullable()->after('country_id')->constrained('states')->nullOnDelete(); }); }
    public function down(): void { Schema::table('promotional_properties', function (Blueprint $table) { $table->dropForeign(['state_id']); $table->dropColumn('state_id'); }); }
};
