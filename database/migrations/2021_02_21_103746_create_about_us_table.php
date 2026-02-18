<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAboutUsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('about_us', function (Blueprint $table) {
            $table->id();
            $table->string('about_title_en')->nullable();
            $table->string('about_title_ar')->nullable();
            $table->longText('about_vission_en')->nullable();
            $table->longText('about_vission_ar')->nullable();
            $table->longText('about_mission_en')->nullable();
            $table->longText('about_mission_ar')->nullable();
            $table->longText('about_desc_en')->nullable();
            $table->longText('about_desc_ar')->nullable();
            $table->string('link_en')->nullable();
            $table->string('link_ar')->nullable();
            $table->string('image');
            $table->tinyInteger('type');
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
        Schema::dropIfExists('settings');
    }
}
