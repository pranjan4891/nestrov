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
        Schema::create('services', function (Blueprint $table) {
            $table->id();
           $table->string('title');
            $table->string('subtitle')->nullable(); // Naya Field
            $table->text('description');
            $table->string('image')->nullable();    // Image 1
            $table->string('icon')->nullable();     // Image 2 (Icon/Secondary)
            $table->string('popup_id')->nullable();
            $table->boolean('status')->default(1);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
