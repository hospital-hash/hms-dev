<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMediclaimTpaTrackerServiceCartsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mediclaim_tpa_tracker_service_carts', function (Blueprint $table) {
            $table->id();
            $table->string('tracker_no',20)->nullable();
            $table->string('ipid',20)->nullable();
            $table->string('uhid',20)->nullable();
            $table->string('ipd_service_cart_id',20)->nullable();
            $table->string('company_id',20)->nullable();
            $table->string('billing_head_id',20)->nullable();
            $table->string('service_head_id',20)->nullable();
            $table->string('service_master_id',20)->nullable();
            $table->string('ward_master_id',20)->nullable();
            $table->string('service_charge',20)->nullable();
            $table->string('ipd_service_charge',20)->nullable();
            $table->string('status',20)->nullable();
            $table->string('center_code',20)->nullable();
            $table->string('created_by_id',10)->nullable();
            $table->string('created_by_name',30)->nullable();
            $table->string('time_stamp',20)->nullable();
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
        Schema::dropIfExists('mediclaim_tpa_tracker_service_carts');
    }
}
