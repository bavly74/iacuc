<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStatisticsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('statistics', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('students_count')->nullable();
            $table->unsignedBigInteger('postgraduate_count')->nullable();
            $table->unsignedBigInteger('international_count')->nullable();
            $table->unsignedBigInteger('employees_count')->nullable();
            $table->unsignedBigInteger('centers_count')->nullable();
            $table->unsignedBigInteger('staff_count')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('statistics');
    }
}
