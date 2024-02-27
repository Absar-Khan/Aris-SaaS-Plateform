<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAssignVaccinesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('assign_vaccines', function (Blueprint $table) {
            $table->id();
            $table->string('owner_id')->nullable();
            $table->unsignedBigInteger('variant_id');
            $table->unsignedBigInteger('vaccine_id');
            $table->json('vaccine_routing_id');
            $table->json('vaccination_days');
            $table->json('description')->nullable();
            $table->timestamps();

            $table->foreign('variant_id')->references('id')->on('livestock_variants')->onDelete('cascade');
            $table->foreign('vaccine_id')->references('id')->on('vaccines')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('assign_vaccines');
    }
}
