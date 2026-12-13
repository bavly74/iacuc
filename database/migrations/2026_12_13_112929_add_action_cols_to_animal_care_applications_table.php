<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddActionColsToAnimalCareApplicationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('animal_care_applications', function (Blueprint $table) {
            $table->enum('status', ['approved', 'disapproved', 'deferred','minor_changes','pending'])->default('pending');
            $table->text('comments')->nullable();
            $table->string('certificate')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('animal_care_applications', function (Blueprint $table) {
            $table->dropColumn(['status', 'comments', 'certificate']);
        });
    }
}
