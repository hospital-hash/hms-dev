<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStoreDirectGrnPurchaseCartsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('store_direct_grn_purchase_carts', function (Blueprint $table) {
            $table->id();
            $table->string('grn_number',100)->nullable();
            $table->string('invoice_no',100)->nullable();
            $table->string('vendor_id',100)->nullable();
            $table->string('vendor_name',100)->nullable();
            $table->string('receiver_id',100)->nullable();
            $table->string('receiver_name',100)->nullable();
            $table->string('order_id',100)->nullable();
            $table->string('item_id',100)->nullable();
            $table->string('item_code',100)->nullable();
            $table->string('item_name',100)->nullable();
            $table->string('item_unit_id',100)->nullable();
            $table->string('item_unit_name',100)->nullable();
            $table->string('batch_no',100)->nullable();
            $table->string('model_no',100)->nullable();
            $table->string('exp_date',100)->nullable();
            $table->string('company_id',100)->nullable();
            $table->string('company_name',100)->nullable();
            $table->string('rquired_qty',100)->nullable();
            $table->string('free_qty',100)->nullable();
            $table->string('ptr_amt',100)->nullable();
            $table->string('mrp_amt',100)->nullable();
            $table->string('tax_on',100)->nullable();
            $table->string('discount_type',100)->nullable();
            $table->string('discount_type_amt',100)->nullable();
            $table->string('discount_amt',100)->nullable();
            $table->string('tax_on_disount',100)->nullable();
            $table->string('tax_id',100)->nullable();
            $table->string('tax_amt',100)->nullable();
            $table->string('total_tax_amount',100)->nullable();
            $table->string('net_amount',100)->nullable();
            $table->string('center_code',20)->nullable();
            $table->string('created_by_id',20)->nullable();
            $table->string('created_by_name',20)->nullable();
            $table->string('status',10)->default(1)->comment('1 active, 0 inactive, 2 delete');
            $table->string('timestamp',20)->nullable(time());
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
        Schema::dropIfExists('store_direct_grn_purchase_carts');
    }
}
