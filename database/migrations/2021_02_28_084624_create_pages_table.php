<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePagesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('title_en')->nullable()->unique();
            $table->string('title_ar')->nullable()->unique();
            $table->longText('body_en')->nullable();
            $table->longText('body_ar')->nullable();
            $table->tinyInteger('is_published');
            $table->string('tags_en')->nullable();
            $table->string('tags_ar')->nullable();
            $table->string('desc_seo_en')->nullable();
            $table->string('desc_seo_ar')->nullable();
            $table->string('image')->default('/uploads/default/internal_bg.jpg');
            $table->foreignId('created_by')->nullable()->references('id')->on('users')->onDelete('set null');
            $table->string('slug_en')->nullable();
            $table->string('slug_ar')->nullable();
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
        Schema::dropIfExists('pages');
    }
}
