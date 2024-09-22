<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateIpdServiceCarts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ipd_service_carts', function (Blueprint $table) {
            $table->id();
            $table->string('receipt_no',50)->nullable();
            $table->string('request_id',50)->nullable();
            $table->string('order_id',50)->nullable();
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
            $table->string('discount_status',10)->default(0)->comment('0 deactive, 1 discount apply, 2 discount approved');
            $table->string('discount_by_user_id',100)->nullable();
            $table->string('discount_by_user_name',100)->nullable();
            $table->string('discount_remarks',100)->nullable();
            $table->string('discount_date',100)->nullable();
            $table->string('approval_date',100)->nullable();
            $table->string('service_charge',100)->nullable();
            $table->string('ipd_service_charge',100)->nullable();
            $table->string('user_id',100)->nullable();
            $table->string('user_name',100)->nullable();
            $table->string('center_code',100)->nullable();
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
        Schema::dropIfExists('ipd_service_carts');
    }
}
