<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAdminRefundApprovals extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('admin_refund_approvals', function (Blueprint $table) {
            $table->id();
            $table->string('refund_request_id',50)->nullable();
            $table->string('uhid',50)->nullable();
            $table->string('opid_ipid',50)->nullable();
            $table->string('service_type',20)->nullable();
            $table->Text('cart_service_order_id')->nullable();
            $table->string('total_refund_amt',50)->nullable();
            $table->Text('remark')->nullable();
            $table->string('center_code',20)->nullable();
            $table->string('created_by_id',20)->nullable();
            $table->string('created_by_name',20)->nullable();
            $table->string('status',10)->default(0)->comment('1 approved, 2 reject');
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
        Schema::dropIfExists('admin_refund_approvals');
    }
}
