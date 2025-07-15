<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMarketingOpdIpdReferralCommissionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('marketing_opd_ipd_referral_commissions', function (Blueprint $table) {
            $table->id();
            $table->string('receipt_no',50)->unique();
            $table->string('bill_no',50)->unique();
            $table->string('qr_code',50)->unique();
            // $table->unsignedBigInteger('referral_master_id');
            // $table->foreign('referral_master_id')->references('id')->on('referral_by_masters')->onDelete('cascade');
            $table->bigInteger('referral_master_id')->nullable();
            $table->string('referral_master_name')->nullable();
            // $table->unsignedBigInteger('marketing_pro_id');
            // $table->foreign('marketing_pro_id')->references('id')->on('marketing_pro_masters')->onDelete('cascade');
            $table->bigInteger('marketing_pro_id')->nullable();
            $table->string('marketing_pro_name',100)->nullable();
            $table->string('uhid',20)->nullable();
            $table->string('ipid_opid',20)->unique();
            $table->enum('service_type', ['opd', 'ipd']);
            $table->float('total_amount',10,2);
            $table->float('paid_amount',10,2);
            $table->float('refund_amount',10,2);
            $table->float('discount_percent',10,2);
            $table->float('discount_amount',10,2);
            $table->float('outstanding_amount',10,2);
            $table->float('commission_percent',10,2);
            $table->float('commission_amount',10,2);
            $table->float('net_commission_amount',10,2);
            // $table->unsignedBigInteger('level_one_user_id');
            // $table->foreign('level_one_user_id')->references('id')->on('users')->onDelete('cascade');
            $table->enum('level_one_status', ['accept', 'reject'])->nullable();
            $table->bigInteger('level_one_user_id')->nullable();
            $table->string('level_one_user_name',50)->nullable();
            $table->longText('level_one_remarks')->nullable();
            $table->string('level_one_created_at',20)->nullable();
            $table->string('level_one_time_stamp',20)->nullable();
            // $table->unsignedBigInteger('level_two_user_id');
            // $table->foreign('level_two_user_id')->references('id')->on('users')->onDelete('cascade');
            $table->enum('level_two_status', ['accept', 'reject'])->nullable();
            $table->bigInteger('level_two_user_id')->nullable();
            $table->string('level_two_user_name',50)->nullable();
            $table->longText('level_two_remarks')->nullable();
            $table->string('level_two_created_at',20)->nullable();
            $table->string('level_two_time_stamp',20)->nullable();
            // $table->unsignedBigInteger('level_three_user_id');
            // $table->foreign('level_three_user_id')->references('id')->on('users')->onDelete('cascade');
            $table->enum('level_three_status', ['accept', 'reject'])->nullable();
            $table->bigInteger('level_three_user_id')->nullable();
            $table->string('level_three_user_name',50)->nullable();
            $table->longText('level_three_remarks')->nullable();
            $table->string('level_three_created_at',20)->nullable();
            $table->string('level_three_time_stamp',20)->nullable();
            // $table->unsignedBigInteger('level_four_user_id');
            // $table->foreign('level_four_user_id')->references('id')->on('users')->onDelete('cascade');
            $table->enum('level_four_status', ['accept', 'reject'])->nullable();
            $table->bigInteger('level_four_user_id')->nullable();
            $table->string('level_four_user_name',50)->nullable();
            $table->longText('level_four_remarks')->nullable();
            $table->string('level_four_created_at',20)->nullable();
            $table->string('level_four_time_stamp',20)->nullable();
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
        Schema::dropIfExists('marketing_opd_ipd_referral_commissions');
    }
}
