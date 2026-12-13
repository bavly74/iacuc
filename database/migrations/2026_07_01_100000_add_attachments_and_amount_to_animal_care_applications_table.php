<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAttachmentsAndAmountToAnimalCareApplicationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('animal_care_applications', function (Blueprint $table) {
            $table->string('research_attachment')->after('mobile');
            $table->string('other_attachment')->nullable()->after('research_attachment');
            $table->decimal('amount', 10, 2)->after('other_attachment');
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
            $table->dropColumn(['research_attachment', 'other_attachment', 'amount']);
        });
    }
}
