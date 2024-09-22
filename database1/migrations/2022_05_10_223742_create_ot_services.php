<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOtServices extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ot_services', function (Blueprint $table) {
            $table->id();
            $table->string('service_head_code',50)->nullable();
            $table->string('service_head_name',50)->nullable();
            $table->string('service_code',50)->nullable();
            $table->string('service_name',50)->nullable();
            $table->string('created_by_id',100)->nullable();
            $table->string('created_by_name',100)->nullable();
            $table->string('center_code',100)->nullable();
            $table->string('status',10)->default(1)->comment('0 in-active, 1 active');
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
        Schema::dropIfExists('ot_services');
    }
}
