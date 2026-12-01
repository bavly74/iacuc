<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAnimalCareApplicationResearchRiskChemicalsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('animal_care_application_research_risk_chemicals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('research_risk_id');
            $table->foreign('research_risk_id', 'acarrc_risk_fk')
                ->references('id')
                ->on('animal_care_application_research_risks')
                ->onDelete('cascade');
            $table->string('chemical_name') ;
            $table->string('chemical_risk') ;
            $table->longText('how_to_deal') ;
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
        Schema::dropIfExists('animal_care_application_research_risk_chemicals');
    }
}
