<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEventsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('title_en')->unique()->nullable();
            $table->string('title_ar')->unique()->nullable();
            $table->longText('body_en')->nullable();
            $table->longText('body_ar')->nullable();
            $table->boolean('is_published');
            $table->string('tags_en')->nullable();
            $table->string('tags_ar')->nullable();
            $table->string('desc_seo_en')->nullable();
            $table->string('desc_seo_ar')->nullable();
            $table->string('image');
            $table->foreignId('created_by')->nullable()->references('id')->on('users')->onDelete('set null');
            $table->date('start_at');
            $table->date('end_at');
            $table->string('slug_en')->nullable();
            $table->string('slug_ar')->nullable();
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
        Schema::dropIfExists('events');
    }
}
