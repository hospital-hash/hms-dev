<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLabSampleRequests extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('lab_sample_requests', function (Blueprint $table) {
            $table->id();
            $table->string('receipt_no',50)->nullable();
            $table->string('request_id',50)->nullable();
            $table->string('uhid',50)->nullable();
            $table->string('ipid_opid',50)->nullable()->comment('ipid, opid');
            $table->string('patient_name',50)->nullable();
            $table->string('center_code',20)->nullable();
            $table->string('user_id',20)->nullable(); 
            $table->string('user_name',100)->nullable();
            $table->string('status',10)->default(1)->comment('1 active, 0 deactive, 2 delete');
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
        Schema::dropIfExists('lab_sample_requests');
    }
}
