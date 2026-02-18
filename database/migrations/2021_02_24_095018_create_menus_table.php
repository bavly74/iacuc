<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMenusTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('menus', function (Blueprint $table) {
            $table->id();
            $table->integer('parent_id');
            $table->string('title_en')->nullable();
            $table->string('title_ar')->nullable();
            $table->string('link_en')->nullable();
            $table->string('link_ar')->nullable();
            $table->string('link_target');
            $table->integer('sort');
            $table->integer('sub_menu_id')->default(0);
            $table->foreignId('created_by')->nullable()->references('id')->on('users')->onDelete('set null');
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
        Schema::dropIfExists('menus');
    }
}
