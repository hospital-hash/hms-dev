<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateIncentiveDoctorIncentivesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('incentive_doctor_incentives', function (Blueprint $table) {
            $table->id();
            $table->uuid('uid')->nullable()->unique();
            $table->string('receipt_no',20)->nullable()->unique();
            $table->string('doctor_id',20)->nullable();
            $table->string('doctor_name',20)->nullable();
            $table->string('department_id',20)->nullable();
            $table->string('department_name',20)->nullable();
            $table->float('ipd_hospital_amt',10,2)->nullable();
            $table->float('ipd_pharmacy_amt',10,2)->nullable();
            $table->float('ipd_implant_amt',10,2)->nullable();
            $table->float('total_commission_amount',10,2)->nullable();
            $table->string('created_by_id',20)->nullable();
            $table->string('created_by_name',50)->nullable();
            $table->string('center_code',20)->nullable();
            $table->string('account_bill_no',20)->nullable()->unique();
            $table->string('account_receipt_no',20)->nullable()->unique();
            $table->text('account_remarks')->nullable();
            $table->string('payment_mode',20)->nullable();
            $table->string('bank_id',20)->nullable();
            $table->string('cheque_date',20)->nullable();
            $table->string('check_number',20)->nullable();
            $table->string('online_payment_type_id',20)->nullable();
            $table->string('online_card_number',30)->nullable();
            $table->string('online_bank_id',20)->nullable();
            $table->string('online_reference_no',30)->nullable();
            $table->string('upi_number',50)->nullable();
            $table->string('account_user_id',20)->nullable();
            $table->string('account_user_name',20)->nullable();
            $table->string('time_stamps',20)->default(time());
            $table->string('status',10)->default(1)->comment('0 in-active, 1 active, 2 deleted, 3 payment in account');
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
        Schema::dropIfExists('incentive_doctor_incentives');
    }
}
