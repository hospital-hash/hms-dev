<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePatients extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            $table->string('patient_role',20)->nullable();
            $table->string('patient_code',20)->nullable();
            $table->string('patient_type',20)->nullable();
            $table->string('appt_no',20)->nullable();
            $table->string('refal_id',20)->nullable();
            $table->string('parent_id',20)->nullable();
            $table->string('title',30)->nullable();
            $table->string('first_name',30)->nullable();
            $table->string('middle_name',30)->nullable();
            $table->string('last_name',30)->nullable();
            $table->string('dob',30)->nullable();
            $table->string('days',30)->nullable();
            $table->string('no_of_month_or_year',30)->nullable();
            $table->string('month_year',30)->nullable();
            $table->string('age',30)->nullable();
            $table->string('mobile',30)->nullable();
            $table->string('other_mobile',30)->nullable();
            $table->string('email',50)->nullable();
            $table->string('other_email',50)->nullable();
            $table->string('gender_id',30)->nullable();
            $table->string('marital_id',30)->nullable();
            $table->string('guardian_of',30)->nullable();
            $table->string('guardian_name',30)->nullable();
            $table->string('blood_group_id',30)->nullable();
            $table->string('religion_id',30)->nullable();
            $table->string('occupation',50)->nullable();
            $table->Text('local_address')->nullable();
            $table->string('country_id',50)->nullable();
            $table->string('state_id',50)->nullable();
            $table->string('city_id',50)->nullable();
            $table->string('area',50)->nullable();
            $table->string('pin_code',50)->nullable();
            $table->string('pan_no',50)->nullable();
            $table->string('id_type',50)->nullable();
            $table->string('id_number',50)->nullable();
            $table->string('scheme_id',30)->nullable();
            $table->string('profile_photo',100)->nullable();
            $table->string('member_signature',50)->nullable();
            $table->string('created_by_id',50)->nullable();
            $table->string('created_by_name',50)->nullable();
            $table->Text('remarks')->nullable();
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
        Schema::dropIfExists('patients');
    }
}
