<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOtChargePosts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ot_charge_posts', function (Blueprint $table) {
            $table->id();
            $table->string('ot_post_id',100)->nullable();
            $table->string('schedule_no',100)->nullable();
            $table->string('patient_type',100)->nullable();
            $table->string('schedule_date',100)->nullable();
            $table->string('uhid',100)->nullable();
            $table->string('ipid_opid',100)->nullable();
            $table->string('doa',100)->nullable();
            $table->string('patient_name',100)->nullable();
            $table->string('age_gender',100)->nullable();
            $table->string('company_id',100)->nullable();
            $table->string('company_name',100)->nullable();
            $table->string('doctor_code',100)->nullable();
            $table->string('doctor_name',100)->nullable();
            $table->string('department_id',100)->nullable();
            $table->string('department_name',100)->nullable();
            $table->string('ward_id',100)->nullable();
            $table->string('ward_name',100)->nullable();
            $table->string('bed_id',100)->nullable();
            $table->string('bed_name',100)->nullable();
            $table->string('address',100)->nullable();
            $table->string('balance',100)->nullable();
            $table->string('date_of_operation',100)->nullable();
            $table->string('ot_type',100)->nullable();
            $table->string('ot_type_name',100)->nullable();
            $table->string('type_of_surgery',100)->nullable();
            $table->string('service_head_id',100)->nullable();
            $table->string('service_head_name',100)->nullable();
            $table->string('service_master_code',100)->nullable();
            $table->string('service_master_name',100)->nullable();
            $table->string('surgery',100)->nullable();
            $table->text('anesthesia')->nullable();
            $table->text('anesthetist_doctor_code')->nullable();
            $table->text('equipment_id')->nullable();
            $table->string('start_time',100)->nullable();
            $table->string('end_time',100)->nullable();
            $table->text('assistant_surgon')->nullable();
            $table->text('scrub_nurse')->nullable();
            $table->text('circulatory_nurse')->nullable();
            $table->text('ot_technician',100)->nullable();
            $table->string('ot_charge_master_id',100)->nullable();
            $table->string('total_ot_charge_amt',100)->nullable();
            $table->string('booking_type',100)->nullable();
            $table->string('created_by_id',100)->nullable();
            $table->string('created_by_name',100)->nullable();
            $table->string('center_code',100)->nullable();
            $table->string('status',10)->default(1)->comment('0 in-active, 1 active');
            $table->string('time_stamp',100)->default(time());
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
        Schema::dropIfExists('ot_charge_posts');
    }
}
