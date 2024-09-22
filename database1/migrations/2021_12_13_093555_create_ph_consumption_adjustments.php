<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePhConsumptionAdjustments extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ph_consumption_adjustments', function (Blueprint $table) {
            $table->id();
            $table->string('order_id',200)->nullable();
            $table->string('adjustment_type',200)->nullable();
            $table->string('department',200)->nullable();
            $table->string('department_type',200)->nullable();
            $table->string('add_date',200)->nullable();
            $table->string('item_id',200)->nullable();
            $table->string('item_code',200)->nullable();
            $table->string('batch_id',200)->nullable();
            $table->string('batch_no',200)->nullable();
            $table->string('adjustment_qty',200)->nullable();
            $table->string('user_id',200)->nullable();
            $table->string('user_name',200)->nullable();
            $table->Text('remarks')->nullable();
            $table->string('timestamp',20)->nullable();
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
        Schema::dropIfExists('ph_consumption_adjustments');
    }
}
