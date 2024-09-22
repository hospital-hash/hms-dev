<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateIpdServices extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ipd_services', function (Blueprint $table) {
            $table->id();
            $table->string('receipt_no',50)->nullable();
            $table->string('request_id',50)->nullable();
            $table->string('qr_code',50)->nullable();
            $table->string('uhid',50)->nullable();
            $table->string('ipid',50)->nullable();
            $table->string('discount_percent',100)->nullable();
            $table->string('discount_amount',100)->nullable();
            $table->string('total_amt',50)->nullable();
            $table->Text('remarks')->nullable();
            $table->string('user_id',30)->nullable();
            $table->string('user_name',100)->nullable();
            $table->string('status',10)->default(1)->comment('1 booked, 0 deactive, 2 cancelled');
            $table->string('service_status',10)->default(1)->comment('1 single, 0 deactive, 2 group module');
            $table->string('timestamp',20)->nullable();
            $table->string('cancellation_receipt_no',20)->nullable();
            $table->Text('cancellation_remarks')->nullable();
            $table->string('cancellation_status',10)->default(1);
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
        Schema::dropIfExists('ipd_services');
    }
}
