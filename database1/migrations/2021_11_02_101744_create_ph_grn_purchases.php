<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePhGrnPurchases extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ph_grn_purchases', function (Blueprint $table) {
            $table->id();
            $table->string('receipt_no',50)->nullable();
            $table->string('qr_code',50)->nullable();
            $table->string('voucher_type',50)->nullable();
            $table->string('grn_no',50)->nullable();
            $table->string('add_date',20)->nullable();
            $table->string('vendor_id',50)->nullable();
            $table->string('invoice_number',50)->nullable();
            $table->string('invoice_date',50)->nullable();
            $table->string('due_date',50)->nullable();
            $table->string('implant_for_ipid',50)->nullable();
            $table->string('ph_generic_id',50)->nullable();
            $table->string('receiver_id',50)->nullable();
            $table->string('receiver_name',100)->nullable();
            $table->string('base_price',50)->nullable();
            $table->string('tax_amount',50)->nullable();
            $table->string('payable_amount',50)->nullable();
            $table->string('remarks',50)->nullable();
            $table->string('paid_amount',50)->nullable();
            $table->string('other_amount',50)->nullable();
            $table->string('round_of',50)->nullable();
            $table->string('total_amount',50)->nullable();
            $table->string('payment_mode',20)->nullable();
            $table->string('bank_id',20)->nullable();
            $table->string('cheque_date',20)->nullable();
            $table->string('check_number',20)->nullable();
            $table->string('online_payment_type_id',20)->nullable();
            $table->string('online_card_number',20)->nullable();
            $table->string('online_bank_id',20)->nullable();
            $table->string('online_reference_no',20)->nullable();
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
        Schema::dropIfExists('ph_grn_purchases');
    }
}
