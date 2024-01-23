<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAssignBatchesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('assign_batches', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->foreignId('foodlist_id')->constrained('food_lists')->cascadeOnDelete();
            $table->string('demand');
            $table->foreignId('shedassign_id')->constrained('assign_sheds')->cascadeOnDelete();
            // $table->string('batch');
            $table->string('description');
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
        Schema::dropIfExists('assign_batches');
    }
}
