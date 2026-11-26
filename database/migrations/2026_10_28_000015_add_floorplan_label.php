<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration { public function up(): void { Schema::table('promotional_properties', fn (Blueprint $table) => $table->string('floorplan_label')->nullable()->after('floorplan_title')); } public function down(): void { Schema::table('promotional_properties', fn (Blueprint $table) => $table->dropColumn('floorplan_label')); } };
