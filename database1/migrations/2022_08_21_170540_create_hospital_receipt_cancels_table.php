<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHospitalReceiptCancelsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hospital_receipt_cancels', function (Blueprint $table) {
            $table->id();
            $table->string('receipt_no',30)->nullable();
            $table->string('cancelation_no',30)->nullable();
            $table->string('service_type',30)->nullable();
            $table->string('uhid',100)->nullable();
            $table->string('ipid_opid_other_id',100)->nullable();
            $table->string('total_amount',100)->nullable();
            $table->string('discount_amt',20)->nullable();
            $table->string('paid_amount',100)->nullable();
            $table->string('due_amount',100)->nullable();
            $table->string('payment_mode',20)->nullable();
            $table->Text('remarks')->nullable();
            $table->string('created_by_id',20)->nullable();
            $table->string('created_by_name',100)->nullable();
            $table->string('status',10)->default(1)->comment('1 Receipt Cancelled, 0 Receipt not Cancelled');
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
        Schema::dropIfExists('hospital_receipt_cancels');
    }
}
