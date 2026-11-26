<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\FacadesSchema;
use Illuminate\Database\Schema\Blueprint;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('promotional_properties', 'agent_rera_content')) {
            Schema::table('promotional_properties', function (Blueprint $table) {
                $table->string('agent_rera_content')->nullable()->after('agent_rera_label');
            });
        }

        DB::table('promotional_properties')->whereNull('agent_rera_content')->update([
            'agent_rera_label' => 'Real Estate Agent Name and RERA',
            'agent_rera_content' => 'Mr. Amit Bidhuri, UPRERAAGT17591',
        ]);
    }

    public function down(): void
    {
        if (Schema::hasColumn('promotional_properties', 'agent_rera_content')) {
            Schema::table('promotional_properties', function (Blueprint $table) {
                $table->dropColumn('agent_rera_content');
            });
        }
    }
};
