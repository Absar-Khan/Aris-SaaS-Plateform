<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLivestocksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('livestocks', function (Blueprint $table) {
            $table->bigIncrements('id');
            // $table->unsignedBigInteger('stock_id');
            // $table->unsignedBigInteger('type_id');
            $table->string('stock_id')->nullable();
            $table->string('type_id')->nullable();
            $table->string('name');
            $table->longText('description');
            $table->timestamps();
            // $table->foreign('stock_id')->references('id')->on('stocks');
            // $table->foreign('type_id')->references('id')->on('types');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('livestocks');
    }
}
