<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAdminDiscountApprovals extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('admin_discount_approvals', function (Blueprint $table) {
            $table->id();
            $table->string('dis_approval_rec_no',50)->nullable();
            $table->string('uhid',50)->nullable();
            $table->string('opid_ipid',50)->nullable();
            $table->string('service_type',20)->nullable();
            $table->Text('cart_service_order_id')->nullable();
            $table->string('total_discount_amt',50)->nullable();
            $table->string('approved_by_id_level_one',20)->nullable();
            $table->string('approved_by_name_level_one',20)->nullable();
            $table->Text('level_one_remark')->nullable();
            $table->string('level_one_timestamp',20)->nullable();
            $table->string('level_one_center_code',20)->nullable();
            $table->string('level_one_status',10)->default(0)->comment('1 approved, 2 reject');
            $table->string('approved_by_id_level_two',20)->nullable();
            $table->string('approved_by_name_level_two',20)->nullable();
            $table->Text('level_two_remark')->nullable();
            $table->string('level_two_timestamp',20)->nullable();
            $table->string('level_two_center_code',20)->nullable();
            $table->string('level_two_status',10)->default(0)->comment('1 approved, 2 reject');
            $table->string('approved_by_id_level_three',20)->nullable();
            $table->string('approved_by_name_level_three',20)->nullable();
            $table->Text('level_three_remark')->nullable();
            $table->string('level_three_timestamp',20)->nullable();
            $table->string('level_three_center_code',20)->nullable();
            $table->string('level_three_status',10)->default(0)->comment('1 approved, 2 reject');
            $table->string('status',10)->default(0)->comment('1 approved, 2 reject, 3 pending');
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
        Schema::dropIfExists('admin_discount_approvals');
    }
}
