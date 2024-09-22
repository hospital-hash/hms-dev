<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHospitalCounterCollections extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hospital_counter_collections', function (Blueprint $table) {
            $table->id();
            $table->string('statment_no',50)->nullable();
            $table->string('user_id',50)->nullable();
            $table->string('user_name',100)->nullable();
            $table->string('from_date',50)->nullable();
            $table->string('to_date',50)->nullable();
            $table->string('bill_date',50)->nullable();
            $table->string('total_cash_deposit',50)->nullable();
            $table->string('total_system_calculation',50)->nullable();
            $table->string('pending_amt_from_current_statment',50)->nullable();
            $table->string('total_pending_handover',50)->nullable();
            $table->string('total_bill_amt',50)->nullable();
            $table->string('total_receipt_amt',50)->nullable();
            $table->string('total_refund_amt',50)->nullable();
            $table->string('balance',50)->nullable();
            $table->Text('remarks')->nullable();
            $table->string('status',10)->default(1)->comment('1 paid, 0 unpaid, 2 delete');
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
        Schema::dropIfExists('hospital_counter_collections');
    }
}
