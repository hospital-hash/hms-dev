<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOpdServiceCarts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('opd_service_carts', function (Blueprint $table) {
            $table->id();
            $table->string('receipt_no',50)->nullable();
            $table->string('request_id',50)->nullable();
            $table->string('order_id',50)->nullable();
            $table->string('link_module_id',100)->nullable();
            $table->string('link_module_name',100)->nullable();
            $table->string('uhid',50)->nullable();
            $table->string('opid',50)->nullable();
            $table->string('company_id',50)->nullable();
            $table->string('billing_head_id',50)->nullable();
            $table->string('service_head_id',20)->nullable();
            $table->string('service_master_id',20)->nullable();
            $table->string('doctor_code',100)->nullable();
            $table->string('qunatity',100)->nullable();
            $table->string('discount_percent',100)->nullable();
            $table->string('discount_amount',100)->nullable();
            $table->string('net_discount_amount',100)->nullable();
            $table->string('service_charge',100)->nullable();
            $table->string('opd_service_charge',100)->nullable();
            $table->string('service_session_id',100)->nullable();
            $table->string('service_type',20)->nullable();
            $table->string('center_code',20)->nullable();
            $table->string('created_by_id',100)->nullable();
            $table->string('created_by_name',100)->nullable();
            $table->string('status',10)->default(1)->comment('1 booked, 2 lab sample collection, 3 cancel opd service');
            $table->string('timestamp',20)->nullable();
            $table->string('cancellation_receipt_no',20)->nullable();
            $table->string('cancellation_order_id',20)->nullable();
            $table->Text('cancellation_remarks')->nullable();
            $table->string('cancellation_date',20)->nullable();
            $table->string('cancellation_by_user_id',30)->nullable();
            $table->string('cancellation_by_user_name',100)->nullable();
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
        Schema::dropIfExists('opd_service_carts');
    }
}
