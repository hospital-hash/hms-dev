<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHospitalPaymentCancellationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hospital_payment_cancellations', function (Blueprint $table) {
            $table->id();
            $table->uuid('uid')->nullable()->unique();
            $table->enum('module', ['IPD', 'OPD'])->nullable();
            $table->string('opid_ipid',50)->nullable();
            $table->string('uhid',50)->nullable();
            $table->string('receipt_no',50)->nullable();
            $table->double('amount',10,2)->nullable();
            $table->string('request_by_id',20)->nullable();
            $table->string('request_by_name',50)->nullable();
            $table->text('request_remarks')->nullable();
            $table->string('approve_by_id',20)->nullable();
            $table->string('approve_by_name',50)->nullable();
            $table->string('approve_date',20)->default(time());
            $table->text('approva_remarks')->nullable();
            $table->string('center_code',20)->nullable();
            $table->string('time_stamps',20)->default(time());
            $table->string('status',10)->default(0)->comment('0 request, 1 approved, 2 rejected');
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
        Schema::dropIfExists('hospital_payment_cancellations');
    }
}
