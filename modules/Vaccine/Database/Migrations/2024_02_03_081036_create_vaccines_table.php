<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateVaccinesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('vaccines', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('owner_id')->nullable();
            $table->unsignedBigInteger('unit_id');
            $table->string('name');
            $table->integer('assigned_quantity');
            $table->integer('used_quantity')->default(0);
            $table->integer('wasted_quantity')->default(0);
            $table->integer('instock_quantity')->default(0);
            $table->longText('description');
            $table->enum('status', [0,1])->default(1);
            $table->foreign('unit_id')->references('id')->on('units')->onDelete('cascade');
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
        Schema::dropIfExists('vaccines');
    }
}
