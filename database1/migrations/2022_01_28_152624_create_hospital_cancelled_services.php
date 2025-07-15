<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHospitalCancelledServices extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hospital_cancelled_services', function (Blueprint $table) {
            $table->id();
            $table->string('receipt_no',200)->nullable();
            $table->string('service_receipt_no',100)->nullable();
            $table->string('uhid',100)->nullable();
            $table->string('opid_ipid',200)->nullable();
            $table->string('department_id',100)->nullable();
            $table->string('company_id',100)->nullable();
            $table->string('service_type',100)->nullable();
            $table->Text('remarks')->nullable();
            $table->string('center_code',20)->nullable();
            $table->string('user_name',20)->nullable();
            $table->string('user_id',20)->nullable();
            $table->string('status',10)->default(0)->comment('1 active, 0 deactive, 2 delete');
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
        Schema::dropIfExists('hospital_cancelled_services');
    }
}
