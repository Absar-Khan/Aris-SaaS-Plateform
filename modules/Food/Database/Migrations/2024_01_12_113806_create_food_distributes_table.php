<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateFoodDistributesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('food_distributes', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->foreignId('shedassign_id')->constrained('assign_sheds')->cascadeOnDelete();
            $table->foreignId('foodlist_id')->constrained('food_lists')->cascadeOnDelete();
            $table->foreignId('assign_batch_id')->constrained('assign_batches')->cascadeOnDelete();
            $table->string('distribute');
            $table->string('note');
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
        Schema::dropIfExists('food_distributes');
    }
}
