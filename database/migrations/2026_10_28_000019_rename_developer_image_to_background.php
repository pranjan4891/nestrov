<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('promotional_properties', function (Blueprint $table) {
            $table->renameColumn('developer_image', 'developer_background_image');
        });
    }

    public function down(): void
    {
        Schema::table('promotional_properties', function (Blueprint $table) {
            $table->renameColumn('developer_background_image', 'developer_image');
        });
    }
};
