<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAnimalCareApplicationSupervisorsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('animal_care_application_supervisors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained('animal_care_applications')->onDelete('cascade') ;
            $table->string('name') ;
            $table->string('affiliation') ;
            $table->string('email')->unique() ;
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
        Schema::dropIfExists('animal_care_application_supervisors');
    }
}
