<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOpdTransactions extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('opd_transactions', function (Blueprint $table) {
            $table->id();
            $table->string('transaction_id',50)->nullable();
            $table->string('receipt_no',50)->nullable();
            $table->string('uhid',50)->nullable();
            $table->string('opid',50)->nullable();
            $table->Text('reason')->nullable();
            $table->string('reference_no',20)->nullable();
            $table->string('transaction_type',20)->nullable();
            $table->string('credit_amount',50)->nullable();
            $table->string('debit_amount',50)->nullable();
            $table->string('discount_amt',100)->nullable();
            $table->string('balance_amt',100)->nullable();
            $table->Text('remarks')->nullable();
            $table->string('payment_mode',20)->nullable();
            $table->string('bank_id',100)->nullable();
            $table->string('cheque_date',100)->nullable();
            $table->string('check_number',100)->nullable();
            $table->string('online_payment_type_id',100)->nullable();
            $table->string('online_card_number',100)->nullable();
            $table->string('online_bank_id',100)->nullable();
            $table->string('online_reference_no',100)->nullable();
            $table->string('user_id',100)->nullable();
            $table->string('user_name',100)->nullable();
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
        Schema::dropIfExists('opd_transactions');
    }
}
