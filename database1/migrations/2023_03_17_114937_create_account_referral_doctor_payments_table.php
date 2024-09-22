<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAccountReferralDoctorPaymentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('account_referral_doctor_payments', function (Blueprint $table) {
            $table->id();
            $table->string('bill_no',20)->nullable()->unique();
            $table->string('receipt_no',20)->nullable()->unique();
            $table->Text('remarks')->nullable();
            $table->string('center_code',20)->nullable();
            $table->string('created_by_id',10)->nullable();
            $table->string('created_by_name',30)->nullable();
            $table->string('status',10)->default(1)->comment('1 active, 0 deactive, 2 delete');
            $table->string('time_stamp',20)->nullable();
            $table->timestamps();
            $table->string('pro_member_id',20)->nullable();
            $table->string('referral_master_id',20)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('account_referral_doctor_payments');
    }
}
