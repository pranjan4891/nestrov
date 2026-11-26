<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('promotional_properties', function (Blueprint $table) {
            $table->text('slider_images')->nullable()->change();
        });
        $rows = DB::table('promotional_properties')->get(['id', 'hero_image', 'hero_image_2', 'slider_images']);
        foreach ($rows as $row) {
            $images = $row->slider_images ? (json_decode($row->slider_images, true) ?: explode(',', $row->slider_images)) : [];
            foreach ([$row->hero_image, $row->hero_image_2] as $image) if ($image && !in_array($image, $images, true)) $images[] = $image;
            DB::table('promotional_properties')->where('id', $row->id)->update(['slider_images' => implode(',', array_filter($images))]);
        }
        Schema::table('promotional_properties', function (Blueprint $table) {
            $table->dropColumn(['hero_image', 'hero_image_2']);
        });
    }
    public function down(): void { Schema::table('promotional_properties', function (Blueprint $table) { $table->string('hero_image')->nullable(); $table->string('hero_image_2')->nullable(); }); }
};
