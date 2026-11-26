<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('promotional_properties', 'city')) {
            Schema::table('promotional_properties', function (Blueprint $table) {
                $table->string('city')->nullable()->after('country_id');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('promotional_properties', 'city')) {
            Schema::table('promotional_properties', function (Blueprint $table) {
                $table->dropColumn('city');
            });
        }
    }
};
