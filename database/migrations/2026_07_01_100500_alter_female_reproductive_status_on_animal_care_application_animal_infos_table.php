<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AlterFemaleReproductiveStatusOnAnimalCareApplicationAnimalInfosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement('ALTER TABLE animal_care_application_animal_infos MODIFY COLUMN female_reproductive_status VARCHAR(255) NULL');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement("ALTER TABLE animal_care_application_animal_infos MODIFY COLUMN female_reproductive_status ENUM('mature','immature','pregnant','lactating') NULL");
    }
}
