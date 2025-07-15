<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMrdDischargeSummaryBabies extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mrd_discharge_summary_babies', function (Blueprint $table) {
            $table->id();
            $table->string('mrd_discharge_summary_id',30)->nullable();
            $table->string('session_id',30)->nullable();
            $table->string('date',100)->nullable();
            $table->string('time',30)->nullable();
            $table->string('gender_id',30)->nullable();
            $table->string('gender_name',30)->nullable();
            $table->string('center_code',20)->nullable();
            $table->string('created_by_id',20)->nullable();
            $table->string('created_by_name',20)->nullable();
            $table->string('status',10)->default(0)->comment('1 approve, 0 pending');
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
        Schema::dropIfExists('mrd_discharge_summary_babies');
    }
}
