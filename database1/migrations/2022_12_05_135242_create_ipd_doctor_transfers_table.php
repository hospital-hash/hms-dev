<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateIpdDoctorTransfersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ipd_doctor_transfers', function (Blueprint $table) {
            $table->id();
            $table->string('order_no',50)->nullable();
            $table->string('uhid',50)->nullable();
            $table->string('ipid',50)->nullable();
            $table->string('patient_name',200)->nullable();
            $table->string('old_department_id',50)->nullable();
            $table->string('old_department_name',100)->nullable();
            $table->string('old_doctor_code',50)->nullable();
            $table->string('old_doctor_name',100)->nullable();
            $table->string('new_department_id',50)->nullable();
            $table->string('new_department_name',100)->nullable();
            $table->string('new_doctor_code',50)->nullable();
            $table->string('new_doctor_name',100)->nullable();
            $table->string('remarks',50)->nullable();
            $table->string('center_code',20)->nullable();
            $table->string('created_by_id',20)->nullable();
            $table->string('created_by_name',20)->nullable();
            $table->string('status',10)->default(1)->comment(' 0 pending, 1 done.');
            $table->string('timestamp',20)->nullable(time());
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
        Schema::dropIfExists('ipd_doctor_transfers');
    }
}
