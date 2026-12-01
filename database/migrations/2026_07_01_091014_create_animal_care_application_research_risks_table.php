<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAnimalCareApplicationResearchRisksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('animal_care_application_research_risks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained('animal_care_applications')->onDelete('cascade') ;
            $table->boolean('hazardous_chemicals_used') ;
            $table->boolean('familiar_with_safety_rules') ;
            $table->longText('how_waste_disposed')->nullable() ;
            $table->boolean('research_involve_fieldwork') ;
            $table->string('where_fieldwork')->nullable() ; //if research_involve_fieldwork = 1
            $table->boolean('received_required_permission_fieldwork');
            $table->string('fieldwork_permission_attach')->nullable() ; //if received_required_permission_fieldwork = 1


             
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
        Schema::dropIfExists('animal_care_application_research_risks');
    }
}
