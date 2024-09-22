<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOtChargeMasters extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ot_charge_masters', function (Blueprint $table) {
            $table->id();
            $table->string('charge_master_id',100)->nullable();
            $table->string('company_id',30)->nullable();
            $table->string('company_name',50)->nullable();
            $table->string('effective_date',30)->nullable();
            $table->string('ward_id',30)->nullable();
            $table->string('ward_name',30)->nullable();
            $table->string('service_head_id',30)->nullable();
            $table->string('service_head_name',30)->nullable();
            $table->string('service_id',50)->nullable();
            $table->string('service_name',30)->nullable();
            $table->string('emergency_charge',30)->nullable();
            $table->string('total_amount',30)->nullable();
            $table->string('center_code',20)->nullable();
            $table->string('created_by_id',20)->nullable();
            $table->string('created_by_name',20)->nullable();
            $table->string('status',10)->default(1)->comment(' 0 pending, 1 done.');
            $table->string('timestamp',20)->default(time());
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
        Schema::dropIfExists('ot_charge_masters');
    }
}
