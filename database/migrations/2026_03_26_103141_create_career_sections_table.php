<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('career_sections', function (Blueprint $table) {
            $table->id();
        $table->string('banner_image')->nullable();
        $table->string('hero_title')->default('CAREER');
        $table->string('btn_text')->default('JOB OPENING');
        $table->string('btn_link')->default('#');
        $table->text('team_title')->nullable(); // Text for <br> support
        $table->string('office_count')->default('0');
        $table->string('employee_count')->default('0');
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('career_sections');
    }
};
