<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReferralByMasters extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('referral_by_masters', function (Blueprint $table) {
            $table->id();
            $table->string('referral_type_id',10)->nullable();
            $table->string('member_code',20)->nullable();
            $table->string('name',50)->nullable();
            $table->string('mobile',20)->nullable();
            $table->string('dob',20)->nullable();
            $table->string('email',100)->nullable();
            $table->Text('address')->nullable();
            $table->string('area',100)->nullable();
            $table->string('pin_code',100)->nullable();
            $table->string('status',10)->default(1)->comment('1 active, 0 deactive, 2 delete');
            $table->string('center_code',100)->nullable();
            $table->string('user_id',100)->nullable();
            $table->string('user_name',100)->nullable();
            $table->string('member_wallet',200)->default(0);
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
        Schema::dropIfExists('referral_by_masters');
    }
}
