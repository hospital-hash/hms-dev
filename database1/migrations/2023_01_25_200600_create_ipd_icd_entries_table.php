<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateIpdIcdEntriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ipd_icd_entries', function (Blueprint $table) {
            $table->id();
            $table->string('ipid',100)->nullable();
            $table->string('uhid',100)->nullable();
            $table->string('status',10)->default(1)->comment('1 active, 0 deactive, 2 delete');
            $table->string('center_code',100)->nullable();
            $table->unsignedBigInteger('created_by_id');
            $table->foreign('created_by_id')->references('id')->on('users')->onDelete('cascade');
            $table->string('created_by_name',100)->nullable();
            $table->string('time_stamp',20)->nullable(time());
            $table->timestamps();
            $table->unsignedBigInteger('ipd_final_diagnostic_id');
            $table->foreign('ipd_final_diagnostic_id')->references('id')->on('ipd_final_diagnostics')->onDelete('cascade');
            $table->string('diagno_code',100)->nullable();
            $table->string('diagno_name',100)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ipd_icd_entries');
    }
}
