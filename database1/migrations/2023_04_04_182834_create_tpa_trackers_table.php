<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTpaTrackersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tpa_trackers', function (Blueprint $table) {
            $table->id();
            $table->string('tracker_no',20)->nullable()->unique();
            $table->string('ipid',20)->nullable()->unique();
            $table->string('uhid',20)->nullable();
            $table->string('estimate_amount',20)->nullable();
            $table->string('estimate_date',20)->nullable();
            $table->string('estimate_time',20)->nullable();
            $table->string('approved_amount',20)->nullable();
            $table->string('approved_date',20)->nullable();
            $table->string('approved_time',20)->nullable();
            $table->string('status',20)->nullable();
            $table->Text('remarks')->nullable();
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
        Schema::dropIfExists('tpa_trackers');
    }
}
