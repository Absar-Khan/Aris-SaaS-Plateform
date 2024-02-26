<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateVaccinationSchedulesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('vaccination_schedules', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('owner_id')->nullable();
            $table->foreignId('vaccine_id')->constrained();
            $table->foreignId('variant_id')->constrained();
            $table->foreignId('shed_id')->constrained();
            $table->date('scheduled_date');
            $table->date('administered_date')->nullable();
            $table->date('last_vaccine_issue_date')->nullable();
            $table->date('last_vaccinated')->nullable();
            $table->date('next_vaccination')->nullable();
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
        Schema::dropIfExists('vaccination_schedules');
    }
}
