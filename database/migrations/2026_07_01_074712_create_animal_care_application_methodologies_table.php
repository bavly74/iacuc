<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAnimalCareApplicationMethodologiesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('animal_care_application_methodologies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained('animal_care_applications')->onDelete('cascade') ;
            $table->boolean('perform_euthanasia') ;
            $table->enum('chemical_method',
                        [
                        'anesthetic_overdose',
                        'decapitation_under_anesthesia',
                        'cervical_dislocation_under_anesthesia',
                        'exsanguination_perfusion_under_anesthesia',
                        'other_method'
                        ]
                    )->nullable(); //if perform_euthanasia=1
            $table->string('other_chemical_method')->nullable() ; //if other_method        
            $table->string('drug')->nullable() ; //if chemical_method        
            $table->string('dose')->nullable() ; //if chemical_method        
            $table->string('route')->nullable() ; //if chemical_method        

            $table->enum('physical_method',
                        [
                        'decapitation',
                        'cervical_dislocation',
                        ]
                    )->nullable() ; //if perform_euthanasia=1
            $table->longText('physical_method_description')->nullable() ; //if physical_method      

            $table->enum('pain_category',['A','B','C','D','E'])->nullable() ;

            //Micro-environment 
            $table->enum('housing',['group','individual'])->nullable() ;
            $table->enum('cage_type',['standard','non_standard'])->nullable() ;
            $table->enum('bedding',['normal','special'])->nullable() ;
            $table->enum('feeding',['normal','special_diet'])->nullable() ;
            $table->enum('watering',['normal','supplemented'])->nullable() ;
            //End Micro-environment 

            //Macro-environment
            $table->enum('temprature',['ambient','other'])->nullable() ;
            $table->string('other_temprature')->nullable() ; //if other_temprature
            $table->enum('humidity',['ambient','other'])->nullable() ;
            $table->string('other_humidity')->nullable() ; //if other_humidity
            //End Macro-environment 

            $table->longText('environment_specification')->nullable() ;
            $table->string('experimental_work_place')->nullable() ; 
            $table->boolean('facilities_available') ;
            $table->string('weekdays_caring_person')->nullable() ;
            $table->string('weekdays_holidays_caring_person')->nullable() ;
            $table->boolean('health_risk') ;

            $table->enum('method_of_disposal',['incinerator_of_faculty_of_medicine','other'])->nullable() ;
            $table->longText('other_method_of_disposal')->nullable() ; // if method_of_disposal=other

            $table->string('species_name')->nullable() ;
            $table->string('species_procedure')->nullable() ;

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
        Schema::dropIfExists('animal_care_application_methodologies');
    }
}
