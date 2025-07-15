<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateIpdPackageCartsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ipd_package_carts', function (Blueprint $table) {
            $table->id();
            $table->string('receipt_no',100)->nullable();
            $table->string('ipd_package_order_id',100)->nullable();
            $table->string('request_id',100)->nullable();
            $table->string('order_id',100)->nullable();
            $table->string('link_module_id',100)->nullable();
            $table->string('link_module_name',100)->nullable();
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
            $table->string('service_head_id',100)->nullable();
            $table->string('service_head_name',100)->nullable();
            $table->string('service_master_code',100)->nullable();
            $table->string('service_master_name',100)->nullable();
            $table->string('quantity',100)->nullable();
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
        Schema::dropIfExists('ipd_package_carts');
    }
}
