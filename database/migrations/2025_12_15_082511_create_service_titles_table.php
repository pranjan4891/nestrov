<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('service_titles', function (Blueprint $table) {
            $table->id();
            $table->string('main_title');       // OUR SERVICES
            $table->text('description');        // Description text
            $table->string('highlight_text');   // Highlight line
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_titles');
    }
};
