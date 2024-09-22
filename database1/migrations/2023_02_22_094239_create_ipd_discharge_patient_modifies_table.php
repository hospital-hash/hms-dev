<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateIpdDischargePatientModifiesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ipd_discharge_patient_modifies', function (Blueprint $table) {
            $table->id();
            $table->string('ipid',20)->nullable();
            $table->string('uhid',20)->nullable();
            $table->string('modify_status',20)->nullable();
            $table->string('old_discharge_status',20)->nullable();
            $table->string('old_discharge_date',20)->nullable();
            $table->string('new_discharge_status',20)->nullable();
            $table->string('new_discharge_date',20)->nullable();
            $table->string('center_code',100)->nullable();
            $table->string('created_by_id',100)->nullable();
            $table->string('created_by_name',100)->nullable();
            $table->string('status',10)->default(1)->comment('0 in-active, 1 active, 2 delete');
            $table->string('time_stamp',20)->nullable(time());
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
        Schema::dropIfExists('ipd_discharge_patient_modifies');
    }
}
