<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDiagnosticReportingCarts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('diagnostic_reporting_carts', function (Blueprint $table) {
            $table->id();
            $table->string('reporting_id',50)->nullable();
            $table->string('reception_order_id',100)->nullable();
            $table->string('service_order_id',100)->nullable();
            $table->string('request_id',50)->nullable();
            $table->string('order_id',50)->nullable();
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
            $table->string('service_head_id',50)->nullable();
            $table->string('service_id',50)->nullable();
            $table->string('service_name',200)->nullable();
            $table->string('sample_source',100)->nullable();
            $table->string('template_id',100)->nullable();
            $table->string('template_title',100)->nullable();
            $table->Text('template_details')->nullable();
            $table->string('created_by_id',100)->nullable();
            $table->string('created_by_name',100)->nullable();
            $table->string('center_code',100)->nullable();
            $table->string('status',10)->default(1)->comment('0 pending, 1 report Authorized');
            $table->string('timestamps',20)->nullable(time());
            $table->string('authorized_by_id',100)->nullable();
            $table->string('authorized_by_name',100)->nullable();
            $table->string('authorized_timestamps',20)->nullable();
            $table->string('authorized_doctor_code',20)->nullable();
            $table->string('authorized_doctor_name',20)->nullable();
            $table->string('authorized_status',10)->default(1)->comment('0 rejected, 1 approved');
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
        Schema::dropIfExists('diagnostic_reporting_carts');
    }
}
