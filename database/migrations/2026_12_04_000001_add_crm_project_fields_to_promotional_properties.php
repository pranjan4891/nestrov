<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('promotional_properties', function (Blueprint $table) {
            $table->string('crm_project_id')->nullable()->after('country_id');
            $table->string('crm_project_name')->nullable()->after('crm_project_id');
            $table->string('crm_project_location')->nullable()->after('crm_project_name');
        });
    }

    public function down(): void
    {
        Schema::table('promotional_properties', function (Blueprint $table) {
            $table->dropColumn(['crm_project_id', 'crm_project_name', 'crm_project_location']);
        });
    }
};
