<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLivestockPurchasesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('livestock_purchases', function (Blueprint $table) {
            $table->id();
            $table->string('owner_id')->nullable();
            $table->unsignedBigInteger('livestock_id');
            $table->unsignedBigInteger('livestock_variant_id');
            $table->unsignedBigInteger('supplier_id')->nullable();
            $table->date('purchased_date')->nullable();
            $table->string('bill_no')->nullable();
            $table->text('note')->nullable();
            $table->decimal('unit_price', 10, 2);
            $table->integer('quantity');
            $table->decimal('discount', 10, 2);
            $table->decimal('total', 10, 2);

            // Foreign keys
            $table->foreign('livestock_id')->references('id')->on('livestocks')->onDelete('cascade');
            $table->foreign('livestock_variant_id')->references('id')->on('livestock_variants')->onDelete('cascade');
            $table->foreign('supplier_id')->references('id')->on('suppliers')->onDelete('set null');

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
        Schema::dropIfExists('livestock_purchases');
    }
}
