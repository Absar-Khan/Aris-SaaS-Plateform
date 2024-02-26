<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateProductionStocksTable extends Migration
{

    public function up()
    {
        Schema::create('production_stocks', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('owner_id')->nullable();
            $table->foreignId('assignproduct_id')->constrained('assign_products')->cascadeOnDelete();
            $table->string('product_id');
            $table->string('production_quantity');
            $table->string('date');
            $table->text('description');
            $table->timestamps();
        });
    }


    public function down()
    {
        Schema::dropIfExists('production_stocks');
    }
}
