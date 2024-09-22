<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateIpdPackagesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ipd_packages', function (Blueprint $table) {
            $table->id();
            $table->string('receipt_no',100)->nullable();
            $table->string('order_id',100)->nullable();
            $table->string('request_id',100)->nullable();
            $table->string('uhid',100)->nullable();
            $table->string('ipid',100)->nullable();
            $table->string('comapny_id',100)->nullable();
            $table->string('comapny_name',100)->nullable();
            $table->string('department_id',100)->nullable();
            $table->string('department_name',100)->nullable();
            $table->string('ward_id',100)->nullable();
            $table->string('ward_name',100)->nullable();
            $table->string('applicable_date',100)->nullable();
            $table->string('end_date',100)->nullable();
            $table->string('package_id',100)->nullable();
            $table->string('package_name',100)->nullable();
            $table->string('hospital_charge',100)->nullable();
            $table->string('pharmacy_charge',100)->nullable();
            $table->string('implants_charge',100)->nullable();
            $table->string('package_charge',100)->nullable();
            $table->string('discount_p',100)->nullable();
            $table->string('discount_r',100)->nullable();
            $table->string('net_package',100)->nullable();
            $table->string('created_by_id',100)->nullable();
            $table->string('created_by_name',100)->nullable();
            $table->string('center_code',100)->nullable();
            $table->string('status',10)->default(1)->comment('0 in-active, 1 active');
            $table->string('time_stamps',20)->default(time());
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
        Schema::dropIfExists('ipd_packages');
    }
}
