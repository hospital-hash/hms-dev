<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOpdConsultations extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('opd_consultations', function (Blueprint $table) {
            $table->id();
            $table->string('bill_no',100)->nullable();
            $table->string('receipt_no',100)->nullable();
            $table->string('appointment_number',100)->nullable();
            $table->string('member_code',20)->nullable();
            $table->string('first_name',50)->nullable();
            $table->string('middle_name',50)->nullable();
            $table->string('last_name',50)->nullable();
            $table->string('email',50)->nullable();
            $table->string('mobile',50)->nullable();
            $table->string('gender',50)->nullable();
            $table->string('age',50)->nullable();
            $table->string('local_address',50)->nullable();
            $table->string('area',50)->nullable();
            $table->string('pin_code',50)->nullable();
            $table->string('op_id',20)->nullable();
            $table->string('qr_code',20)->nullable();
            $table->string('company_id',20)->nullable();
            $table->string('ref_letter_no',50)->nullable();
            $table->string('id_card_no',50)->nullable();
            $table->string('department_id',20)->nullable();
            $table->string('doctor_id',20)->nullable();
            $table->string('outside_doctor',100)->nullable();
            $table->string('doctor_unit_id',20)->nullable();
            $table->string('consultation_id',20)->nullable();
            $table->string('consultation_fee',20)->nullable();
            $table->string('payable_amt',20)->nullable();
            $table->string('fee_discount',20)->nullable();
            $table->string('paid_amount',20)->nullable();
            $table->string('pending_amount',20)->nullable();
            $table->string('discount_amount',20)->nullable();
            $table->string('referred_type_id',20)->nullable();
            $table->string('referred_by_id',20)->nullable();
            $table->Text('remark')->nullable();
            $table->string('chief_complain_id',20)->nullable();
            $table->string('mlc',20)->nullable();
            $table->string('religion',20)->nullable();
            $table->string('payment_mode',20)->nullable();
            $table->string('bank_id',20)->nullable();
            $table->string('cheque_date',20)->nullable();
            $table->string('check_number',20)->nullable();
            $table->string('online_payment_type_id',20)->nullable();
            $table->string('online_card_number',20)->nullable();
            $table->string('online_bank_id',20)->nullable();
            $table->string('online_reference_no',20)->nullable();
            $table->string('consultation_type',20)->nullable();
            $table->string('center_code',20)->nullable();
            $table->string('created_by_id',20)->nullable();
            $table->string('created_by_name',20)->nullable();
            $table->string('opd_wallet_balance',20)->default(0);
            $table->string('status',10)->default(1)->comment('1 active, 0 deactive, 2 delete');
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
        Schema::dropIfExists('opd_consultations');
    }
}
