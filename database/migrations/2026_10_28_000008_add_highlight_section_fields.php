<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void { Schema::table('promotional_properties', function (Blueprint $table) {
        $table->string('highlight_label')->nullable();
        $table->string('highlight_title')->nullable();
        $table->text('highlight_description')->nullable();
        $table->string('highlight_image')->nullable();
        $table->string('highlight_background_image')->nullable();
    }); }
    public function down(): void { Schema::table('promotional_properties', fn (Blueprint $table) => $table->dropColumn(['highlight_label','highlight_title','highlight_description','highlight_image','highlight_background_image'])); }
};
