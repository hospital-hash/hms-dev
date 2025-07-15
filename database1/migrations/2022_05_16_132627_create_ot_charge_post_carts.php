<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOtChargePostCarts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ot_charge_post_carts', function (Blueprint $table) {
            $table->id();
            $table->string('ot_post_id',100)->nullable();
            $table->string('schedule_no',100)->nullable();
            $table->string('charge_master_id',100)->nullable();
            $table->string('uhid',100)->nullable();
            $table->string('ipid_opid',100)->nullable();
            $table->string('company_id',100)->nullable();
            $table->string('company_name',100)->nullable();
            $table->string('ward_id',100)->nullable();
            $table->string('ward_name',100)->nullable();
            $table->string('department_id',100)->nullable();
            $table->string('department_name',100)->nullable();
            $table->string('service_head_id',100)->nullable();
            $table->string('service_head_name',100)->nullable();
            $table->string('service_master_code',100)->nullable();
            $table->string('service_master_name',100)->nullable();
            $table->string('soc_service_charge',100)->nullable();
            $table->string('ot_service_head_code',100)->nullable();
            $table->string('ot_service_head_name',100)->nullable();
            $table->string('ot_service_code',100)->nullable();
            $table->string('ot_service_name',100)->nullable();
            $table->string('ot_service_charge_type',100)->nullable();
            $table->string('ot_service_charge_type_amount',100)->nullable();
            $table->string('ot_service_charge_amount',100)->nullable();
            $table->string('created_by_id',100)->nullable();
            $table->string('created_by_name',100)->nullable();
            $table->string('center_code',100)->nullable();
            $table->string('status',10)->default(1)->comment('0 in-active, 1 active');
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
        Schema::dropIfExists('ot_charge_post_carts');
    }
}
