<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStoreReleasePoCartsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('store_release_po_carts', function (Blueprint $table) {
            $table->id();
            $table->string('receipt_no',100)->nullable();
            $table->string('control_no',30)->nullable();
            $table->string('po_no',100)->nullable();
            $table->string('vendor_id',100)->nullable();
            $table->string('vendor_name',200)->nullable();
            $table->string('create_po_order_id',100)->nullable();
            $table->string('order_id',100)->nullable();
            $table->string('item_id',100)->nullable();
            $table->string('item_name',100)->nullable();
            $table->string('unit_id',100)->nullable();
            $table->string('unit_name',100)->nullable();
            $table->string('company_id',100)->nullable();
            $table->string('company_name',100)->nullable();
            $table->string('model_no',100)->nullable();
            $table->text('descripion')->nullable();
            $table->string('require_qty',100)->nullable();
            $table->string('ptr_price',100)->nullable();
            $table->string('mrp_price',100)->nullable();
            $table->string('tax_on_ptr',100)->nullable();
            $table->string('tax_on_mrp',100)->nullable();
            $table->string('ptr_discount_type',100)->nullable();
            $table->string('ptr_discount_type_amt',100)->nullable();
            $table->string('tax_on_discount',100)->nullable();
            $table->string('gst_tax_percent',100)->nullable();
            $table->string('discount_amt',100)->nullable();
            $table->string('ptr_total_amt',100)->nullable();
            $table->string('ptr_tax_amt',100)->nullable();
            $table->string('ptr_net_amt',100)->nullable();
            $table->string('mrp_total_amt',100)->nullable();
            $table->string('mrp_tax_amt',100)->nullable();
            $table->string('mrp_net_amt',100)->nullable();
            $table->string('payment_mode',20)->nullable();
            $table->string('bank_id',20)->nullable();
            $table->string('cheque_date',20)->nullable();
            $table->string('check_number',20)->nullable();
            $table->string('online_payment_type_id',20)->nullable();
            $table->string('online_card_number',20)->nullable();
            $table->string('online_bank_id',20)->nullable();
            $table->string('online_reference_no',20)->nullable();
            $table->string('created_by_id',100)->nullable();
            $table->string('created_by_name',100)->nullable();
            $table->string('center_code',100)->nullable();
            $table->string('status',10)->default(0)->comment('0 release po , 1 grn');
            $table->string('time_stamps',100)->nullable();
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
        Schema::dropIfExists('store_release_po_carts');
    }
}
