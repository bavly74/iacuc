<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNewsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('news', function (Blueprint $table) {
            $table->id();
            $table->longText('title_en')->nullable();
            $table->longText('title_ar')->nullable();
            $table->longText('body_en')->nullable();
            $table->longText('body_ar')->nullable();
            $table->tinyInteger('is_published');
            $table->string('tags_en')->nullable();
            $table->string('tags_ar')->nullable();
            $table->string('desc_seo_en')->nullable();
            $table->string('desc_seo_ar')->nullable();
            $table->string('image');
            $table->longText('slug_en')->nullable();
            $table->longText('slug_ar')->nullable();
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
        Schema::dropIfExists('news');
    }
}
