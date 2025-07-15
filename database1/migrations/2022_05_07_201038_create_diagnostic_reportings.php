<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDiagnosticReportings extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('diagnostic_reportings', function (Blueprint $table) {
            $table->id();
            $table->string('reporting_id',50)->nullable();
            $table->string('reception_id',100)->nullable();
            $table->string('request_id',50)->nullable();
            $table->string('service_type',50)->nullable();
            $table->string('uhid',50)->nullable();
            $table->string('ipid_opid',50)->nullable();
            $table->string('patient_name',200)->nullable();
            $table->string('doctor_code',50)->nullable();
            $table->string('doctor_name',200)->nullable();
            $table->string('department_id',50)->nullable();
            $table->string('department_name',50)->nullable();
            $table->string('company_id',20)->nullable();
            $table->string('company_name',100)->nullable();
            $table->string('ward_id',100)->nullable();
            $table->string('ward_name',100)->nullable();
            $table->string('bed_id',100)->nullable();
            $table->string('bed_name',100)->nullable();
            $table->string('film_no',100)->nullable();
            $table->string('case_paper_no',100)->nullable();
            $table->string('created_by_id',100)->nullable();
            $table->string('created_by_name',100)->nullable();
            $table->string('center_code',100)->nullable();
            $table->string('status',10)->default(1)->comment('0 pending, 1 report Authorized');
            $table->string('timestamps',20)->nullable(time());
            $table->string('authorized_by_id',100)->nullable();
            $table->string('authorized_by_name',100)->nullable();
            $table->string('authorized_timestamps',20)->nullable();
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
        Schema::dropIfExists('diagnostic_reportings');
    }
}
