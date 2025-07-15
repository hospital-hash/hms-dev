<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOpdPackagesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('opd_packages', function (Blueprint $table) {
            $table->id();
            $table->string('qr_code',200)->nullable()->unique();
            $table->string('request_id',30)->nullable()->unique();
            $table->string('bill_no',30)->nullable()->unique();
            $table->string('receipt_no',50)->nullable()->unique();;
            $table->decimal('hospital_amt',20,2)->default(0.00)->nullable();
            $table->decimal('pharmacy_amt',20,2)->default(0.00)->nullable();
            $table->decimal('implant_amt',20,2)->default(0.00)->nullable();
            $table->decimal('total_amt',20,2)->default(0.00)->nullable();
            $table->decimal('discount_percnet',20,2)->default(0.00)->nullable();
            $table->decimal('discount_amount',20,2)->default(0.00)->nullable();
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
            $table->string('created_by_name',30)->nullable();
            $table->string('status',10)->default(1)->comment('1 paid, 0 unpaid, 2 delete');
            $table->string('time_stamp',20)->nullable();
            $table->string('cancellation_receipt_no',20)->nullable();
            $table->Text('cancellation_remarks')->nullable();
            $table->string('cancellation_status',10)->default(1);
            $table->string('cancellation_date',20)->nullable();
            $table->string('cancellation_by_user_id',30)->nullable();
            $table->string('cancellation_by_user_name',30)->nullable();
            $table->timestamps();
            $table->string('uhid',20)->nullable();
            $table->string('opid',20)->nullable();
            $table->string('company_id',50)->nullable();
            $table->string('department_id',50)->nullable();
            $table->string('package_group_code',30)->nullable();
            $table->string('package_head_id',20)->nullable();
            $table->string('define_package_id',20)->nullable();
            $table->string('define_package_detail_id',20)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('opd_packages');
    }
}
