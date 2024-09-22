<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMemberDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('member_details', function (Blueprint $table) {
            $table->id();
            $table->integer('member_id')->nullable();
            $table->string('guardian_of',30)->nullable();
            $table->string('guardian_name',30)->nullable();
            $table->string('joining_date',30)->nullable();
            $table->string('blood_group_id',30)->nullable();
            $table->string('height',30)->nullable();
            $table->string('number_of_son',50)->nullable();
            $table->string('number_of_daughter',30)->nullable();
            $table->string('birth_mark',100)->nullable();
            $table->string('occupation',50)->nullable();
            $table->string('religion_id',30)->nullable();
            $table->Text('local_address')->nullable();
            $table->string('country_id',50)->nullable();
            $table->string('state_id',50)->nullable();
            $table->string('city_id',50)->nullable();
            $table->string('area',50)->nullable();
            $table->string('pin_code',50)->nullable();
            $table->string('reg_no',50)->nullable();
            $table->string('dr_license_no',50)->nullable();
            $table->string('experience_year',50)->nullable();
            $table->string('experience_month',50)->nullable();
            $table->string('last_employer',50)->nullable();
            $table->string('last_designation',50)->nullable();
            $table->string('last_salary',50)->nullable();
            $table->string('basic_salary',50)->nullable();
            $table->string('pf_no',50)->nullable();
            $table->string('last_qualification',50)->nullable();
            $table->string('pan_no',50)->nullable();
            $table->string('id_type',50)->nullable();
            $table->string('id_number',50)->nullable();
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
        Schema::dropIfExists('member_details');
    }
}
