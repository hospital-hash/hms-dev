<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateIpdServiceSessionCarts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ipd_service_session_carts', function (Blueprint $table) {
            $table->id();
            $table->string('session_id',50)->nullable();
            $table->string('uhid',50)->nullable();
            $table->string('ipid',50)->nullable();
            $table->string('company_id',50)->nullable();
            $table->string('billing_head_id',50)->nullable();
            $table->string('service_head_id',20)->nullable();
            $table->string('service_master_id',20)->nullable();
            $table->string('ward_master_id',20)->nullable();
            $table->string('doctor_code',100)->nullable();
            $table->string('qunatity',100)->nullable();
            $table->string('discount_percent',100)->nullable();
            $table->string('discount_amount',100)->nullable();
            $table->string('service_charge',100)->nullable();
            $table->string('ipd_service_charge',100)->nullable();
            $table->string('status',10)->default(1)->comment('1 update, 0 booked, 2 delete');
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
        Schema::dropIfExists('ipd_service_session_carts');
    }
}
