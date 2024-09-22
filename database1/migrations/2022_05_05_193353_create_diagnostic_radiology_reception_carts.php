<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDiagnosticRadiologyReceptionCarts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('diagnostic_radiology_reception_carts', function (Blueprint $table) {
            $table->id();
            $table->string('receipt_no',50)->nullable();
            $table->string('reception_id',100)->nullable();
            $table->string('request_id',50)->nullable();
            $table->string('service_order_id',50)->nullable();
            $table->string('service_type',50)->nullable();
            $table->string('collection_sample_id',100)->nullable();
            $table->string('uhid',50)->nullable();
            $table->string('ipid_opid',50)->nullable();
            $table->string('service_head_id',50)->nullable();
            $table->string('service_id',50)->nullable();
            $table->string('service_name',200)->nullable();
            $table->string('sample_source',100)->nullable();
            $table->string('doctor_code',100)->nullable();
            $table->string('doctor_name',100)->nullable();
            $table->string('user_id',100)->nullable();
            $table->string('user_name',100)->nullable();
            $table->string('center_code',100)->nullable();
            $table->string('status',10)->default(1)->comment('1 radiology receiption, 2 reporting, 3 report authorized, 4 endoscopy');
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
        Schema::dropIfExists('diagnostic_radiology_reception_carts');
    }
}
