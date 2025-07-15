<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOtRequestOtSurgeryTypes extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ot_request_ot_surgery_types', function (Blueprint $table) {
            $table->id();
            $table->string('ot_request_booking_id',100)->nullable();
            $table->string('service_head_id',100)->nullable();
            $table->string('service_head_name',100)->nullable();
            $table->string('service_master_id',100)->nullable();
            $table->string('service_master_name',100)->nullable();
            $table->string('surgen_doctor_code',100)->nullable();
            $table->string('surgen_doctor_name',100)->nullable();
            $table->string('created_by_id',100)->nullable();
            $table->string('created_by_name',100)->nullable();
            $table->string('center_code',100)->nullable();
            $table->string('status',10)->default(2)->comment('2 in-active, 1 active');
            $table->string('timestamps',100)->nullable(time());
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
        Schema::dropIfExists('ot_request_ot_surgery_types');
    }
}
