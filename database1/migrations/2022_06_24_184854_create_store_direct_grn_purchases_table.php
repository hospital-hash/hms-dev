<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStoreDirectGrnPurchasesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('store_direct_grn_purchases', function (Blueprint $table) {
            $table->id();
            $table->string('grn_number',100)->nullable();
            $table->string('qr_code',100)->nullable();
            $table->string('invoice_date',100)->nullable();
            $table->string('invoice_no',100)->nullable();
            $table->string('gate_no',100)->nullable();
            $table->string('vendor_id',100)->nullable();
            $table->string('vendor_name',100)->nullable();
            $table->string('challan_no',100)->nullable();
            $table->string('challan_date',100)->nullable();
            $table->string('receiver_id',100)->nullable();
            $table->string('receiver_name',100)->nullable();
            $table->float('gross_amount', 9, 2)->nullable();
            $table->float('item_wise_discount', 9, 2)->nullable();
            $table->float('tex_amount', 9, 2)->nullable();
            $table->float('total_amount', 9, 2)->nullable();
            $table->float('on_bill_discount_in_percent', 9, 2)->nullable();
            $table->float('on_bill_discount_in_rupees', 9, 2)->nullable();
            $table->float('extra_flight', 9, 2)->nullable();
            $table->float('extra_transport', 9, 2)->nullable();
            $table->float('extra_fuel', 9, 2)->nullable();
            $table->float('extra_other', 9, 2)->nullable();
            $table->float('total_extra_amount', 9, 2)->nullable();
            $table->float('round_of', 9, 2)->nullable();
            $table->string('credit_note',100)->nullable();
            $table->float('payable_amount', 9, 2)->nullable();
            $table->string('payment_type',100)->nullable();
            $table->float('due_amount', 9, 2)->nullable();
            $table->string('created_by_id',100)->nullable();
            $table->string('created_by_name',100)->nullable();
            $table->string('center_code',100)->nullable();
            $table->string('status',10)->default(1)->comment('0 pending, 1 final submit');
            $table->string('time_stamps',20)->default(time());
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
        Schema::dropIfExists('store_direct_grn_purchases');
    }
}
