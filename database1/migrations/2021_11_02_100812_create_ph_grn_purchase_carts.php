<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePhGrnPurchaseCarts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ph_grn_purchase_carts', function (Blueprint $table) {
            $table->id();
            $table->string('receipt_no',50)->nullable();
            $table->string('order_id',50)->nullable();
            $table->string('grn_no',50)->nullable();
            $table->string('add_date',50)->nullable();
            $table->string('vendor_id',50)->nullable();
            $table->string('invoice_number',50)->nullable();
            $table->string('item_type',50)->nullable();
            $table->string('item_name',200)->nullable();
            $table->string('item_id',50)->nullable();
            $table->string('hsn_code',100)->nullable();
            $table->string('department_id',100)->nullable();
            $table->string('ph_schdule_drug_id',100)->nullable();
            $table->string('ph_schdule_drug_name',100)->nullable();
            $table->string('ph_packaging_id',100)->nullable();
            $table->string('ph_packaging_name',100)->nullable();
            $table->string('item_unit',50)->nullable();
            $table->string('item_category',50)->nullable();
            $table->string('batch_no',50)->nullable();
            $table->string('exp_date',50)->nullable();
            $table->string('item_mrp',50)->nullable();
            $table->string('item_sale_rs',50)->nullable();
            $table->string('item_grn_qty',50)->nullable();
            $table->string('item_fr_qty',50)->nullable();
            $table->string('prev_batch_sys_qty',50)->nullable();
            $table->string('prev_batch_loose_qty',50)->nullable();
            $table->string('batch_sys_qty',50)->nullable();
            $table->string('batch_loose_qty',50)->nullable();
            $table->string('next_batch_sys_qty',50)->nullable();
            $table->string('next_batch_loose_qty',50)->nullable();
            $table->string('item_ptr',50)->nullable();
            $table->string('discount_percent',50)->nullable();
            $table->string('discount_amount',50)->nullable();
            $table->string('item_sgst',20)->nullable();
            $table->string('item_cgst',20)->nullable();
            $table->string('item_igst',20)->nullable();
            $table->string('item_base',20)->nullable();
            $table->string('item_tax_amt',20)->nullable();
            $table->string('item_amount',20)->nullable();
            $table->string('center_code',100)->nullable();
            $table->string('created_by_id',100)->nullable();
            $table->string('created_by_name',100)->nullable();
            $table->string('status',10)->default(1)->comment('1 purchase, 0 return, 2 delete');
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
        Schema::dropIfExists('ph_grn_purchase_carts');
    }
}
