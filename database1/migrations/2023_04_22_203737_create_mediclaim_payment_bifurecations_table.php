<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMediclaimPaymentBifurecationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mediclaim_payment_bifurecations', function (Blueprint $table) {
            $table->id();
            $table->string('bifercation_no',20)->nullable()->unique();
            $table->string('payment_receive_id',20)->nullable()->unique();
            $table->string('file_subbmittion_id',20)->nullable()->unique();
            $table->string('tracker_id',20)->nullable()->unique();
            $table->string('bill_no',30)->nullable();
            $table->string('uhid',20)->nullable();
            $table->string('opid_ipid',20)->nullable();
            $table->string('comapny_id',20)->nullable();
            $table->string('hospital_paid',20)->nullable();
            $table->string('hospital_deducation',20)->nullable();
            $table->string('pharmacy_paid',20)->nullable();
            $table->string('pharmacy_deducation',20)->nullable();
            $table->string('total_paid',20)->nullable();
            $table->string('total_deducation',20)->nullable();
            $table->string('total_balance',50)->nullable();
            $table->string('payment_mode',20)->nullable();
            $table->string('upi_number',20)->nullable();
            $table->string('bank_id',20)->nullable();
            $table->string('cheque_date',20)->nullable();
            $table->string('check_number',20)->nullable();
            $table->string('online_payment_type_id',20)->nullable();
            $table->string('online_card_number',20)->nullable();
            $table->string('online_bank_id',20)->nullable();
            $table->string('online_reference_no',20)->nullable();
            $table->integer('status')->nullable();
            $table->string('center_code',20)->nullable();
            $table->string('created_by_id',10)->nullable();
            $table->string('created_by_name',30)->nullable();
            $table->string('time_stamp',20)->nullable();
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
        Schema::dropIfExists('mediclaim_payment_bifurecations');
    }
}
