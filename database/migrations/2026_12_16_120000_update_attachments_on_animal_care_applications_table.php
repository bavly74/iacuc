<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateAttachmentsOnAnimalCareApplicationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $hasPreviousAgreement = Schema::hasColumn('animal_care_applications', 'previous_agreement_attachment');
        $hasOutsideAsu = Schema::hasColumn('animal_care_applications', 'outside_asu_agreement_attachment');
        $hasAgreement = Schema::hasColumn('animal_care_applications', 'agreement_attachment');
        $hasAnimalHouse = Schema::hasColumn('animal_care_applications', 'animal_house_agreement');
        $hasRenewal = Schema::hasColumn('animal_care_applications', 'renewal_request_attachment');
        $hasConflictInterest = Schema::hasColumn('animal_care_applications', 'conflict_interest_attachment');
        $hasOtherAttachment = Schema::hasColumn('animal_care_applications', 'other_attachment');

        Schema::table('animal_care_applications', function (Blueprint $table) use (
            $hasPreviousAgreement,
            $hasOutsideAsu,
            $hasAgreement,
            $hasAnimalHouse,
            $hasRenewal,
            $hasConflictInterest,
            $hasOtherAttachment
        ) {
            if (!$hasPreviousAgreement) {
                $table->string('previous_agreement_attachment')->nullable()->after('research_attachment');
            }
            if (!$hasOutsideAsu) {
                $table->string('outside_asu_agreement_attachment')->nullable()->after('previous_agreement_attachment');
            }
            if (!$hasAgreement) {
                $table->string('agreement_attachment')->nullable()->after('outside_asu_agreement_attachment');
            }
            if (!$hasAnimalHouse) {
                $table->string('animal_house_agreement')->nullable()->after('agreement_attachment');
            }
            if (!$hasRenewal) {
                $table->string('renewal_request_attachment')->nullable()->after('animal_house_agreement');
            }
            if (!$hasConflictInterest) {
                $table->string('conflict_interest_attachment')->nullable()->after('renewal_request_attachment');
            }
            if ($hasOtherAttachment) {
                $table->dropColumn('other_attachment');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        $columnsToDrop = array_values(array_filter([
            'previous_agreement_attachment',
            'outside_asu_agreement_attachment',
            'agreement_attachment',
            'animal_house_agreement',
            'renewal_request_attachment',
            'conflict_interest_attachment',
        ], function ($column) {
            return Schema::hasColumn('animal_care_applications', $column);
        }));

        $hasOtherAttachment = Schema::hasColumn('animal_care_applications', 'other_attachment');

        Schema::table('animal_care_applications', function (Blueprint $table) use ($columnsToDrop, $hasOtherAttachment) {
            if (!$hasOtherAttachment) {
                $table->string('other_attachment')->nullable()->after('research_attachment');
            }
            if (!empty($columnsToDrop)) {
                $table->dropColumn($columnsToDrop);
            }
        });
    }
}
