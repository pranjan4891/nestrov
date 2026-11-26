<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('promotional_properties', function (Blueprint $table) {
            $table->string('developer_image')->nullable()->after('developer_description');
        });
    }

    public function down(): void
    {
        Schema::table('promotional_properties', function (Blueprint $table) {
            $table->dropColumn('developer_image');
        });
    }
};
