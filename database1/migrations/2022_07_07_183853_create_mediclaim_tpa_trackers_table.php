<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMediclaimTpaTrackersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mediclaim_tpa_trackers', function (Blueprint $table) {
            $table->id();
            $table->string('uhid',100)->nullable();
            $table->string('ipid',100)->nullable();
            $table->text('patient_name')->nullable();
            $table->string('estimate_amount',100)->nullable();
            $table->string('estimate_date',100)->nullable();
            $table->string('approve_amount',100)->nullable();
            $table->string('approve_date',100)->nullable();
            $table->string('status',100)->nullable();
            $table->text('remarks')->nullable();
            $table->string('center_code',20)->nullable();
            $table->string('created_by_id',20)->nullable();
            $table->string('created_by_name',20)->nullable();
            $table->string('timestamp',20)->nullable(time());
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
        Schema::dropIfExists('mediclaim_tpa_trackers');
    }
}
