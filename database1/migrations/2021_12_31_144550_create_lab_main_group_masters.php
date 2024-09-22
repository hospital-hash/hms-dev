<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLabMainGroupMasters extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('lab_main_group_masters', function (Blueprint $table) {
            $table->id();
            $table->string('order_id',50)->nullable();
            $table->string('service_head_id',50)->nullable();
            $table->string('hospital_department_id',50)->nullable();
            $table->string('employee_department_id',50)->nullable();
            $table->string('service_head_name',200)->nullable();
            $table->string('name',50)->nullable();
            $table->Text('remarks')->nullable();
            $table->string('center_code',20)->nullable();
            $table->string('user_id',20)->nullable();
            $table->string('user_name',20)->nullable();
            $table->string('status',10)->default(1)->comment('1 active, 0 deactive, 2 delete');
            $table->string('timestamp',20)->nullable();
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
        Schema::dropIfExists('lab_main_group_masters');
    }
}
