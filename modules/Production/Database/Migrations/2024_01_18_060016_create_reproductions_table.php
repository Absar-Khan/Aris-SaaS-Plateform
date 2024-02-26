<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateReproductionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('reproductions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('owner_id')->nullable();
            $table->foreignId('shedassign_id')->constrained('assign_sheds')->cascadeOnDelete();
            $table->foreignId('livestockvariant_id')->constrained('livestock_variants')->cascadeOnDelete();
            $table->string('birth_quantity');
            $table->string('birth_date');
            $table->string('new_shed_id');
            $table->string('new_batch_no');
            $table->string('new_batch_title');
            $table->string('selling_price');
            $table->string('assign_date');
            $table->text('description');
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
        Schema::dropIfExists('reproductions');
    }
}
