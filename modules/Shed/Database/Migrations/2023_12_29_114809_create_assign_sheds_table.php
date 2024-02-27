<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAssignShedsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('assign_sheds', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('owner_id')->nullable();
            $table->unsignedBigInteger('livestock_id');
            $table->unsignedBigInteger('livestock_variant_id');
            $table->unsignedBigInteger('shed_id');
            $table->string('batch_no');
            $table->string('batch_title');
            $table->string('assigned_date');
            $table->unsignedInteger('assigned_quantity')->default(0);
            $table->unsignedInteger('sale_quantity')->default(0);
            $table->unsignedInteger('death_quantity')->default(0);
            $table->unsignedInteger('instock_quantity')->default(0);
            $table->longText('description');
            $table->enum('status', ['pending','completed'])->default('pending');
            $table->timestamps();
            $table->foreign('livestock_id')->references('id')->on('livestocks')->onDelete('cascade');
            $table->foreign('livestock_variant_id')->references('id')->on('livestock_variants')->onDelete('cascade');
            $table->foreign('shed_id')->references('id')->on('sheds')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('assign_sheds');
    }
}
