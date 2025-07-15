<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePhIntraStoreCurrentStocks extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ph_intra_store_current_stocks', function (Blueprint $table) {
            $table->id();
            $table->string('intra_store_id',100)->nullable();
            $table->string('intra_store_name',100)->nullable();
            $table->string('item_id',100)->nullable();
            $table->string('item_name',100)->nullable();
            $table->string('batch_id',100)->nullable();
            $table->string('batch_no',100)->nullable();
            $table->string('item_unit',100)->nullable();
            $table->string('item_tax',100)->nullable();
            $table->string('discount_percent',100)->nullable();
            $table->string('discount_amount',100)->nullable();
            $table->string('ptr',100)->nullable();
            $table->string('mrp',100)->nullable();
            $table->string('exp_date',100)->nullable();
            $table->string('loose_qty',100)->nullable();
            $table->string('add_date',100)->nullable();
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
        Schema::dropIfExists('ph_intra_store_current_stocks');
    }
}
