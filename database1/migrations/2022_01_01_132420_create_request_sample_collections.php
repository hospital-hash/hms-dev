<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRequestSampleCollections extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('request_sample_collections', function (Blueprint $table) {
            $table->id();
            $table->string('receipt_no',100)->nullable();
            $table->string('request_id',100)->nullable();
            $table->string('service_type',50)->nullable();
            $table->string('link_module_id',100)->nullable();
            $table->string('link_module_name',100)->nullable();
            $table->string('uhid',50)->nullable();
            $table->string('ipid_opid',50)->nullable()->comment('ipid, opid');
            $table->string('patient_name',50)->nullable();
            $table->string('center_code',20)->nullable();
            $table->string('user_id',20)->nullable(); 
            $table->string('user_name',100)->nullable();
            $table->string('status',10)->default(0)->comment('0 sample request, 1 sample collected, 2 sample verified, 3 cancelled');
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
        Schema::dropIfExists('request_sample_collections');
    }
}
