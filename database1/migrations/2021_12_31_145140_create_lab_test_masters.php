<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLabTestMasters extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('lab_test_masters', function (Blueprint $table) {
            $table->id();
            $table->string('lab_main_group_id',100)->nullable();
            $table->string('lab_sub_group_id',100)->nullable();
            $table->string('test_code',100)->nullable();
            $table->string('test_name',200)->nullable();
            $table->string('lab_unit_id',100)->nullable();
            $table->string('lab_report_type_id',100)->nullable();
            $table->string('order_by_test',100)->nullable();
            $table->string('time_duration_mint_hour',100)->nullable();
            $table->string('time_duration_number',100)->nullable();
            $table->string('value_between',200)->nullable();
            $table->Text('interpretation')->nullable();
            $table->string('center_code',20)->nullable();
            $table->string('user_name',20)->nullable();
            $table->string('user_id',20)->nullable();
            $table->string('status',10)->default(0)->comment('1 active, 0 deactive, 2 delete');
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
        Schema::dropIfExists('lab_test_masters');
    }
}
