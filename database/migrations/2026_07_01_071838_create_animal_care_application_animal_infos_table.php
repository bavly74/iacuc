<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAnimalCareApplicationAnimalInfosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('animal_care_application_animal_infos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained('animal_care_applications')->onDelete('cascade') ;
            $table->string('strain') ;
            $table->double('age') ;
            $table->boolean('gender') ;
            $table->enum('female_reproductive_status',['mature','immature','pregnant','lactating'])->nullable() ; //if Female (gender=0)
            $table->integer('total_animals_number') ;
            $table->integer('animals_number') ;
            $table->string('parameters_calculation') ;
            $table->string('software_calculation') ;
            $table->string('minimum_calculation') ;
            $table->boolean('is_rare') ;
            $table->longText('species')->nullable() ; // if is_rare = 1
            $table->boolean('is_license_required') ;
            $table->string('license_attach')->nullable() ; //if is_license_required = 1
            $table->string('source') ;
            $table->string('experiment_duration') ;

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
        Schema::dropIfExists('animal_care_application_animal_infos');
    }
}
