<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePhIntraStoreDirectBatchStocksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ph_intra_store_direct_batch_stocks', function (Blueprint $table) {
            $table->id();
            $table->string('intra_store_id',30)->nullable();
            $table->string('intra_store_name',100)->nullable();
            $table->string('item_id',30)->nullable();
            $table->string('item_name',100)->nullable();
            $table->string('batch_no',30)->nullable();
            $table->string('unit',100)->nullable();
            $table->string('category',30)->nullable();
            $table->string('mrp',100)->nullable();
            $table->string('sale_rs',30)->nullable();
            $table->string('sys_qty',100)->nullable();
            $table->string('loose_qty',100)->nullable();
            $table->string('expiry_date',30)->nullable();
            $table->string('ptr',100)->nullable();
            $table->string('created_by_id',20)->nullable();
            $table->string('center_code',20)->nullable();
            $table->string('created_by_name',100)->nullable();
            $table->string('status',10)->default(1)->comment('0 deactive, 1 active, 2 delete');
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
        Schema::dropIfExists('ph_intra_store_direct_batch_stocks');
    }
}
