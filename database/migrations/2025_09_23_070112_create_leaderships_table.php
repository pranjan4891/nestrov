<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('leaderships', function (Blueprint $table) {
            $table->id();

            // Section heading & description
            $table->string('heading')->nullable();
            $table->text('description')->nullable();

            // Leader 1
            $table->string('image1')->nullable();
            $table->string('name1')->nullable();
            $table->string('designation1')->nullable();

            // Leader 2
            $table->string('image2')->nullable();
            $table->string('name2')->nullable();
            $table->string('designation2')->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('leaderships');
    }
};
