<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePhRequestedSalesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ph_requested_sales', function (Blueprint $table) {
            $table->id();
            $table->string('receipt_no',30)->nullable();
            $table->string('qr_code',30)->nullable();
            $table->string('bill_date',30)->nullable();
            $table->string('member_type',100)->nullable();
            $table->string('opid_ipid',100)->nullable();
            $table->string('member_code',20)->nullable();
            $table->string('patient_name',100)->nullable();
            $table->Text('address')->nullable();
            $table->string('mobile_no',100)->nullable();
            $table->string('doctor_code',20)->nullable();
            $table->string('company_id',20)->nullable();
            $table->string('store_id',20)->nullable();
            $table->string('referral_type_id',20)->nullable();
            $table->string('online_type',100)->nullable();
            $table->string('reference_no',100)->nullable();
            $table->string('reference_payment_date',100)->nullable();
            $table->string('id_proof',100)->nullable();
            $table->string('discount_type',100)->nullable();
            $table->string('discount_type_amt',100)->nullable();
            $table->string('discount_amt',100)->nullable();
            $table->string('base_price',20)->nullable();
            $table->string('tax_amount',20)->nullable();
            $table->string('payable_amount',20)->nullable();
            $table->string('collect_amt',20)->nullable();
            $table->string('paid_amt',20)->nullable();
            $table->string('round_of',20)->nullable();
            $table->string('created_by_id',20)->nullable();
            $table->string('created_by_name',100)->nullable();
            $table->string('payment_mode',20)->nullable();
            $table->string('bank_id',20)->nullable();
            $table->string('cheque_date',20)->nullable();
            $table->string('check_number',20)->nullable();
            $table->string('online_payment_type_id',20)->nullable();
            $table->string('online_card_number',20)->nullable();
            $table->string('online_bank_id',20)->nullable();
            $table->string('online_reference_no',20)->nullable();
            $table->Text('remarks')->nullable();
            $table->string('approval_status',10)->default(1)->comment('0 direct, 1 confirm , 2 pending, 3 approved, 4 reject');
            $table->string('status',10)->default(1)->comment('0 pending, 1 confirm , 2 delete');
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
        Schema::dropIfExists('ph_requested_sales');
    }
}
