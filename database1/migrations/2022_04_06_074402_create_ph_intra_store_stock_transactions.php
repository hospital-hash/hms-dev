<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePhIntraStoreStockTransactions extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ph_intra_store_stock_transactions', function (Blueprint $table) {
            $table->id();
            $table->string('store_id',100)->nullable();
            $table->string('store_name',100)->nullable();
            $table->string('transaction_for',100)->nullable();
            $table->string('transaction_id',100)->nullable();
            $table->string('batch_id',100)->nullable();
            $table->string('batch_no',100)->nullable();
            $table->string('item_id',100)->nullable();
            $table->string('item_name',100)->nullable();
            $table->string('item_unit',100)->nullable();
            $table->string('category',100)->nullable();
            $table->string('ptr',100)->nullable();
            $table->string('mrp',100)->nullable();
            $table->string('exp_date',100)->nullable();
            $table->string('transaction_type',100)->nullable();
            $table->string('credit_qty',100)->nullable();
            $table->string('debit_qty',100)->nullable();
            $table->string('balance_qty',100)->nullable();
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
        Schema::dropIfExists('ph_intra_store_stock_transactions');
    }
}
