<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLabSubGroupMasters extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('lab_sub_group_masters', function (Blueprint $table) {
            $table->id();
            $table->string('lab_main_group_id',50)->nullable();
            $table->string('order_id',50)->nullable();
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
        Schema::dropIfExists('lab_sub_group_masters');
    }
}
