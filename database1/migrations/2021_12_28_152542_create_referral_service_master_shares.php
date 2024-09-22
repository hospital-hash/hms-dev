<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReferralServiceMasterShares extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('referral_service_master_shares', function (Blueprint $table) {
            $table->id();
            $table->string('referral_member_code',10)->nullable();
            $table->string('effective_date',20)->nullable();
            $table->string('billing_head_id',20)->nullable();
            $table->string('service_head_id',20)->nullable();
            $table->string('service_master_id',20)->nullable();
            $table->string('discount_type',20)->nullable();
            $table->string('discount_amt',20)->nullable();
            $table->string('status',10)->default(1)->comment('1 active, 0 deactive, 2 delete');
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
        Schema::dropIfExists('referral_service_master_shares');
    }
}
