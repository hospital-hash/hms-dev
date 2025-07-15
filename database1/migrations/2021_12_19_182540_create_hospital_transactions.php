<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHospitalTransactions extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hospital_transactions', function (Blueprint $table) {
            $table->id();
            $table->string('user_id',100)->nullable();
            $table->string('user_name',100)->nullable();
            $table->string('counter_collection_id',100)->nullable();
            $table->string('counter_statement_no',100)->nullable();
            $table->string('order_id',100)->nullable();
            $table->string('order_receipt_no',100)->nullable();
            $table->string('department_id',100)->nullable();
            $table->string('uhid',100)->nullable();
            $table->string('ipid_opid',100)->nullable();
            $table->enum('order_mode', ['OPD', 'IPD'])->nullable();
            $table->string('order_type',100)->nullable();
            $table->string('transacton_type',100)->nullable();
            $table->string('credit',100)->nullable();
            $table->string('debit',100)->nullable();
            $table->string('balance',100)->nullable();
            $table->string('payment_mode',100)->nullable();
            $table->Text('remarks')->nullable();
            $table->string('status',10)->default(0)->comment('1 active, 0 deactive');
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
        Schema::dropIfExists('hospital_transactions');
    }
}
