<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateIpdTpaPacakageCartsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ipd_tpa_pacakage_carts', function (Blueprint $table) {
            $table->id();
            $table->string('order_id',100)->unique();
            $table->string('uhid',20)->nullable();
            $table->string('ipid',20)->nullable();
            $table->string('applicable_date',20)->nullable();
            $table->string('end_date',20)->nullable();
            $table->double('package_price', 15, 2);
            $table->string('status')->default(1)->comment('0 deactive,1 active, 2 delete');
            $table->string('created_by_id',20)->nullable();
            $table->string('created_by_name',100)->nullable();
            $table->string('center_code',20)->nullable();
            $table->string('time_stamp',20)->unique();
            $table->timestamps();
            $table->unsignedBigInteger('ipd_tpa_package_id');
            $table->foreign('ipd_tpa_package_id')->references('id')->on('ipd_tpa_packages')->onDelete('cascade');
            $table->string('bill_no',100)->nullable();
            $table->unsignedBigInteger('tpa_id');
            $table->foreign('tpa_id')->references('id')->on('tpa_masters')->onDelete('cascade');
            $table->string('tpa_name',50)->nullable();
            $table->unsignedBigInteger('department_id');
            $table->foreign('department_id')->references('id')->on('hospital_sub_departments')->onDelete('cascade');
            $table->string('department_name',50)->nullable();
            $table->unsignedBigInteger('billing_head_master_id');
            $table->foreign('billing_head_master_id')->references('id')->on('billing_head_masters')->onDelete('cascade');
            $table->string('billing_head_master_name',50)->nullable();
            $table->unsignedBigInteger('mediclaim_surgical_package_id');
            $table->foreign('mediclaim_surgical_package_id')->references('id')->on('mediclaim_surgical_packages')->onDelete('cascade');
            $table->string('mediclaim_surgical_package_code',50)->nullable();
            $table->string('mediclaim_surgical_package_name',50)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ipd_tpa_pacakage_carts');
    }
}
