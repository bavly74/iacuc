<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAnimalCareApplicationResearchDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('animal_care_application_research_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained('animal_care_applications')->onDelete('cascade') ;
            $table->enum('submission_type', ['new_protocol', 'renewal', 'amendment']);
            $table->enum('project_type', ['thesis', 'research']);
            $table->string('title_en') ;
            $table->string('title_ar') ;
            $table->longText('objectives')->nullable() ;
            $table->string('experimental_design')->nullable() ;
            $table->longText('scientific_importance')->nullable();
            $table->string('subject_area');
            $table->tinyInteger('is_funded'); // 1-yes 2-no 3-pending
            $table->string('funding_source')->nullable();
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
        Schema::dropIfExists('animal_care_application_research_details');
    }
}
