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
            $table->string('previous_agreement_attachment')->nullable()->after('research_attachment');
            $table->string('outside_asu_agreement_attachment')->nullable()->after('previous_agreement_attachment');
            $table->string('agreement_attachment')->nullable()->after('outside_asu_agreement_attachment');
            $table->string('animal_house_agreement')->after('agreement_attachment');
            $table->string('renewal_request_attachment')->nullable()->after('animal_house_agreement');
            $table->string('conflict_interest_attachment')->nullable()->after('renewal_request_attachment');
            $table->decimal('amount', 10, 2)->after('conflict_interest_attachment');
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
            $table->dropColumn(['research_attachment', 'previous_agreement_attachment', 'outside_asu_agreement_attachment', 'agreement_attachment', 'animal_house_agreement', 'renewal_request_attachment', 'conflict_interest_attachment', 'amount']);
        });
    }
}
