<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLivestockVariantsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('livestock_variants', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('stock_id')->nullable();
            $table->unsignedBigInteger('livestock_id');
            $table->string('title');
            $table->text('description');
            $table->timestamps();
            $table->foreign('livestock_id')->references('id')->on('livestocks')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('livestock_variants');
    }
}
