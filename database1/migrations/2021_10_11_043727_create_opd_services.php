<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOpdServices extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('opd_services', function (Blueprint $table) {
            $table->id();
            $table->string('receipt_no',50)->nullable();
            $table->string('request_id',50)->nullable();
            $table->string('qr_code',50)->nullable();
            $table->string('uhid',50)->nullable();
            $table->string('opid',50)->nullable();
            $table->string('company_id',50)->nullable();
            $table->string('discount_percent',100)->nullable();
            $table->string('discount_amount',100)->nullable();
            $table->string('net_discount_amount',100)->nullable();  
            $table->string('total_amt',50)->nullable();
            $table->string('discount_amt',20)->nullable();
            $table->string('total_charge',20)->nullable();
            $table->string('paid_amt',100)->nullable();
            $table->string('balance_amt',100)->nullable();
            $table->Text('remarks')->nullable();
            $table->string('payment_mode',20)->nullable();
            $table->string('bank_id',20)->nullable();
            $table->string('cheque_date',20)->nullable();
            $table->string('check_number',20)->nullable();
            $table->string('online_payment_type_id',20)->nullable();
            $table->string('online_card_number',20)->nullable();
            $table->string('online_bank_id',20)->nullable();
            $table->string('online_reference_no',20)->nullable();
            $table->string('service_type',20)->nullable();
            $table->string('center_code',20)->nullable();
            $table->string('created_by_id',30)->nullable();
            $table->string('created_by_name',100)->nullable();
            $table->string('status',10)->default(1)->comment('1 paid, 0 unpaid, 2 delete');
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
        Schema::dropIfExists('opd_services');
    }
}
