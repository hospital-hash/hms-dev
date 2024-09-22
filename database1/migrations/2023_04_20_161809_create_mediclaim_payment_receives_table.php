<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMediclaimPaymentReceivesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mediclaim_payment_receives', function (Blueprint $table) {
            $table->id();
            $table->string('submit_no',20)->nullable()->unique();
            $table->string('ipid',20)->nullable()->unique();
            $table->string('uhid',20)->nullable();
            $table->string('tracker_id',20)->nullable()->unique();
            $table->integer('file_subbmittion_id')->nullable();
            $table->integer('company_id')->nullable();
            $table->string('payment_date',20)->nullable();
            $table->string('current_ipd_bill_amount',20)->nullable();
            $table->string('current_ipd_bill_discount_amount',20)->nullable();
            $table->string('claim_amount',20)->nullable();
            $table->string('patient_paid_amount',20)->nullable();
            $table->string('payment_amount',20)->nullable();
            $table->string('tds_percent',20)->nullable();
            $table->string('tds_amount',20)->nullable();
            $table->string('deducation_amount',20)->nullable();
            $table->string('payment_mode',20)->nullable();
            $table->string('upi_number',20)->nullable();
            $table->string('bank_id',20)->nullable();
            $table->string('cheque_date',20)->nullable();
            $table->string('check_number',20)->nullable();
            $table->string('online_payment_type_id',20)->nullable();
            $table->string('online_card_number',20)->nullable();
            $table->string('online_bank_id',20)->nullable();
            $table->string('online_reference_no',20)->nullable();
            $table->integer('status')->nullable();
            $table->string('center_code',20)->nullable();
            $table->string('created_by_id',10)->nullable();
            $table->string('created_by_name',30)->nullable();
            $table->string('time_stamp',20)->nullable();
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
        Schema::dropIfExists('mediclaim_payment_receives');
    }
}
