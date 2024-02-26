<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateStaffPaymentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('staff_payments', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('owner_id')->nullable();
            $table->foreignId('staff_id')->constrained('staff')->cascadeOnDelete();
            $table->string('prss_id')->nullable();
            $table->string('isss_id')->nullable();
            $table->string('recieve_amount');
            $table->string('Paid_by');
            $table->string('checque_no');
            $table->string('reference');
            $table->string('date');
            $table->string('description');
            $table->string('status')->default(1);
            $table->string('sale_type');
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
        Schema::dropIfExists('staff_payments');
    }
}
