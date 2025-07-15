<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateIpdTpaPackagesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ipd_tpa_packages', function (Blueprint $table) {
            $table->id();
            $table->string('bill_no',100)->unique();
            $table->string('receipt_no',100)->unique();
            $table->string('uhid',20)->nullable();
            $table->string('ipid',20)->nullable();
            $table->double('total_amount', 15, 2);
            $table->string('status')->default(1)->comment('0 deactive,1 active, 2 delete');
            $table->string('created_by_id',20)->nullable();
            $table->string('created_by_name',100)->nullable();
            $table->string('center_code',20)->nullable();
            $table->string('time_stamp',20)->unique();
            $table->timestamps();
            $table->unsignedBigInteger('tpa_id');
            $table->foreign('tpa_id')->references('id')->on('tpa_masters')->onDelete('cascade');
            $table->string('tpa_name',50)->nullable();
            $table->unsignedBigInteger('department_id');
            $table->foreign('department_id')->references('id')->on('hospital_sub_departments')->onDelete('cascade');
            $table->string('department_name',50)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ipd_tpa_packages');
    }
}
