<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMediclaimServicePackageMasters extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mediclaim_service_package_masters', function (Blueprint $table) {
            $table->id();
            $table->string('group_code',100)->nullable();
            $table->string('group_name',100)->nullable();
            $table->string('package_head_id',100)->nullable();
            $table->string('package_head_name',100)->nullable();
            $table->string('package_id',100)->nullable();
            $table->string('package_name',200)->nullable();
            $table->string('service_head_id',100)->nullable();
            $table->string('service_head_name',100)->nullable();
            $table->string('service_master_code',100)->nullable();
            $table->string('service_master_name',100)->nullable();
            $table->string('quantity',100)->nullable();
            $table->string('created_by_id',100)->nullable();
            $table->string('created_by_name',100)->nullable();
            $table->string('center_code',100)->nullable();
            $table->string('status',10)->default(1)->comment('0 in-active, 1 active');
            $table->string('timestamps',100)->nullable(time());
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
        Schema::dropIfExists('mediclaim_service_package_masters');
    }
}
