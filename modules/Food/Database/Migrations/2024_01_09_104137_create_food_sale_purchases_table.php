<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateFoodSalePurchasesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('food_sale_purchases', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->foreignId('foodlist_id')->constrained('food_lists')->cascadeOnDelete();
            $table->foreignId('supplier_id')->constrained('suppliers')->cascadeOnDelete();
            $table->string('purchase_date')->nullable();
            $table->string('note')->nullable();
            $table->string('unit_price');
            $table->string('quantity');
            $table->string('discount');
            $table->string('total');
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
        Schema::dropIfExists('food_sale_purchases');
    }
}
