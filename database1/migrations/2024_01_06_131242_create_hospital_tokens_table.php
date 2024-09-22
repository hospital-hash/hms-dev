<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHospitalTokensTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hospital_tokens', function (Blueprint $table) {
            $table->id();
            $table->uuid('uid')->nullable()->unique();
            $table->string('token_no',20)->nullable();
            $table->string('token_for',20)->nullable();
            $table->string('token_for_receipt_no',20)->nullable()->unique();
            $table->string('uhid',20)->nullable();
            $table->string('ipid_opid',20)->nullable();
            $table->string('patient_type',20)->nullable();
            $table->integer('assign_no')->nullable();
            $table->integer('departemnt_id')->nullable();
            $table->integer('doctor_code')->nullable();
            $table->string('remarks',200)->nullable();
            $table->string('center_code',20)->nullable();
            $table->string('created_by_id',20)->nullable();
            $table->string('created_by_name',50)->nullable();
            $table->string('assign_by_id',20)->nullable();
            $table->string('assign_by_name',50)->nullable();
            $table->string('assign_time_stamps',20)->default(time());
            $table->string('completed_by_id',20)->nullable();
            $table->string('completed_by_name',50)->nullable();
            $table->string('completed_time_stamps',20)->default(time());
            $table->string('time_stamps',20)->default(time());
            $table->string('status',10)->default(0)->comment('0 token genrated, 1 assigned to doctor, 2 completed');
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
        Schema::dropIfExists('hospital_tokens');
    }
}
