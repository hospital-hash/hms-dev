<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOpdCarts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('opd_carts', function (Blueprint $table) {
            $table->id();
            $table->string('uhid',50)->nullable();
            $table->string('opid',50)->nullable();
            $table->string('company_id',50)->nullable();
            $table->string('billing_head_id',50)->nullable();
            $table->string('service_head_id',20)->nullable();
            $table->string('service_master_id',20)->nullable();
            $table->string('doctor_code',100)->nullable();
            $table->string('qunatity',100)->nullable();
            $table->string('service_charge',100)->nullable();
            $table->string('opd_service_charge',100)->nullable();
            $table->string('service_session_id',100)->nullable();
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
        Schema::dropIfExists('opd_carts');
    }
}
