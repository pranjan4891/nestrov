<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $columns = [
            'amenities', 'plot_size', 'plot_price', 'floorplans', 'gallery_images',
            'overview_image', 'overview_background_image', 'background_images',
        ];

        $existing = array_values(array_filter($columns, fn ($column) => Schema::hasColumn('promotional_properties', $column)));
        if ($existing) {
            Schema::table('promotional_properties', function (Blueprint $table) use ($existing) {
                $table->dropColumn($existing);
            });
        }
    }

    public function down(): void
    {
        Schema::table('promotional_properties', function (Blueprint $table) {
            $table->json('amenities')->nullable();
            $table->string('plot_size')->nullable();
            $table->string('plot_price')->nullable();
            $table->json('floorplans')->nullable();
            $table->json('gallery_images')->nullable();
            $table->string('overview_image')->nullable();
            $table->string('overview_background_image')->nullable();
            $table->json('background_images')->nullable();
        });
    }
};
