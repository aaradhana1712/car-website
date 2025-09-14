<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCarTypesTable extends Migration
{
    public function up()
    {
        Schema::create('car_types', function (Blueprint $table) {
            $table->id();
            $table->string('type'); // e.g., 'SUV'
            $table->string('key')->unique(); // e.g., 'suv' (slug for URLs)
            $table->string('image')->nullable(); // e.g., 'img/car-types/suv.jpg' (for frontend display)
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('car_types');
    }
}