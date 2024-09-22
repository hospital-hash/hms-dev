<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReferralDoctors extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('referral_doctors', function (Blueprint $table) {
            $table->id();
            $table->integer('referral_type_id')->nullable();
            $table->string('date',100)->nullable();
            $table->string('code',100)->nullable();
            $table->string('name',100)->nullable();
            $table->string('mobile',10)->nullable();
            $table->string('dob',20)->nullable();
            $table->string('anniversary_date',20)->nullable();
            $table->Text('address')->nullable();
            $table->string('pro',20)->nullable();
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
        Schema::dropIfExists('referral_doctors');
    }
}
