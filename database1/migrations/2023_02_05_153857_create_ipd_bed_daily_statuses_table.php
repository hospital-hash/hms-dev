<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateIpdBedDailyStatusesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ipd_bed_daily_statuses', function (Blueprint $table) {
            $table->id();
            $table->string('uhid',30)->nullable();
            $table->string('ipid',30)->nullable();
            $table->string('department_id',30)->nullable();
            $table->string('floor_master_id',30)->nullable();
            $table->string('sub_ward_id',30)->nullable();
            $table->string('bed_id',30)->nullable();
            $table->string('status',30)->nullable();
            // $table->string('unoccupied_stats',30)->nullable();
            $table->string('patient_status',30)->nullable();
            $table->string('time_stamp',20)->nullable(time());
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
        Schema::dropIfExists('ipd_bed_daily_statuses');
    }
}
