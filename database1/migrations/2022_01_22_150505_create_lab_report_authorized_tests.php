<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLabReportAuthorizedTests extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('lab_report_authorized_tests', function (Blueprint $table) {
            $table->id();
            $table->string('receipt_no',50)->nullable();
            $table->string('request_id',50)->nullable();
            $table->string('samlle_verify_cart_order_id',50)->nullable();
            $table->string('service_order_id',50)->nullable();
            $table->string('service_type',50)->nullable();
            $table->string('uhid',50)->nullable();
            $table->string('ipid_opid',50)->nullable();
            $table->string('lab_no',100)->nullable();
            $table->string('lab_report_receipt_no',50)->nullable();
            $table->string('lab_report_authorized_receipt_no',100)->nullable();
            $table->string('test_order_id',50)->nullable();
            $table->string('test_code',50)->nullable();
            $table->string('test_result',50)->nullable();
            $table->string('test_remarks',200)->nullable();
            $table->string('cancel_reason_id',50)->nullable();
            $table->Text('remarks')->nullable();
            $table->string('technician_id',100)->nullable();
            $table->string('technician_name',100)->nullable();
            $table->string('level_first_id',100)->nullable();
            $table->string('level_first_name',100)->nullable();
            $table->string('level_second_id',100)->nullable();
            $table->string('level_second_name',100)->nullable();
            $table->string('level_third_id',100)->nullable();
            $table->string('level_third_name',100)->nullable();
            $table->string('user_id',100)->nullable();
            $table->string('user_name',100)->nullable();
            $table->string('center_code',100)->nullable();
            $table->string('status',10)->default(1)->comment('1 report authorized');
            $table->string('timestamp',20)->nullable();
            $table->string('report_at',20)->nullable();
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
        Schema::dropIfExists('lab_report_authorized_tests');
    }
}
