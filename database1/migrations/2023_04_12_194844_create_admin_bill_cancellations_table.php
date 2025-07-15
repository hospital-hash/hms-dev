<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAdminBillCancellationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('admin_bill_cancellations', function (Blueprint $table) {
            $table->id();
            $table->string('cancellation_no',20)->nullable()->unique();
            $table->string('bill_type',20)->nullable();
            $table->string('bill_for',20)->nullable();
            $table->string('uhid',20)->nullable();
            $table->string('opid_ipid',20)->nullable();
            $table->string('company_id',20)->nullable();
            $table->string('department_id',20)->nullable();
            $table->string('opd_ipd_bill_id',20)->nullable();
            $table->string('bill_no',50)->nullable();
            $table->text('request_remarks')->nullable();
            $table->string('request_by_id',20)->nullable();
            $table->string('request_by_name',20)->nullable();
            $table->string('status',20)->nullable()->comment('0 requested, 1 approved, 2 rejected');;
            $table->string('response_remarks',20)->nullable();
            $table->string('response_by_id',20)->nullable();
            $table->string('response_by_name',20)->nullable();
            $table->string('response_time_stamp',10)->nullable();
            $table->string('response_date_time',30)->nullable();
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
        Schema::dropIfExists('admin_bill_cancellations');
    }
}
