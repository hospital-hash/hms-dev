<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMembers extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('members', function (Blueprint $table) {
            $table->id();
            $table->string('member_role',20)->nullable();
            $table->string('member_code',20)->nullable();
            $table->string('member_type',20)->nullable();
            $table->string('appt_no',20)->nullable();
            $table->string('refal_id',20)->nullable();
            $table->string('parent_id',20)->nullable();
            $table->string('title',30)->nullable();
            $table->string('first_name',30)->nullable();
            $table->string('middle_name',30)->nullable();
            $table->string('last_name',30)->nullable();
            $table->string('dob',30)->nullable();
            $table->string('age',30)->nullable();
            $table->string('gender_id',30)->nullable();
            $table->string('marital_id',30)->nullable();
            $table->string('scheme_id',30)->nullable();
            $table->string('occupation',50)->nullable();
            $table->string('mobile',30)->nullable();
            $table->string('other_mobile',30)->nullable();
            $table->string('email',50)->nullable();
            $table->string('other_email',50)->nullable();
            $table->string('dr_specialty_id',50)->nullable();
            $table->string('department_id',50)->nullable();
            $table->string('designation_id',50)->nullable();
            $table->string('unit',50)->nullable();
            $table->string('website',100)->nullable();
            $table->string('device_id',50)->nullable();
            $table->Longtext('designation_detail')->nullable();
            $table->string('opd',50)->nullable();
            $table->string('admitted_doctor',50)->nullable();
            $table->string('operative',50)->nullable();
            $table->string('report_varify',50)->nullable();
            $table->string('profile_photo',100)->nullable();
            $table->string('member_signature',50)->nullable();
            $table->Text('remarks')->nullable();
            $table->string('status',10)->default(1)->comment('1 active, 0 deactive, 2 delete');
            $table->string('center_code',100)->nullable();
            $table->string('user_id',100)->nullable();
            $table->string('user_name',100)->nullable();
            $table->string('member_wallet',200)->default(0);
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
        Schema::dropIfExists('members');
    }
}
