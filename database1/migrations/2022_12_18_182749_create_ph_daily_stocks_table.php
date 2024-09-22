<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePhDailyStocksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ph_daily_stocks', function (Blueprint $table) {
            $table->id();
            $table->string('item_id',10)->nullable();
            $table->string('item_name',100)->nullable();
            $table->string('batch_id',10)->nullable();
            $table->string('batch_no',100)->nullable();
            $table->string('unit',10)->nullable();
            $table->string('category',100)->nullable();
            $table->decimal('mrp',20,2)->default(00.00)->nullable();
            $table->decimal('ptr',20,2)->default(00.00)->nullable();
            $table->decimal('sale_price',20,2)->default(00.00)->nullable();
            $table->decimal('ptr_price',20,2)->default(00.00)->nullable();
            $table->decimal('opening_stock_quantity',20,2)->default(00.00)->nullable();
            $table->decimal('opening_stock_total_amount',20,2)->default(00.00)->nullable();
            $table->decimal('purchase_quantity',20,2)->default(00.00)->nullable();
            $table->decimal('purchase_quantity_total_amount',20,2)->default(00.00)->nullable();
            $table->decimal('purchase_return_quantity',20,2)->default(00.00)->nullable();
            $table->decimal('purchase_return_quantity_total_amount',20,2)->default(00.00)->nullable();
            $table->decimal('intra_store_issue_quantity',20,2)->default(00.00)->nullable();
            $table->decimal('intra_store_issue_quantity_total_amount',20,2)->default(00.00)->nullable();
            $table->decimal('intal_store_return_quantity',20,2)->default(00.00)->nullable();
            $table->decimal('intal_store_return_quantity_total_amount',20,2)->default(00.00)->nullable();
            $table->decimal('sale_quantity',20,2)->default(00.00)->nullable();
            $table->decimal('sale_quantity_total_amount',20,2)->default(00.00)->nullable();
            $table->decimal('sale_retrun_quantity',20,2)->default(00.00)->nullable();
            $table->decimal('sale_retrun_quantity_total_amount',20,2)->default(00.00)->nullable();
            $table->decimal('stock_adjustiement_quantity',20,2)->default(00.00)->nullable();
            $table->decimal('stock_adjustiement_quantity_total_amount',20,2)->default(00.00)->nullable();
            $table->decimal('closing_quantity',20,2)->default(00.00)->nullable();
            $table->decimal('closing_quantity_total_amount',20,2)->default(00.00)->nullable();
            $table->string('status',10)->default(1)->comment('0 deactive, 1 active, 2 delete');
            $table->string('timestamp',20)->nullable();
            $table->string('current_date',20)->nullable();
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
        Schema::dropIfExists('ph_daily_stocks');
    }
}
