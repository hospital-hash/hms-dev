<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLabSampleVerifies extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('lab_sample_verifies', function (Blueprint $table) {
            $table->id();
            $table->string('receipt_no',50)->nullable();
            $table->string('collection_sample_id',100)->nullable();
            $table->string('request_id',50)->nullable();
            $table->string('samlle_verify_id',50)->nullable();
            $table->string('service_type',50)->nullable();
            $table->string('uhid',50)->nullable();
            $table->string('ipid_opid',50)->nullable();
            $table->string('order_date',50)->nullable();
            $table->string('patient_name',200)->nullable();
            $table->string('doctor_code',50)->nullable();
            $table->string('doctor_name',200)->nullable();
            $table->string('department_id',50)->nullable();
            $table->string('department_name',50)->nullable();
            $table->string('unit_id',20)->nullable();
            $table->string('unit_name',20)->nullable();
            $table->string('company_id',20)->nullable();
            $table->string('company_name',100)->nullable();
            $table->string('word_id',100)->nullable();
            $table->string('word_name',100)->nullable();
            $table->string('bed_id',100)->nullable();
            $table->string('bed_name',100)->nullable();
            $table->string('user_id',100)->nullable();
            $table->string('user_name',100)->nullable();
            $table->string('center_code',100)->nullable();
            $table->string('status',10)->default(1)->comment('0 sample not verified, 1 sample verified, 2 sample go for reporting');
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
        Schema::dropIfExists('lab_sample_verifies');
    }
}
