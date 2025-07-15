<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePhSalesCarts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ph_sales_carts', function (Blueprint $table) {
            $table->id();
            $table->string('receipt_no',30)->nullable();
            $table->string('order_id',30)->nullable();
            $table->string('item_name',100)->nullable();
            $table->string('item_id',20)->nullable();
            $table->string('item_type_id',100)->nullable();
            $table->string('item_type_name',100)->nullable();
            $table->string('hsn_code',100)->nullable();
            $table->string('department_id',100)->nullable();
            $table->string('ph_schdule_drug_id',100)->nullable();
            $table->string('ph_schdule_drug_name',100)->nullable();
            $table->string('ph_packaging_id',100)->nullable();
            $table->string('ph_packaging_name',100)->nullable();
            $table->string('patient_id',100)->nullable();
            $table->string('item_unit',20)->nullable();
            $table->string('item_category',20)->nullable();
            $table->string('batch_no',20)->nullable();
            $table->string('batch_id',20)->nullable();
            $table->string('exp_date',20)->nullable();
            $table->string('item_mrp',20)->nullable();
            $table->string('pack_quantity',20)->nullable();
            $table->string('loose_quantity',20)->nullable();
            $table->string('prev_batch_sys_qty',50)->nullable();
            $table->string('prev_batch_loose_qty',50)->nullable();
            $table->string('batch_sys_qty',50)->nullable();
            $table->string('batch_loose_qty',50)->nullable();
            $table->string('next_batch_sys_qty',50)->nullable();
            $table->string('next_batch_loose_qty',50)->nullable();
            $table->string('item_sgst',20)->nullable();
            $table->string('item_cgst',20)->nullable();
            $table->string('sale_tax_amt',20)->nullable();
            $table->enum('discount_type', ['percent', 'fixed'])->default('percent');
            $table->string('discount_type_amt',20)->default(0);
            $table->string('discount_amount',20)->nullable();
            $table->string('sale_item_amount',20)->nullable();
            $table->string('status',10)->default(1)->comment('1 sale, 0 return, 2 delete');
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
        Schema::dropIfExists('ph_sales_carts');
    }
}
