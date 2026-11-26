<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('promotional_properties_enquiery', function (Blueprint $table) {
            $table->id();
            $table->foreignId('promotional_property_id')->constrained('promotional_properties')->cascadeOnDelete();
            $table->string('property_slug');
            $table->string('property_name')->nullable();
            $table->string('user_name');
            $table->string('phone', 30);
            $table->string('email');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('promotional_properties_enquiery');
    }
};
