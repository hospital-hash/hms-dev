<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHospitalCancelledServiceCarts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hospital_cancelled_service_carts', function (Blueprint $table) {
            $table->id();
            $table->string('receipt_no',200)->nullable();
            $table->string('order_id',200)->nullable();
            $table->string('service_receipt_no',100)->nullable();
            $table->string('service_cart_order_id',100)->nullable();
            $table->string('service_type',100)->nullable();
            $table->string('uhid',100)->nullable();
            $table->string('opid_ipid',200)->nullable();
            $table->string('company_id',100)->nullable();
            $table->string('billing_head_id',100)->nullable();
            $table->string('service_head_id',100)->nullable();
            $table->string('service_master_id',100)->nullable();
            $table->string('doctor_code',100)->nullable();
            $table->string('qunatity',100)->nullable();
            $table->string('discount_type',100)->nullable();
            $table->string('discount_type_amount',100)->nullable();
            $table->string('net_discount_amount',100)->nullable();
            $table->string('service_charge',100)->nullable();
            $table->string('opd_ipd_service_charge',100)->nullable();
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
        Schema::dropIfExists('hospital_cancelled_service_carts');
    }
}
