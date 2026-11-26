<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('promotional_properties', function (Blueprint $table) {
            $table->string('disclaimer_label')->nullable();
            $table->text('disclaimer_content')->nullable();
            $table->string('privacy_policy_label')->nullable();
            $table->string('privacy_policy_file')->nullable();
            $table->string('agent_rera_label')->nullable();
            $table->string('agent_rera_file')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('promotional_properties', function (Blueprint $table) {
            $table->dropColumn(['disclaimer_label', 'disclaimer_content', 'privacy_policy_label', 'privacy_policy_file', 'agent_rera_label', 'agent_rera_file']);
        });
    }
};
