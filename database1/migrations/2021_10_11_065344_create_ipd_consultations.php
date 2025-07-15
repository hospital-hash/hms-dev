<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateIpdConsultations extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ipd_consultations', function (Blueprint $table) {
            $table->id();
            $table->string('appointment_number',100)->nullable();
            $table->string('member_code',20)->nullable();
            $table->string('ip_id',20)->nullable();
            $table->string('qr_code',100)->nullable();
            $table->string('first_name',50)->nullable();
            $table->string('middle_name',50)->nullable();
            $table->string('last_name',50)->nullable();
            $table->string('patient_full_name',200)->nullable();
            $table->string('email',50)->nullable();
            $table->string('mobile',50)->nullable();
            $table->string('other_mobile',50)->nullable();
            $table->string('gender',50)->nullable();
            $table->string('age',50)->nullable();
            $table->string('attendant_name',50)->nullable();
            $table->string('attendant_with_patient',50)->nullable();
            $table->string('attendant_address',50)->nullable();
            $table->string('attendant_mobile',50)->nullable();
            $table->string('attendant_email',50)->nullable();
            $table->string('local_address',50)->nullable();
            $table->string('area',50)->nullable();
            $table->string('pin_code',50)->nullable();
            $table->string('company_id',20)->nullable();
            $table->string('company_name',20)->nullable();
            $table->string('ref_letter_no',50)->nullable();
            $table->string('id_card_no',50)->nullable();
            $table->string('department_id',20)->nullable();
            $table->string('department_name',200)->nullable();
            $table->string('doctor_id',20)->nullable();
            $table->string('doctor_unit_id',20)->nullable();
            $table->string('sub_ward_id',20)->nullable();
            $table->string('bed_id',20)->nullable();
            $table->string('bed_name',20)->nullable();
            $table->string('chargeable_tariff',20)->nullable();
            $table->string('treating_doctor_id',20)->nullable();
            $table->string('mlc',20)->nullable();
            $table->string('referred_type_id',20)->nullable();
            $table->string('referred_by_id',20)->nullable();
            $table->string('package_id',20)->nullable();
            $table->string('package_type_id',20)->nullable();
            $table->string('consultation_type',20)->nullable();
            $table->string('center_code',20)->nullable();
            $table->string('user_id',200)->nullable(); 
            $table->string('user_name',200)->nullable(); 
            $table->string('ipd_discount_percent',20)->nullable();
            $table->string('ipd_discount_amount',20)->nullable();
            $table->string('discount_status',20)->nullable('0 discount pending, 1 approved');
            $table->string('ipd_wallet_balance',200)->default(0);
            $table->Text('remark')->nullable();
            $table->string('provisional_diagnosis',20)->nullable();
            $table->string('status',10)->default(1)->comment('1 active, 0 deactive, 2 delete, 3 discharge');
            $table->string('timestamp',20)->nullable();
            $table->string('discharge_bill_no',20)->nullable();
            $table->string('discharge_type_id',200)->nullable();
            $table->Text('discharge_remarks')->nullable();
            $table->string('discharge_user_id',200)->nullable(); 
            $table->string('discharge_user_name',200)->nullable(); 
            $table->string('update_timestamp',200)->nullable();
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
        Schema::dropIfExists('ipd_consultations');
    }
}
