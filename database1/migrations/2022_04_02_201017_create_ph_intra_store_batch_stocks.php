<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePhIntraStoreBatchStocks extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ph_intra_store_batch_stocks', function (Blueprint $table) {
            $table->id();
            $table->string('intra_store_id',20)->nullable();
            $table->string('intra_store_name',100)->nullable();
            $table->string('item_id',20)->nullable();
            $table->string('item_name',100)->nullable();
            $table->string('batch_no',20)->nullable();
            $table->string('unit',20)->nullable();
            $table->string('category',20)->nullable();
            $table->string('mrp',20)->nullable();
            $table->string('sale_rs',20)->nullable();
            $table->string('sys_qty',20)->nullable();
            $table->string('loose_qty',20)->nullable();
            $table->string('expiry_date',20)->nullable();
            $table->string('ptr',20)->nullable();
            $table->string('status',10)->default(1)->comment('1 active, 0 in-active');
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
        Schema::dropIfExists('ph_intra_store_batch_stocks');
    }
}
