<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHospitalPharmacyDiscountApprovals extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hospital_pharmacy_discount_approvals', function (Blueprint $table) {
            $table->id();
            $table->string('request_id',20)->nullable();
            $table->string('uhid',20)->nullable();
            $table->string('ipid',20)->nullable();
            $table->string('total_amount',20)->nullable();
            $table->string('discount_percent',20)->nullable();
            $table->string('discount_amount',20)->nullable();
            $table->string('after_discount_total_amt',20)->nullable();
            $table->string('center_code',20)->nullable();
            $table->string('created_by_id',20)->nullable();
            $table->string('created_by_name',20)->nullable();
            $table->string('status',10)->default(0)->comment('1 approved, 0 pending, 2 reject');
            $table->string('approval_status',20)->nullable();
            $table->text('status_remarks')->nullable();
            $table->string('timestamp',20)->nullable();
            $table->string('status_change_by_id',20)->nullable();
            $table->string('status_change_by_name',20)->nullable();
            $table->string('status_timestamp',20)->nullable();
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
        Schema::dropIfExists('hospital_pharmacy_discount_approvals');
    }
}
