<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateIncentiveDoctorIncentiveCartsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('incentive_doctor_incentive_carts', function (Blueprint $table) {
            $table->id();
            $table->uuid('uid')->nullable()->unique();
            $table->string('receipt_no',20)->nullable();
            $table->string('order_id',20)->nullable()->unique();
            $table->string('uhid',20)->nullable();
            $table->string('ipid_opid',20)->nullable();
            $table->string('patient_name',20)->nullable();
            $table->string('doctor_id',20)->nullable();
            $table->string('doctor_name',20)->nullable();
            $table->string('department_id',20)->nullable();
            $table->string('department_name',20)->nullable();
            $table->string('company_id',20)->nullable();
            $table->string('company_name',20)->nullable();
            $table->float('ipd_hospital_amt',10,2)->nullable();
            $table->float('ipd_pharmacy_amt',10,2)->nullable();
            $table->float('ipd_implant_amt',10,2)->nullable();
            $table->string('incentive_hospital_status',10)->nullable();
            $table->string('incentive_pharmacy_status',10)->nullable();
            $table->string('incentive_implant_status',10)->nullable();
            $table->float('total_commission_amount',10,2)->nullable();
            $table->string('created_by_id',20)->nullable();
            $table->string('created_by_name',50)->nullable();
            $table->string('center_code',20)->nullable();
            $table->string('time_stamps',20)->default(time());
            $table->string('status',10)->default(1)->comment('0 in-active, 1 active, 2 deleted');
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
        Schema::dropIfExists('incentive_doctor_incentive_carts');
    }
}
