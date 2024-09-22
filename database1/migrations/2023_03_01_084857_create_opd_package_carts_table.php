<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOpdPackageCartsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('opd_package_carts', function (Blueprint $table) {
            $table->id();
            $table->string('order_no',30)->nullable()->unique();
            $table->string('request_id',30)->nullable();
            $table->string('bill_no',30)->nullable();
            $table->string('receipt_no',30)->nullable();
            $table->string('quantity',20)->nullable();
            $table->string('service_type',20)->nullable();
            $table->string('center_code',20)->nullable();
            $table->string('created_by_id',10)->nullable();
            $table->string('created_by_name',30)->nullable();
            $table->string('status',10)->default(1)->comment('1 paid, 0 unpaid, 2 delete');
            $table->string('time_stamp',20)->nullable();
            $table->string('cancellation_receipt_no',20)->nullable();
            $table->Text('cancellation_remarks')->nullable();
            $table->string('cancellation_status',10)->default(1);
            $table->string('cancellation_date',20)->nullable();
            $table->string('cancellation_by_user_id',10)->nullable();
            $table->string('cancellation_by_user_name',20)->nullable();
            $table->timestamps();
            $table->string('uhid',20)->nullable();
            $table->string('opid',20)->nullable();
            $table->string('company_id',20)->nullable();
            $table->string('department_id',20)->nullable();
            $table->string('package_group_code',30)->nullable();
            $table->string('package_head_id',20)->nullable();
            $table->string('define_package_id',20)->nullable();
            $table->string('define_package_detail_id',20)->nullable();
            $table->string('service_head_id',20)->nullable();
            $table->string('service_master_code',20)->nullable();
            
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('opd_package_carts');
    }
}
