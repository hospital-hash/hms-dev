<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHospitalServiceTransactionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hospital_service_transactions', function (Blueprint $table) {
            $table->id();
            $table->string('transaction_id',30)->nullable();
            $table->string('patient_type',100)->nullable()->comment('internal, external');
            $table->string('patient_mode',100)->nullable()->comment('opd, ipd, wpd');
            $table->string('transaction_for',100)->nullable()->comment('patient registration, opd consultation, opd service, opd_payment, opd_refund, opd service cancellation, ipd admission, ipd payment, ipd service, ipd issue to patient medicines');
            $table->string('transaction_for_type',20)->nullable();
            $table->string('transaction_for_id',20)->nullable();
            $table->string('transaction_for_no',20)->nullable();
            $table->string('uhid_wpid',20)->nullable();
            $table->string('ipid_opid',20)->nullable();
            $table->string('title_id',20)->nullable();
            $table->string('title_name',20)->nullable();
            $table->string('first_name',20)->nullable();
            $table->string('middle_name',20)->nullable();
            $table->string('last_name',20)->nullable();
            $table->string('dob',20)->nullable();
            $table->string('days',20)->nullable();
            $table->string('month',20)->nullable();
            $table->string('year',20)->nullable();
            $table->string('age',20)->nullable();
            $table->string('gender_id',20)->nullable();
            $table->string('gender_name',20)->nullable();
            $table->string('marital_id',20)->nullable();
            $table->string('marital_name',20)->nullable();
            $table->string('guardian_for_id',20)->nullable();
            $table->string('guardian_for_name',20)->nullable();
            $table->string('guardian_name',20)->nullable();
            $table->string('blood_group_id',20)->nullable();
            $table->string('blood_group_name',20)->nullable();
            $table->string('occupation',20)->nullable();
            $table->string('religion_id',20)->nullable();
            $table->string('religion_name',20)->nullable();
            $table->string('mobile_no',20)->nullable();
            $table->string('address',20)->nullable();
            $table->string('country_id',20)->nullable();
            $table->string('country_name',20)->nullable();
            $table->string('state_id',20)->nullable();
            $table->string('state_name',20)->nullable();
            $table->string('city_id',20)->nullable();
            $table->string('city_name',20)->nullable();
            $table->string('area_id',20)->nullable();
            $table->string('area_name',20)->nullable();
            $table->string('pin_code',20)->nullable();
            $table->string('company_id',20)->nullable();
            $table->string('company_name',20)->nullable();
            $table->string('email_id',100)->nullable();
            $table->string('remkars',20)->nullable();
            $table->string('created_by_id',20)->nullable();
            $table->string('center_code',20)->nullable();
            $table->string('created_by_name',100)->nullable();
            $table->string('status',10)->default(1)->comment('0 deactive, 1 active, 2 delete');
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
        Schema::dropIfExists('hospital_service_transactions');
    }
}
