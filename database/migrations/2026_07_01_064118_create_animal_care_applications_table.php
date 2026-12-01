<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAnimalCareApplicationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('animal_care_applications', function (Blueprint $table) {
            $table->id();
            $table->string('first_name') ;
            $table->string('last_name') ;
            $table->string('affiliation') ;
            $table->integer('faculty_id') ;
            $table->integer('department_id') ;
            $table->string('university') ;
            $table->string('national_id') ;
            $table->string('email')->unique() ;
            $table->string('mobile') ;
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
        Schema::dropIfExists('animal_care_applications');
    }
}
